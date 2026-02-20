# Agent Guidelines for WP Markdown Comments

This document provides coding guidelines and conventions for AI agents working on the WP Markdown Comments WordPress plugin.

## Build, Test & Lint Commands

### No Build System
This plugin has no build process - it's pure PHP and vanilla JavaScript (jQuery-based). Changes take effect immediately after file save.

### Testing
```bash
# No automated tests currently exist. Manual testing required:
# 1. Activate plugin in WordPress admin
# 2. Navigate to Settings → Markdown Comments
# 3. Post a test comment with Markdown syntax
# 4. Verify rendering in frontend

# Test Parsedown parsing directly (standalone):
php test-parsedown.php
```

### Linting
No automated linting is configured. Follow WordPress coding standards manually.

## Project Structure

```
wp-markdown-comments/
├── wp-markdown-comments.php           # Main plugin file (bootstrap, constants, activation)
├── includes/
│   ├── class-markdown-parser.php      # Parsedown wrapper & two-pass sanitization
│   ├── class-comment-handler.php      # Comment hooks/filters + admin edit sync
│   ├── class-admin-settings.php       # Admin UI + AJAX preview endpoint
│   └── class-frontend-assets.php      # Asset enqueuing & markdown notice
├── assets/
│   ├── js/markdown-comments.js        # Toolbar, preview pane, AJAX preview
│   └── css/
│       ├── markdown-comments.css      # Comment rendering styles (always loaded)
│       └── markdown-toolbar.css       # Toolbar styles (only loaded if toolbar enabled)
└── lib/
    └── Parsedown.php                  # DO NOT EDIT - parsedown/parsedown v1.8.0
```

## Code Style Guidelines

### PHP

#### File Structure
- All PHP files MUST start with `<?php` on line 1
- Include security check immediately after opening tag: `if (!defined('ABSPATH')) { exit; }`
- Use WordPress-style file headers for main plugin file only
- One class per file, named `class-{lowercase-name}.php`

#### Classes & Methods
- Use PascalCase for class names: `WP_Markdown_Comments_Parser`
- Use snake_case for method names: `render_markdown_comment()`
- Use singleton pattern with `init()` static method for all includes classes
- The root `WP_Markdown_Comments` class uses `get_instance()` instead of `init()`
- Private constructors for singletons: `private function __construct()`
- Always define visibility: `public`, `private`, `protected`
- PHPDoc blocks are optional (not consistently used); prefer inline comments explaining WHY

#### Naming Conventions
- Variables: `$snake_case`
- Constants: `SCREAMING_SNAKE_CASE`
- Class properties: `$snake_case`
- Hook priorities: annotate with a comment explaining the order (e.g., `5 // before WP default filters at 10`)

#### WordPress Integration
- Use WordPress functions instead of PHP natives where available:
  - `wp_kses()` / `wp_kses_post()` for HTML sanitization
  - `esc_html()`, `esc_attr()`, `esc_url()` for escaping output
  - `__()`, `esc_html__()` for translations — text domain is `'wp-markdown-comments'`
- Hook callbacks: use `array($this, 'method_name')` syntax
- Capability checks: `current_user_can('manage_options')` before any admin operation
- AJAX nonce: created as `wp_create_nonce('wp_markdown_preview')`, verified server-side with `check_ajax_referer('wp_markdown_preview', 'nonce')`
- AJAX responses: `wp_send_json_success()` / `wp_send_json_error()`

#### Options & Settings
- All plugin options stored in a single array under key `wp_markdown_comments_options`
- Access via `get_option('wp_markdown_comments_options')`
- Known keys: `enabled`, `live_preview`, `show_toolbar`, `show_markdown_notice`, `allowed_html_tags`
- Defaults are set in `WP_Markdown_Comments::activate()` (only on first activation)
- Adding a new setting requires changes in four places:
  1. `class-admin-settings.php::register_settings()` — register field
  2. `class-admin-settings.php::render_{field}_field()` — render HTML
  3. `class-admin-settings.php::sanitize_settings()` — sanitize on save
  4. `wp-markdown-comments.php::activate()` — add default value

#### Error Handling
- No exceptions in main flow (WordPress convention)
- Use early returns for validation: `if (empty($var)) { return; }`
- AJAX errors return `wp_send_json_error()`

### JavaScript

#### Style
- ES6 syntax is used in practice (despite older docs saying ES5) — `const`, `let`, and arrow functions are acceptable
- Use jQuery via `$` (WordPress convention, jQuery is always available)
- Wrap all code in IIFE with 'use strict': `(function($) { 'use strict'; ... })(jQuery);`
- 4-space indentation

