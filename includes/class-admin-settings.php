<?php

if (!defined('ABSPATH')) {
    exit;
}

class WP_Markdown_Comments_Admin {
    
    private static $instance = null;
    
    public static function init() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_ajax_wp_markdown_preview', array($this, 'handle_preview_ajax'));
        add_action('wp_ajax_nopriv_wp_markdown_preview', array($this, 'handle_preview_ajax'));
    }
    
    public function add_admin_menu() {
        add_options_page(
            __('Markdown Comments Settings', 'wp-markdown-comments'),
            __('Markdown Comments', 'wp-markdown-comments'),
            'manage_options',
            'wp-markdown-comments',
            array($this, 'render_settings_page')
        );
    }
    
    public function register_settings() {
        register_setting(
            'wp_markdown_comments_options',
            'wp_markdown_comments_options',
            array($this, 'sanitize_settings')
        );
        
        add_settings_section(
            'wp_markdown_comments_main',
            __('Main Settings', 'wp-markdown-comments'),
            array($this, 'render_section_info'),
            'wp-markdown-comments'
        );
        
        add_settings_field(
            'enabled',
            __('Enable Markdown', 'wp-markdown-comments'),
            array($this, 'render_enabled_field'),
            'wp-markdown-comments',
            'wp_markdown_comments_main'
        );
        
        add_settings_field(
            'live_preview',
            __('Live Preview', 'wp-markdown-comments'),
            array($this, 'render_live_preview_field'),
            'wp-markdown-comments',
            'wp_markdown_comments_main'
        );
        
        add_settings_field(
            'show_toolbar',
            __('Show Toolbar', 'wp-markdown-comments'),
            array($this, 'render_show_toolbar_field'),
            'wp-markdown-comments',
            'wp_markdown_comments_main'
        );
        
        add_settings_field(
            'show_markdown_notice',
            __('Show Markdown Notice', 'wp-markdown-comments'),
            array($this, 'render_show_markdown_notice_field'),
            'wp-markdown-comments',
            'wp_markdown_comments_main'
        );
        
        add_settings_field(
            'enable_rendering_css',
            __('Enable Rendering CSS', 'wp-markdown-comments'),
            array($this, 'render_enable_rendering_css_field'),
            'wp-markdown-comments',
            'wp_markdown_comments_main'
        );
        
        add_settings_field(
            'allowed_html_tags',
            __('Allowed HTML Tags', 'wp-markdown-comments'),
            array($this, 'render_allowed_tags_field'),
            'wp-markdown-comments',
            'wp_markdown_comments_main'
        );
    }
    
    public function render_section_info() {
        echo '<p>' . esc_html__('Configure Markdown support for comments.', 'wp-markdown-comments') . '</p>';
    }
    
    public function render_enabled_field() {
        $options = get_option('wp_markdown_comments_options');
        $checked = !empty($options['enabled']) ? 'checked' : '';
        echo '<label><input type="checkbox" name="wp_markdown_comments_options[enabled]" value="1" ' . $checked . '> ' . esc_html__('Enable Markdown parsing for comments', 'wp-markdown-comments') . '</label>';
    }
    
    public function render_live_preview_field() {
        $options = get_option('wp_markdown_comments_options');
        $checked = !empty($options['live_preview']) ? 'checked' : '';
        echo '<label><input type="checkbox" name="wp_markdown_comments_options[live_preview]" value="1" ' . $checked . '> ' . esc_html__('Allow users to preview their comments before posting', 'wp-markdown-comments') . '</label>';
    }
    
    public function render_show_toolbar_field() {
        $options = get_option('wp_markdown_comments_options');
        $checked = !empty($options['show_toolbar']) ? 'checked' : '';
        echo '<label><input type="checkbox" name="wp_markdown_comments_options[show_toolbar]" value="1" ' . $checked . '> ' . esc_html__('Show Markdown formatting toolbar above comment field', 'wp-markdown-comments') . '</label>';
    }
    
    public function render_show_markdown_notice_field() {
        $options = get_option('wp_markdown_comments_options');
        $checked = !empty($options['show_markdown_notice']) ? 'checked' : '';
        echo '<label><input type="checkbox" name="wp_markdown_comments_options[show_markdown_notice]" value="1" ' . $checked . '> ' . esc_html__('Display a notice to users that Markdown is supported in comments', 'wp-markdown-comments') . '</label>';
    }
    
    public function render_enable_rendering_css_field() {
        $options = get_option('wp_markdown_comments_options');
        $checked = !empty($options['enable_rendering_css']) ? 'checked' : '';
        echo '<label><input type="checkbox" name="wp_markdown_comments_options[enable_rendering_css]" value="1" ' . $checked . '> ' . esc_html__('Load the plugin\'s CSS for rendered comment content (borders on code, blockquotes, tables, hr). Disable if your theme already styles these elements.', 'wp-markdown-comments') . '</label>';
    }
    
    public function render_allowed_tags_field() {
        $options = get_option('wp_markdown_comments_options');
        $value = !empty($options['allowed_html_tags']) 
            ? $options['allowed_html_tags'] 
            : 'a,strong,em,del,code,pre,blockquote,ul,ol,li,h1,h2,h3,h4,h5,h6,p,br,hr,table,thead,tbody,tr,th,td,img';
        echo '<textarea name="wp_markdown_comments_options[allowed_html_tags]" rows="3" cols="50" class="large-text">' . esc_textarea($value) . '</textarea>';
        echo '<p class="description">' . esc_html__('Comma-separated list of allowed HTML tags in rendered Markdown', 'wp-markdown-comments') . '</p>';
    }
    
    public function sanitize_settings($input) {
        $sanitized = array();
        
        $sanitized['enabled'] = !empty($input['enabled']) ? 1 : 0;
        $sanitized['live_preview'] = !empty($input['live_preview']) ? 1 : 0;
        $sanitized['show_toolbar'] = !empty($input['show_toolbar']) ? 1 : 0;
        $sanitized['show_markdown_notice'] = !empty($input['show_markdown_notice']) ? 1 : 0;
        $sanitized['enable_rendering_css'] = !empty($input['enable_rendering_css']) ? 1 : 0;
        $sanitized['allowed_html_tags'] = !empty($input['allowed_html_tags']) 
            ? sanitize_text_field($input['allowed_html_tags']) 
            : 'a,strong,em,del,code,pre,blockquote,ul,ol,li,h1,h2,h3,h4,h5,h6,p,br,hr,table,thead,tbody,tr,th,td,img';
        
        return $sanitized;
    }
    
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        if (isset($_GET['settings-updated'])) {
            add_settings_error(
                'wp_markdown_comments_messages',
                'wp_markdown_comments_message',
                __('Settings Saved', 'wp-markdown-comments'),
                'updated'
            );
        }
        
        settings_errors('wp_markdown_comments_messages');
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('wp_markdown_comments_options');
                do_settings_sections('wp-markdown-comments');
                submit_button(__('Save Settings', 'wp-markdown-comments'));
                ?>
            </form>
            
            <hr>
            
            <h2><?php esc_html_e('Markdown Syntax Guide', 'wp-markdown-comments'); ?></h2>
            <table class="widefat">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Syntax', 'wp-markdown-comments'); ?></th>
                        <th><?php esc_html_e('Result', 'wp-markdown-comments'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>**bold text**</code></td>
                        <td><strong>bold text</strong></td>
                    </tr>
                    <tr>
                        <td><code>*italic text*</code></td>
                        <td><em>italic text</em></td>
                    </tr>
                    <tr>
                        <td><code>`code`</code></td>
                        <td><code>code</code></td>
                    </tr>
                    <tr>
                        <td><code>[link](https://example.com)</code></td>
                        <td><a href="#">link</a></td>
                    </tr>
                    <tr>
                        <td><code>## Heading</code></td>
                        <td><strong>Heading</strong></td>
                    </tr>
                    <tr>
                        <td><code>&gt; Quote</code></td>
                        <td><blockquote style="margin: 5px 0; padding-left: 10px; border-left: 3px solid #ccc;">Quote</blockquote></td>
                    </tr>
                    <tr>
                        <td><code>- List item</code></td>
                        <td><ul style="margin: 5px 0;"><li>List item</li></ul></td>
                    </tr>
                    <tr>
                        <td><code>~~strikethrough~~</code></td>
                        <td><del>strikethrough</del></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <?php
    }
    
    public function handle_preview_ajax() {
        check_ajax_referer('wp_markdown_preview', 'nonce');
        
        if (empty($_POST['content'])) {
            wp_send_json_error(array('message' => 'No content provided'));
        }
        
        $markdown = wp_unslash($_POST['content']);
        $parser = WP_Markdown_Comments_Parser::init();
        $html = $parser->parse($markdown);
        
        wp_send_json_success(array('html' => $html));
    }
}
