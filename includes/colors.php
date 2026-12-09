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
			'label' => __('Background', 'sfera-interactive-financial-calculators'),
			'help'  => __('The calculator panel.', 'sfera-interactive-financial-calculators'),
		],
		'text'        => [
			'var'   => '--sfcalc-text',
			'attr'  => 'text',
			'group' => 'panel',
			'label' => __('Text', 'sfera-interactive-financial-calculators'),
			'help'  => __('Headline, labels, and totals.', 'sfera-interactive-financial-calculators'),
		],
		'surface'     => [
			'var'   => '--sfcalc-surface',
			'attr'  => 'field_background',
			'group' => 'fields',
			'label' => __('Field background', 'sfera-interactive-financial-calculators'),
			'help'  => __('Input fields and the result card.', 'sfera-interactive-financial-calculators'),
		],
		'surfaceText' => [
			'var'   => '--sfcalc-surface-text',
			'attr'  => 'field_text',
			'group' => 'fields',
			'label' => __('Field text', 'sfera-interactive-financial-calculators'),
			'help'  => __('Text typed into fields and the result card label.', 'sfera-interactive-financial-calculators'),
		],
		'accent'      => [
			'var'   => '--sfcalc-accent',
			'attr'  => 'accent',
			'group' => 'accents',
			'label' => __('Result & chart', 'sfera-interactive-financial-calculators'),
			'help'  => __('The main result figure and the chart line.', 'sfera-interactive-financial-calculators'),
		],
		'highlight'   => [
			'var'   => '--sfcalc-highlight',
			'attr'  => 'highlight',
			'group' => 'accents',
			'label' => __('Highlight', 'sfera-interactive-financial-calculators'),
			'help'  => __('Result card outline and keyboard focus ring.', 'sfera-interactive-financial-calculators'),
		],
		'secondary'   => [
			'var'   => '--sfcalc-secondary',
			'attr'  => 'chart_reference',
			'group' => 'accents',
			'label' => __('Chart reference line', 'sfera-interactive-financial-calculators'),
			'help'  => __('The dashed starting-deposit line in the savings chart.', 'sfera-interactive-financial-calculators'),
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
		'panel'   => __('Panel', 'sfera-interactive-financial-calculators'),
		'fields'  => __('Fields & result card', 'sfera-interactive-financial-calculators'),
		'accents' => __('Accents', 'sfera-interactive-financial-calculators'),
	];
}

/**
 * Ready-made color schemes. Filter with `sfcalc_color_schemes` to add your own.
 *
 * Every scheme meets WCAG 2.2 AA: 4.5:1 for all text (including the lighter
 * secondary text), 3:1 for field outlines, the focus ring, and chart lines.
 * `php bin/check-contrast.php` verifies this.
 *
 * @return array<string, array{label: string, colors: array<string, string>}>
 */
