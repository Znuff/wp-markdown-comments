<?php
/**
 * Debug helper - add this to your theme's functions.php temporarily
 * Then check your debug.log file
 */

add_filter('comment_text', 'debug_comment_text', 999, 2);
function debug_comment_text($text, $comment) {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $has_markdown = get_comment_meta($comment->comment_ID, '_markdown_source', true);
        error_log('Comment ID: ' . $comment->comment_ID);
        error_log('Has markdown meta: ' . ($has_markdown ? 'YES' : 'NO'));
        error_log('Final text length: ' . strlen($text));
        error_log('First 100 chars: ' . substr($text, 0, 100));
        error_log('---');
    }
    return $text;
}
