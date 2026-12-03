<?php
/**
 * Server render for the Financial Calculator block.
 *
 * @package SimpleFinancialCalculators
 *
 * @var array<string, mixed> $attributes Block attributes.
 */

if (! defined('ABSPATH')) {
	exit;
}

$sfcalc_level = (int) ($attributes['headingLevel'] ?? 2);

echo sfcalc_render( // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside sfcalc_render().
	[
		'type'        => (string) ($attributes['type'] ?? 'loan'),
		'headline'    => (string) ($attributes['headline'] ?? ''),
		'description' => (string) ($attributes['description'] ?? ''),
		'rate_label'  => (string) ($attributes['rateLabel'] ?? ''),
		'compounding' => (string) ($attributes['compounding'] ?? 'monthly'),
		'currency'    => (string) ($attributes['currency'] ?? 'USD'),
		'heading_tag' => 'h' . max(2, min(4, $sfcalc_level)),
	],
	get_block_wrapper_attributes(
		[
			'class' => 'sfcalc',
			'style' => sfcalc_instance_style(
				(string) ($attributes['scheme'] ?? ''),
				(array) ($attributes['colors'] ?? [])
			),
		]
	)
);
