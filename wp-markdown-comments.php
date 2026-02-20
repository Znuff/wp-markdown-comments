<?php
/**
 * Plugin Name: WP Markdown Comments
 * Plugin URI: https://github.com/Znuff/wp-markdown-comments
 * Description: Allows commenters to write comments in GitHub Flavored Markdown (GFM)
 * Version: 1.0.0
 * Author: Znuff
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-markdown-comments
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

define('WP_MARKDOWN_COMMENTS_VERSION', '1.0.0');
define('WP_MARKDOWN_COMMENTS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WP_MARKDOWN_COMMENTS_PLUGIN_URL', plugin_dir_url(__FILE__));

class WP_Markdown_Comments {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    private function load_dependencies() {
        require_once WP_MARKDOWN_COMMENTS_PLUGIN_DIR . 'includes/class-markdown-parser.php';
        require_once WP_MARKDOWN_COMMENTS_PLUGIN_DIR . 'includes/class-comment-handler.php';
        require_once WP_MARKDOWN_COMMENTS_PLUGIN_DIR . 'includes/class-admin-settings.php';
        require_once WP_MARKDOWN_COMMENTS_PLUGIN_DIR . 'includes/class-frontend-assets.php';
    }
    
    private function init_hooks() {
        WP_Markdown_Comments_Parser::init();
        WP_Markdown_Comments_Handler::init();
        WP_Markdown_Comments_Admin::init();
        WP_Markdown_Comments_Frontend_Assets::init();
        
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    public function activate() {
        $default_options = array(
            'enabled' => true,
            'live_preview' => true,
            'show_toolbar' => true,
            'show_markdown_notice' => true,
            'enable_rendering_css' => true,
            'allowed_html_tags' => 'a,strong,em,del,code,pre,blockquote,ul,ol,li,h1,h2,h3,h4,h5,h6,p,br,hr,table,thead,tbody,tr,th,td,img'
        );
        
        if (!get_option('wp_markdown_comments_options')) {
            add_option('wp_markdown_comments_options', $default_options);
        }
    }
    
    public function deactivate() {
    }
}

function wp_markdown_comments_init() {
    return WP_Markdown_Comments::get_instance();
}

wp_markdown_comments_init();
