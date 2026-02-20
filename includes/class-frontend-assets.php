<?php

if (!defined('ABSPATH')) {
    exit;
}

class WP_Markdown_Comments_Frontend_Assets {
    
    private static $instance = null;
    
    public static function init() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('comment_form_before', array($this, 'add_markdown_notice'));
    }
    
    public function enqueue_assets() {
        if (!is_singular() || !comments_open()) {
            return;
        }
        
        $options = get_option('wp_markdown_comments_options');
        
        if (empty($options['enabled'])) {
            return;
        }
        
        // Only load rendering CSS if enabled
        if (!empty($options['enable_rendering_css'])) {
            wp_enqueue_style(
                'wp-markdown-comments',
                WP_MARKDOWN_COMMENTS_PLUGIN_URL . 'assets/css/markdown-comments.css',
                array(),
                WP_MARKDOWN_COMMENTS_VERSION
            );
        }
        
        // Only load toolbar CSS if toolbar is enabled
        if (!empty($options['show_toolbar'])) {
            wp_enqueue_style(
                'wp-markdown-toolbar',
                WP_MARKDOWN_COMMENTS_PLUGIN_URL . 'assets/css/markdown-toolbar.css',
                array(),
                WP_MARKDOWN_COMMENTS_VERSION
            );
        }
        
        wp_enqueue_script(
            'wp-markdown-comments',
            WP_MARKDOWN_COMMENTS_PLUGIN_URL . 'assets/js/markdown-comments.js',
            array('jquery'),
            WP_MARKDOWN_COMMENTS_VERSION,
            true
        );
        
        wp_localize_script('wp-markdown-comments', 'wpMarkdownComments', array(
            'livePreview' => !empty($options['live_preview']),
            'showToolbar' => !empty($options['show_toolbar']),
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wp_markdown_preview')
        ));
    }
    
    public function add_markdown_notice() {
        $options = get_option('wp_markdown_comments_options');
        
        if (empty($options['enabled'])) {
            return;
        }
        
        // Check if the markdown notice is enabled
        if (empty($options['show_markdown_notice'])) {
            return;
        }
        
        // Use inline styles - minimal and theme-agnostic
        echo '<div style="border-left: 4px solid rgba(0, 0, 0, 0.2); padding: 10px 15px; margin-bottom: 15px;">';
        echo '<p style="margin: 0;"><small>' . esc_html__('Markdown is supported. You can use **bold**, *italic*, `code`, [links](url), and more.', 'wp-markdown-comments') . '</small></p>';
        echo '</div>';
    }
}