function sfcalc_color_schemes(): array {
	$schemes = [
		'forest'   => [
			'label'  => __('Forest', 'sfera-interactive-financial-calculators'),
			'colors' => [
				'background'  => '#f6f4ef',
				'text'        => '#181d27',
				'surface'     => '#ffffff',
				'surfaceText' => '#181d27',
				'accent'      => '#1e4d36',
				'highlight'   => '#c75c00',
				'secondary'   => '#b45309',
			],
		],
		'ocean'    => [
			'label'  => __('Ocean', 'sfera-interactive-financial-calculators'),
			'colors' => [
				'background'  => '#eef5fb',
				'text'        => '#0f2233',
				'surface'     => '#ffffff',
				'surfaceText' => '#0f2233',
				'accent'      => '#0b5cad',
				'highlight'   => '#0284c7',
				'secondary'   => '#64748b',
			],
		],
		'slate'    => [
			'label'  => __('Slate', 'sfera-interactive-financial-calculators'),
			'colors' => [
				'background'  => '#f3f4f6',
				'text'        => '#111827',
				'surface'     => '#ffffff',
				'surfaceText' => '#111827',
				'accent'      => '#111827',
				'highlight'   => '#6366f1',
				'secondary'   => '#6b7280',
			],
		],
		'plum'     => [
			'label'  => __('Plum', 'sfera-interactive-financial-calculators'),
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
			'label'  => __('Sunset', 'sfera-interactive-financial-calculators'),
			'colors' => [
				'background'  => '#fff6ed',
				'text'        => '#2b1608',
				'surface'     => '#ffffff',
				'surfaceText' => '#2b1608',
				'accent'      => '#b4330a',
				'highlight'   => '#c05600',
				'secondary'   => '#78716c',
			],
		],
		'midnight' => [
			'label'  => __('Midnight', 'sfera-interactive-financial-calculators'),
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

/**
 * WCAG 2.2 AA contrast checks, shared by the settings page, the block editor,
 * and bin/check-contrast.php.
 *
 * Each pair is [foreground, drawn over, opacity, compared against]: the
 * foreground role is mixed over the second role at the given opacity (as the
 * CSS does with color-mix) and compared with the last role. A check passes
 * when every pair reaches `min`.
 *
 * @return array<string, array{label: string, min: float, pairs: array<int, array{0: string, 1: string, 2: float, 3: string}>}>
 */
function sfcalc_contrast_checks(): array {
	return [
		'text'      => [
			'label' => __('Text on background', 'sfera-interactive-financial-calculators'),
			'min'   => 4.5,
			'pairs' => [
				['text', 'background', 1.0, 'background'],
				['text', 'background', 0.72, 'background'], // Secondary text (--sfcalc-muted).
			],
		],
		'fieldText' => [
			'label' => __('Field text on field background', 'sfera-interactive-financial-calculators'),
			'min'   => 4.5,
			'pairs' => [
				['surfaceText', 'surface', 1.0, 'surface'],
				['surfaceText', 'surface', 0.72, 'surface'],
			],
		],
		'result'    => [
			// The result figure is large bold text, so 3:1 is the AA minimum.
			'label' => __('Result on result card', 'sfera-interactive-financial-calculators'),
			'min'   => 3.0,
			'pairs' => [
				['accent', 'surface', 1.0, 'surface'],
			],
		],
		'outline'   => [
			'label' => __('Field outlines', 'sfera-interactive-financial-calculators'),
			'min'   => 3.0,
			'pairs' => [
				['surfaceText', 'surface', 0.55, 'surface'], // --sfcalc-field-border.
				['surfaceText', 'surface', 0.55, 'background'],
			],
		],
		'highlight' => [
			'label' => __('Focus ring and result outline', 'sfera-interactive-financial-calculators'),
			'min'   => 3.0,
			'pairs' => [
				['highlight', 'background', 1.0, 'background'],
			],
		],
		'chart'     => [
			'label' => __('Chart lines', 'sfera-interactive-financial-calculators'),
			'min'   => 3.0,
			'pairs' => [
				['accent', 'background', 1.0, 'background'],
				['secondary', 'background', 1.0, 'background'],
			],
		],
	];
}

/**
 * Parses #rgb / #rrggbb / rgb() into [r, g, b], or null.
 *
 * @return array{0: float, 1: float, 2: float}|null
 */
function sfcalc_parse_rgb(string $color): ?array {
	$color = strtolower(trim($color));

	if (preg_match('/^#([0-9a-f]{3})$/', $color, $m)) {
		$color = '#' . $m[1][0] . $m[1][0] . $m[1][1] . $m[1][1] . $m[1][2] . $m[1][2];
	}

	if (preg_match('/^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/', $color, $m)) {
		return [(float) hexdec($m[1]), (float) hexdec($m[2]), (float) hexdec($m[3])];
	}

	if (preg_match('/^rgba?\(\s*(\d+)[\s,]+(\d+)[\s,]+(\d+)/', $color, $m)) {
		return [(float) $m[1], (float) $m[2], (float) $m[3]];
	}

	return null;
}

/**
 * WCAG contrast ratio between two parsed colors.
 *
 * @param array{0: float, 1: float, 2: float} $a
 * @param array{0: float, 1: float, 2: float} $b
 */
function sfcalc_contrast_ratio(array $a, array $b): float {
	$luminance = static function (array $rgb): float {
		$channel = static function (float $value): float {
			$value /= 255;
			return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
		};
		return 0.2126 * $channel($rgb[0]) + 0.7152 * $channel($rgb[1]) + 0.0722 * $channel($rgb[2]);
	};

	$la = $luminance($a);
	$lb = $luminance($b);

	return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
}

/**
 * Runs the contrast checks on a full set of colors.
 *
 * @param array<string, string> $colors Role => color.
 * @return array<string, float|null> Check key => lowest ratio, or null if a color could not be parsed.
 */
function sfcalc_check_contrast(array $colors): array {
	$results = [];

	foreach (sfcalc_contrast_checks() as $key => $check) {
		$lowest = null;

		foreach ($check['pairs'] as [$fg_role, $over_role, $alpha, $against_role]) {
			$fg      = sfcalc_parse_rgb((string) ($colors[ $fg_role ] ?? ''));
			$over    = sfcalc_parse_rgb((string) ($colors[ $over_role ] ?? ''));
			$against = sfcalc_parse_rgb((string) ($colors[ $against_role ] ?? ''));

			if (null === $fg || null === $over || null === $against) {
				$lowest = null;
				break;
			}

			$mixed  = [
				$fg[0] * $alpha + $over[0] * (1 - $alpha),
				$fg[1] * $alpha + $over[1] * (1 - $alpha),
				$fg[2] * $alpha + $over[2] * (1 - $alpha),
			];
			$ratio  = sfcalc_contrast_ratio($mixed, $against);
			$lowest = null === $lowest ? $ratio : min($lowest, $ratio);
		}

		$results[ $key ] = $lowest;
	}

	return $results;
}
