<?php

if (!defined('ABSPATH')) {
    exit;
}

class WP_Markdown_Comments_Parser {
    
    private static $instance = null;
    
    public static function init() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        require_once WP_MARKDOWN_COMMENTS_PLUGIN_DIR . 'lib/Parsedown.php';
    }
    
    public function parse($markdown) {
        $parsedown = new Parsedown();
        $parsedown->setSafeMode(false);
        $parsedown->setBreaksEnabled(true);
        
        $html = $parsedown->text($markdown);
        
        // Debug logging
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('=== Markdown Parser Debug ===');
            error_log('Input markdown: ' . substr($markdown, 0, 200));
            error_log('Parsedown output: ' . substr($html, 0, 500));
        }
        
        $sanitized = $this->sanitize_output($html);
        
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('After sanitization: ' . substr($sanitized, 0, 500));
            error_log('===========================');
        }
        
        return $sanitized;
    }
    
    private function sanitize_output($html) {
        // Use strip_tags with allowed tags to preserve text content
        // This is simpler and more reliable than wp_kses for our use case
        $options = get_option('wp_markdown_comments_options');
        $allowed_tags = !empty($options['allowed_html_tags']) 
            ? $options['allowed_html_tags'] 
            : 'a,strong,em,del,code,pre,blockquote,ul,ol,li,h1,h2,h3,h4,h5,h6,p,br,hr,table,thead,tbody,tr,th,td,img,span,div,b,i,u,s,strike';
        
        // Convert comma-separated list to strip_tags format: <tag1><tag2><tag3>
        $allowed_tags_array = array_map('trim', explode(',', $allowed_tags));
        $allowed_tags_string = '<' . implode('><', $allowed_tags_array) . '>';
        
        // Use strip_tags which preserves text content
        $html = strip_tags($html, $allowed_tags_string);
        
        // Now sanitize attributes using wp_kses with proper configuration
        global $allowedposttags;
        
        $allowed_html = array();
        foreach ($allowed_tags_array as $tag) {
            if (isset($allowedposttags[$tag])) {
                $allowed_html[$tag] = $allowedposttags[$tag];
            } else {
                $allowed_html[$tag] = array(
                    'class' => array(),
                    'id' => array(),
                );
            }
        }
        
        // Add specific attributes for certain tags
        $allowed_html['a']['href'] = array();
        $allowed_html['a']['title'] = array();
        $allowed_html['a']['rel'] = array();
        $allowed_html['a']['target'] = array();
        
        $allowed_html['img']['src'] = array();
        $allowed_html['img']['alt'] = array();
        $allowed_html['img']['width'] = array();
        $allowed_html['img']['height'] = array();
        
        $allowed_html['code']['class'] = array();
        $allowed_html['pre']['class'] = array();
        
        $allowed_html['td']['align'] = array();
        $allowed_html['td']['colspan'] = array();
        $allowed_html['td']['rowspan'] = array();
        
        $allowed_html['th']['align'] = array();
        $allowed_html['th']['colspan'] = array();
        $allowed_html['th']['rowspan'] = array();
        
        // Now use wp_kses only for attribute sanitization
        return wp_kses($html, $allowed_html, array('http', 'https', 'mailto'));
    }
}