#### Naming
- Variables and functions: `camelCase`
- Constants: `UPPER_CASE` (rare)

#### DOM Interaction
- Guard on element existence: `if (!commentField.length) return;`
- Event handlers: `.on('event', handler)` syntax
- Always call `e.preventDefault()` on button click handlers inside comment forms
- PHP configuration is exposed to JS via the `window.wpMarkdownComments` global (localized by `wp_localize_script`)

#### AJAX
- Use `$.ajax()` pointing at `wpMarkdownComments.ajaxUrl`
- Always include `action` and `nonce` fields
- Handle both `success` and `error` callbacks; display a user-visible fallback on failure

### CSS

#### Conventions
- BEM-like class naming: `.markdown-toolbar`, `.markdown-btn`, `.markdown-preview-toggle`
- Kebab-case for all class names
- Namespace all selectors with `.markdown-*` (form elements) or `.comment-content` (rendered output)
- **NEVER add color declarations** — let the active WordPress theme handle all colors
- Use `rgba(0, 0, 0, 0.2)` for borders so they adapt to both light and dark themes
- No padding, margin, font-size, or layout rules unless strictly necessary for functionality

#### File Split
- `markdown-comments.css` — always loaded; contains rendered `.comment-content` styles and the preview toggle filter
- `markdown-toolbar.css` — only enqueued when `show_toolbar` option is enabled; contains `.markdown-toolbar` and `.markdown-btn` rules

#### Markdown Notice
- The notice is output with **inline styles only** (no CSS class) so it requires no stylesheet of its own

## Important Patterns & Conventions

### Singleton Pattern
```php
private static $instance = null;

public static function init() {
    if (null === self::$instance) {
        self::$instance = new self();
    }
    return self::$instance;
}

private function __construct() {
    // register hooks here
}
```

### Sanitization Pattern (two-pass)
```php
// strip_tags first — preserves text nodes that wp_kses would destroy
$html = strip_tags($html, '<a><strong><em>...');
// Then wp_kses for attribute-level sanitization
$html = wp_kses($html, $allowed_html, array('http', 'https', 'mailto'));
```

### Removing Conflicting WordPress Filters
```php
remove_filter('comment_text', 'wpautop', 30);
remove_filter('comment_text', 'wptexturize');
remove_filter('comment_text', 'convert_chars');
remove_filter('comment_text', 'make_clickable', 9);
```

### Third-Party Libraries
**NEVER edit files in `lib/`** — these are external dependencies.
- Parsedown v1.8.0 (base, not ParsedownExtra)
- To refresh: `curl -L -o lib/Parsedown.php https://raw.githubusercontent.com/erusev/parsedown/master/Parsedown.php`

## Known Quirks & Gotchas

1. **Safe mode is disabled** — `setSafeMode(false)` means raw HTML in comments is NOT escaped by Parsedown; XSS protection relies entirely on the `strip_tags` + `wp_kses` pipeline
2. **Decode entities when reading meta** — WordPress may encode markdown on save; always use `wp_specialchars_decode($value, ENT_QUOTES)` when reading `_markdown_source`
3. **Hook priority 5 is intentional** — `comment_text` runs at priority 5 to fire before WordPress's own filters (which run at 10)
4. **No uninstall cleanup** — there is no `uninstall.php`; options and comment meta persist after the plugin is deleted
5. **Toolbar border** — `.markdown-toolbar` uses `rgba(255, 255, 255, 0.2)` which is invisible on light themes; use `rgba(0, 0, 0, 0.2)` for any new borders per convention

## WordPress Compatibility

- **Minimum WordPress**: 5.0+
- **Minimum PHP**: 7.0+
- **Text Domain**: `wp-markdown-comments`
- **Plugin Prefix**: `wp_markdown_comments_` (functions/options) / `WP_Markdown_Comments_` (classes)

## Security Checklist

- ✅ `ABSPATH` check at top of every PHP file
- ✅ Nonce verification on all AJAX requests (`check_ajax_referer`)
- ✅ Capability check (`current_user_can('manage_options')`) before all admin operations
- ✅ Input sanitized with `sanitize_text_field()` + `wp_unslash()` where appropriate
- ✅ Output escaped with `esc_html()`, `esc_attr()`, `esc_url()`
- ✅ HTML sanitized via two-pass `strip_tags()` + `wp_kses()`
