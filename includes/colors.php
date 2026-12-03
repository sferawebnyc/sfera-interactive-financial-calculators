<?php
/**
 * Color roles, schemes, and the CSS custom properties they control.
 *
 * Colors resolve in this order (later wins):
 *   1. Plugin defaults (assets/calculator.css)
 *   2. Site colors (Settings → Financial Calculators)
 *   3. A color scheme chosen on a block or shortcode
 *   4. Individual colors set on a block or shortcode
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Customizable color roles, in the order the UI shows them.
 *
 * Keys are used for block attributes (camelCase) and option storage;
 * `attr` is the shortcode attribute name.
 *
 * @return array<string, array{var: string, attr: string, label: string, help: string, group: string}>
 */
function sfcalc_color_roles(): array {
	return [
		'background'  => [
			'var'   => '--sfcalc-bg',
			'attr'  => 'background',
			'group' => 'panel',
			'label' => __('Background', 'simple-financial-calculators'),
			'help'  => __('The calculator panel.', 'simple-financial-calculators'),
		],
		'text'        => [
			'var'   => '--sfcalc-text',
			'attr'  => 'text',
			'group' => 'panel',
			'label' => __('Text', 'simple-financial-calculators'),
			'help'  => __('Headline, labels, and totals.', 'simple-financial-calculators'),
		],
		'surface'     => [
			'var'   => '--sfcalc-surface',
			'attr'  => 'field_background',
			'group' => 'fields',
			'label' => __('Field background', 'simple-financial-calculators'),
			'help'  => __('Input fields and the result card.', 'simple-financial-calculators'),
		],
		'surfaceText' => [
			'var'   => '--sfcalc-surface-text',
			'attr'  => 'field_text',
			'group' => 'fields',
			'label' => __('Field text', 'simple-financial-calculators'),
			'help'  => __('Text typed into fields and the result card label.', 'simple-financial-calculators'),
		],
		'accent'      => [
			'var'   => '--sfcalc-accent',
			'attr'  => 'accent',
			'group' => 'accents',
			'label' => __('Result & chart', 'simple-financial-calculators'),
			'help'  => __('The main result figure and the chart line.', 'simple-financial-calculators'),
		],
		'highlight'   => [
			'var'   => '--sfcalc-highlight',
			'attr'  => 'highlight',
			'group' => 'accents',
			'label' => __('Highlight', 'simple-financial-calculators'),
			'help'  => __('Result card outline and keyboard focus ring.', 'simple-financial-calculators'),
		],
		'secondary'   => [
			'var'   => '--sfcalc-secondary',
			'attr'  => 'chart_reference',
			'group' => 'accents',
			'label' => __('Chart reference line', 'simple-financial-calculators'),
			'help'  => __('The dashed starting-deposit line in the savings chart.', 'simple-financial-calculators'),
		],
	];
}

/**
 * Group headings for the color roles.
 *
 * @return array<string, string>
 */
function sfcalc_color_groups(): array {
	return [
		'panel'   => __('Panel', 'simple-financial-calculators'),
		'fields'  => __('Fields & result card', 'simple-financial-calculators'),
		'accents' => __('Accents', 'simple-financial-calculators'),
	];
}

/**
 * Ready-made color schemes. Filter with `sfcalc_color_schemes` to add your own.
 *
 * @return array<string, array{label: string, colors: array<string, string>}>
 */
function sfcalc_color_schemes(): array {
	$schemes = [
		'forest'   => [
			'label'  => __('Forest', 'simple-financial-calculators'),
			'colors' => [
				'background'  => '#f6f4ef',
				'text'        => '#181d27',
				'surface'     => '#ffffff',
				'surfaceText' => '#181d27',
				'accent'      => '#1e4d36',
				'highlight'   => '#d97706',
				'secondary'   => '#b45309',
			],
		],
		'ocean'    => [
			'label'  => __('Ocean', 'simple-financial-calculators'),
			'colors' => [
				'background'  => '#eef5fb',
				'text'        => '#0f2233',
				'surface'     => '#ffffff',
				'surfaceText' => '#0f2233',
				'accent'      => '#0b5cad',
				'highlight'   => '#0ea5e9',
				'secondary'   => '#64748b',
			],
		],
		'slate'    => [
			'label'  => __('Slate', 'simple-financial-calculators'),
			'colors' => [
				'background'  => '#f3f4f6',
				'text'        => '#111827',
				'surface'     => '#ffffff',
				'surfaceText' => '#111827',
				'accent'      => '#111827',
				'highlight'   => '#6366f1',
				'secondary'   => '#9ca3af',
			],
		],
		'plum'     => [
			'label'  => __('Plum', 'simple-financial-calculators'),
			'colors' => [
				'background'  => '#f7f2f8',
				'text'        => '#2a1630',
				'surface'     => '#ffffff',
				'surfaceText' => '#2a1630',
				'accent'      => '#6b2c7a',
				'highlight'   => '#db2777',
				'secondary'   => '#be185d',
			],
		],
		'sunset'   => [
			'label'  => __('Sunset', 'simple-financial-calculators'),
			'colors' => [
				'background'  => '#fff6ed',
				'text'        => '#2b1608',
				'surface'     => '#ffffff',
				'surfaceText' => '#2b1608',
				'accent'      => '#b4330a',
				'highlight'   => '#f59e0b',
				'secondary'   => '#78716c',
			],
		],
		'midnight' => [
			'label'  => __('Midnight', 'simple-financial-calculators'),
			'colors' => [
				'background'  => '#111827',
				'text'        => '#f3f4f6',
				'surface'     => '#1f2937',
				'surfaceText' => '#f9fafb',
				'accent'      => '#6ee7b7',
				'highlight'   => '#f59e0b',
				'secondary'   => '#fbbf24',
			],
		],
	];

	return (array) apply_filters('sfcalc_color_schemes', $schemes);
}

