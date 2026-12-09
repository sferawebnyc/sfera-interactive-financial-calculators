<?php
/**
 * Block registration.
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Registers the Financial Calculator block from block.json.
 */
function sfcalc_register_block(): void {
	register_block_type(SFCALC_DIR . 'blocks/calculator');

	// Translations for strings in editor.js (loaded from WordPress.org language packs).
	wp_set_script_translations('sfcalc-calculator-editor-script', 'sfera-interactive-financial-calculators');
}
add_action('init', 'sfcalc_register_block');

/**
 * Passes option lists to the editor script so PHP stays the single source.
 */
function sfcalc_editor_data(): void {
	wp_enqueue_style('sfcalc-controls', SFCALC_URL . 'assets/controls.css', ['wp-components'], sfcalc_asset_version('assets/controls.css'));

	$types = [];
	foreach (sfcalc_calculator_types() as $slug => $config) {
		$types[] = ['value' => $slug, 'label' => (string) $config['label']];
	}

	$to_options = static function (array $options): array {
		$list = [];
		foreach ($options as $value => $label) {
			$list[] = ['value' => $value, 'label' => $label];
		}
		return $list;
	};

	wp_add_inline_script(
		'sfcalc-calculator-editor-script',
		'window.sfcalcEditor = ' . wp_json_encode(
			[
				'types'       => $types,
				'compounding' => $to_options(sfcalc_compounding_options()),
				'rateLabels'  => $to_options(sfcalc_rate_label_options()),
				'colorRoles'  => sfcalc_color_roles(),
				'colorGroups' => sfcalc_color_groups(),
				'schemes'     => sfcalc_color_schemes(),
				'siteColors'  => sfcalc_effective_site_colors(),
				'contrastChecks' => sfcalc_contrast_checks(),
				'settingsUrl' => current_user_can('manage_options') ? admin_url('options-general.php?page=sfcalc') : '',
			]
		) . ';',
		'before'
	);
}
add_action('enqueue_block_editor_assets', 'sfcalc_editor_data');
