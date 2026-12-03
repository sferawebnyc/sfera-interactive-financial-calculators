<?php
/**
 * [financial_calculator] shortcode.
 *
 * Examples:
 *   [financial_calculator type="loan"]
 *   [financial_calculator type="mortgage" rate="5.75" years="15" scheme="ocean"]
 *   [financial_calculator type="savings" compounding="simple" rate_label="apy" accent="#0b5cad"]
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Shortcode callback.
 *
 * Any input name for the chosen type (amount, rate, months, home_price,
 * down_payment, years, deposit) can be passed to set its starting value.
 * Colors: `scheme` plus any role attribute (background, text,
 * field_background, field_text, accent, highlight, chart_reference).
 *
 * @param array<string, string>|string $atts
 */
function sfcalc_shortcode($atts): string {
	$atts = is_array($atts) ? $atts : [];

	$known = [
		'type'        => 'loan',
		'headline'    => '',
		'description' => '',
		'rate_label'  => '',
		'compounding' => 'monthly',
		'currency'    => 'USD',
		'heading'     => 'h2',
		'scheme'      => '',
	];

	$colors = [];
	foreach (sfcalc_color_roles() as $role => $config) {
		$known[ $config['attr'] ] = '';
	}

	$args = shortcode_atts($known, $atts, 'financial_calculator');

	foreach (sfcalc_color_roles() as $role => $config) {
		if ('' !== $args[ $config['attr'] ]) {
			$colors[ $role ] = $args[ $config['attr'] ];
		}
	}

	return sfcalc_render(
		[
			'type'        => $args['type'],
			'headline'    => $args['headline'],
			'description' => $args['description'],
			'rate_label'  => $args['rate_label'],
			'compounding' => $args['compounding'],
			'currency'    => $args['currency'],
			'heading_tag' => strtolower($args['heading']),
			'scheme'      => sanitize_key($args['scheme']),
			'colors'      => $colors,
			'values'      => array_diff_key($atts, $known),
		]
	);
}
add_shortcode('financial_calculator', 'sfcalc_shortcode');