/**
 * The plugin's built-in colors (match assets/calculator.css).
 *
 * @return array<string, string>
 */
function sfcalc_default_colors(): array {
	return sfcalc_color_schemes()['forest']['colors'] ?? [];
}

/**
 * Returns a safe CSS color, or '' if the value is not one.
 *
 * Accepts hex (#rgb, #rgba, #rrggbb, #rrggbbaa), rgb()/rgba(), hsl()/hsla(),
 * CSS color names (e.g. navy), and theme palette references
 * (var(--wp--preset--color--slug)).
 */
function sfcalc_sanitize_color($value): string {
	$value = strtolower(trim((string) $value));

	if ('' === $value) {
		return '';
	}

	if (preg_match('/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/', $value)) {
		return $value;
	}

	if (preg_match('/^(?:rgba?|hsla?)\(\s*[0-9a-z.%\s,\/+-]+\)$/', $value)) {
		return $value;
	}

	if (preg_match('/^[a-z]{3,20}$/', $value) && ! in_array($value, ['inherit', 'initial', 'unset', 'revert', 'currentcolor'], true)) {
		return $value;
	}

	if (preg_match('/^var\(--wp--preset--color--[a-z0-9-]+\)$/', $value)) {
		return $value;
	}

	return '';
}

/**
 * Keeps only known roles with valid colors.
 *
 * @param mixed $colors Role => color.
 * @return array<string, string>
 */
function sfcalc_sanitize_colors($colors): array {
	$clean = [];

	if (! is_array($colors)) {
		return $clean;
	}

	foreach (array_keys(sfcalc_color_roles()) as $role) {
		$color = sfcalc_sanitize_color($colors[ $role ] ?? '');

		if ('' !== $color) {
			$clean[ $role ] = $color;
		}
	}

	return $clean;
}

/**
 * Site-wide colors saved on the settings page.
 *
 * @return array<string, string>
 */
function sfcalc_site_colors(): array {
	return sfcalc_sanitize_colors(get_option('sfcalc_colors', []));
}

/**
 * Site colors merged over the plugin defaults: what a calculator with no
 * scheme or overrides looks like.
 *
 * @return array<string, string>
 */
function sfcalc_effective_site_colors(): array {
	return array_merge(sfcalc_default_colors(), sfcalc_site_colors());
}

/**
 * Turns role => color into a `--var: color;` declaration list.
 *
 * @param array<string, string> $colors
 */
function sfcalc_colors_to_css(array $colors): string {
	$roles = sfcalc_color_roles();
	$css   = '';

	foreach (sfcalc_sanitize_colors($colors) as $role => $color) {
		$css .= $roles[ $role ]['var'] . ':' . $color . ';';
	}

	return $css;
}

/**
 * Inline style for one calculator: its scheme plus individual overrides.
 *
 * @param array<string, string> $overrides
 */
function sfcalc_instance_style(string $scheme = '', array $overrides = []): string {
	$schemes = sfcalc_color_schemes();
	$colors  = isset($schemes[ $scheme ]) ? (array) $schemes[ $scheme ]['colors'] : [];

	return sfcalc_colors_to_css(array_merge($colors, sfcalc_sanitize_colors($overrides)));
}

/**
 * Prints the site colors after the plugin stylesheet, wherever it loads
 * (front end, block editor, settings page).
 */
function sfcalc_add_site_color_css(): void {
	$css = sfcalc_colors_to_css(sfcalc_site_colors());

	if ('' !== $css) {
		wp_add_inline_style('sfcalc', '.sfcalc{' . $css . '}');
	}
}
add_action('init', 'sfcalc_add_site_color_css', 6);
