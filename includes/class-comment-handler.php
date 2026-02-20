<?php

if (!defined('ABSPATH')) {
    exit;
}

class WP_Markdown_Comments_Handler {
    
    private static $instance = null;
    private $parser = null;
    private $processed_comments = array();
    
    public static function init() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->parser = WP_Markdown_Comments_Parser::init();
        $this->register_hooks();
    }
    
    private function register_hooks() {
        // Run at priority 5 to ensure we process before WordPress's default filters
        // but after any security filters
        add_filter('comment_text', array($this, 'render_markdown_comment'), 5, 2);
        add_filter('preprocess_comment', array($this, 'store_markdown_meta'), 1);
        
        // Handle comment updates from admin
        add_action('edit_comment', array($this, 'update_markdown_meta'), 10, 2);
    }
    
    public function render_markdown_comment($comment_text, $comment = null) {
        if (!$comment || !isset($comment->comment_ID)) {
            return $comment_text;
        }
        
        if (isset($this->processed_comments[$comment->comment_ID])) {
            return $comment_text;
        }
        
        $options = get_option('wp_markdown_comments_options');
        
        if (empty($options['enabled'])) {
            return $comment_text;
        }
        
        $markdown_source = get_comment_meta($comment->comment_ID, '_markdown_source', true);
        
        if (empty($markdown_source)) {
            return $comment_text;
        }
        
        // Decode HTML entities that WordPress may have encoded
        $markdown_source = wp_specialchars_decode($markdown_source, ENT_QUOTES);
        
        $this->processed_comments[$comment->comment_ID] = true;
        
        // Remove WordPress's text processing filters that could interfere
        remove_filter('comment_text', 'wpautop', 30);
        remove_filter('comment_text', 'wptexturize');
        remove_filter('comment_text', 'convert_chars');
        remove_filter('comment_text', 'make_clickable', 9);
        
        $rendered = $this->parser->parse($markdown_source);
        
        return $rendered;
    }
    
    public function store_markdown_meta($commentdata) {
        if (isset($commentdata['comment_content'])) {
            // Store the original markdown content before WordPress sanitizes it
            $markdown_content = $commentdata['comment_content'];
            
            // Hook into comment_post to save the markdown after the comment is created
            add_action('comment_post', function($comment_id) use ($markdown_content) {
                // Save the raw markdown source
                update_comment_meta($comment_id, '_markdown_source', $markdown_content);
            }, 10, 1);
        }
        
        return $commentdata;
    }
    
    public function update_markdown_meta($comment_id, $data) {
        // When a comment is edited in admin, update the markdown metadata
        if (isset($data['comment_content'])) {
            $markdown_content = $data['comment_content'];
            
            // Update the raw markdown source
            update_comment_meta($comment_id, '_markdown_source', $markdown_content);
        }
    }
}
