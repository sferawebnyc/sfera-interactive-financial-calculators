<?php
/**
 * Minimal WordPress function stubs so bin/ scripts can run plugin code from
 * the command line. Not loaded by the plugin itself.
 *
 * @package SimpleFinancialCalculators
 */

// phpcs:disable

if (PHP_SAPI !== 'cli') {
	exit;
}

define('ABSPATH', __DIR__ . '/');

function __($text, $domain = '') { return $text; }
function esc_html__($text, $domain = '') { return esc_html($text); }
function esc_html_e($text, $domain = '') { echo esc_html($text); }
function esc_html($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
function esc_attr($text) { return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'); }
function sanitize_key($key) { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $key)); }
function apply_filters($hook, $value) { return $value; }
function get_option($name, $default = false) { return $default; }
function esc_url($url) { return esc_attr($url); }
function add_action() {}
function add_shortcode() {}
function wp_enqueue_style() {}
function wp_enqueue_script() {}
function wp_unique_id($prefix = '') { static $i = 0; return $prefix . (++$i); }
function shortcode_atts($pairs, $atts) {
	$out = [];
	foreach ($pairs as $name => $default) {
		$out[ $name ] = array_key_exists($name, $atts) ? $atts[ $name ] : $default;
	}
	return $out;
}
