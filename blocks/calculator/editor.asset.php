<?php
/**
 * Dependencies for editor.js (hand-written, no build step).
 *
 * @package SimpleFinancialCalculators
 */

if (! defined('ABSPATH')) {
	exit;
}

return [
	'dependencies' => [
		'wp-blocks',
		'wp-block-editor',
		'wp-components',
		'wp-element',
		'wp-i18n',
		'wp-server-side-render',
		'sfcalc',
	],
	'version'      => (string) filemtime(__DIR__ . '/editor.js'),
];
