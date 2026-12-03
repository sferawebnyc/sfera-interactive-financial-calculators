<?php
/**
 * Builds docs/index.html, a static demo for GitHub Pages, by running the
 * plugin's real render code against minimal WordPress stubs.
 *
 * Usage: php bin/build-demo.php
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

$root = dirname(__DIR__);
require $root . '/includes/calculators.php';
require $root . '/includes/colors.php';
require $root . '/includes/render.php';
require $root . '/includes/shortcode.php';

$examples = [
	['[financial_calculator type="loan"]', ['type' => 'loan']],
	['[financial_calculator type="mortgage"]', ['type' => 'mortgage']],
	['[financial_calculator type="savings" rate_label="apy" deposit="5000" months="24"]', ['type' => 'savings', 'rate_label' => 'apy', 'deposit' => '5000', 'months' => '24']],
	['[financial_calculator type="savings" compounding="simple" headline="Share Certificate" scheme="midnight"]', ['type' => 'savings', 'compounding' => 'simple', 'headline' => 'Share Certificate', 'scheme' => 'midnight'], true],
	['[financial_calculator type="loan" headline="Auto Loan" accent="#7c3aed" highlight="#7c3aed" background="#f5f3ff"]', ['type' => 'loan', 'headline' => 'Auto Loan', 'accent' => '#7c3aed', 'highlight' => '#7c3aed', 'background' => '#f5f3ff'], true],
];

$sections = '';
foreach ($examples as $example) {
	[$code, $atts] = $example;
	$fixed          = ! empty($example[2]) ? ' data-demo-fixed' : '';
	$sections .= "\n\t\t<div class=\"demo__example\"{$fixed}>\n\t\t\t<p class=\"demo__code\"><code>" . esc_html($code) . "</code></p>\n" . sfcalc_shortcode($atts) . "\n\t\t</div>\n";
}

$scheme_buttons = '';
$first          = true;
foreach (sfcalc_color_schemes() as $slug => $scheme) {
	$c = $scheme['colors'];
	$scheme_buttons .= sprintf(
		'<button type="button" class="sfcalc-scheme__option%7$s" aria-pressed="%8$s" data-scheme="%1$s"><span class="sfcalc-scheme__swatch" style="background:%2$s" aria-hidden="true"><span class="sfcalc-scheme__card" style="background:%3$s;box-shadow:inset 0 0 0 2px %4$s"><span class="sfcalc-scheme__value" style="background:%5$s"></span></span><span class="sfcalc-scheme__lines"><span style="background:%6$s"></span><span style="background:%6$s"></span></span></span><span class="sfcalc-scheme__label">%9$s</span></button>',
		esc_attr($slug), esc_attr($c['background']), esc_attr($c['surface']), esc_attr($c['highlight']), esc_attr($c['accent']), esc_attr($c['text']),
		$first ? ' is-selected' : '', $first ? 'true' : 'false', esc_html($scheme['label'])
	);
	$first = false;
}
$schemes_json = json_encode(array_map(static fn($s) => $s['colors'], sfcalc_color_schemes()));
$vars_json    = json_encode(array_map(static fn($r) => $r['var'], sfcalc_color_roles()));

$html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Simple Financial Calculators: Demo</title>
	<link rel="stylesheet" href="assets/calculator.css">
	<link rel="stylesheet" href="assets/controls.css">
	<style>
		body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; margin: 0; color: #181d27; background: #fff; line-height: 1.5; }
		.demo { max-width: 52rem; margin: 0 auto; padding: 3rem 1.25rem 5rem; }
		.demo h1 { margin: 0 0 0.5rem; font-size: clamp(2rem, 1.5rem + 2vw, 2.75rem); line-height: 1.1; }
		.demo__intro { color: rgba(24, 29, 39, 0.72); margin: 0 0 2.5rem; max-width: 60ch; }
		.demo__example { margin-block-end: 3rem; }
		.demo__code { margin: 0 0 0.75rem; font-size: 0.875rem; }
		.demo__code code { background: #f1f1f1; border-radius: 0.375rem; padding: 0.2rem 0.45rem; }
		.demo__schemes { background: #fff; border: 1px solid #e5e7eb; border-radius: 0.75rem; margin: 0 0 3rem; padding: 1rem 1.25rem 1.25rem; position: sticky; top: 0.75rem; z-index: 5; box-shadow: 0 8px 24px -16px rgba(0,0,0,.25); }
		.demo__schemes-title { font-size: 0.875rem; font-weight: 600; margin: 0 0 0.75rem; }
		.demo__schemes .sfcalc-scheme { grid-template-columns: repeat(6, minmax(0, 1fr)); }
		@media (max-width: 640px) { .demo__schemes .sfcalc-scheme { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
	</style>
</head>
<body>
	<main class="demo">
		<h1>Simple Financial Calculators</h1>
		<p class="demo__intro">Loan, mortgage, and savings calculators for WordPress, available as a block and a shortcode. This page is generated from the plugin's own PHP templates by <code>bin/build-demo.php</code>.</p>
		<div class="demo__schemes">
			<p class="demo__schemes-title" id="demo-schemes">Try a color scheme <span style="font-weight:400;color:#6b7280">(the last two examples set their own colors)</span></p>
			<div class="sfcalc-scheme" role="group" aria-labelledby="demo-schemes">{$scheme_buttons}</div>
		</div>
{$sections}
	</main>
	<script src="assets/calculator.js"></script>
	<script>
	(function () {
		var schemes = {$schemes_json};
		var vars = {$vars_json};
		var buttons = document.querySelectorAll('[data-scheme]');
		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var colors = schemes[button.getAttribute('data-scheme')];
				buttons.forEach(function (b) { var on = b === button; b.classList.toggle('is-selected', on); b.setAttribute('aria-pressed', on); });
				document.querySelectorAll('.demo__example:not([data-demo-fixed]) .sfcalc').forEach(function (section) {
					Object.keys(vars).forEach(function (role) { section.style.setProperty(vars[role], colors[role]); });
				});
			});
		});
	}());
	</script>
</body>
</html>

HTML;

@mkdir($root . '/docs/assets', 0755, true);
file_put_contents($root . '/docs/index.html', $html);
copy($root . '/assets/calculator.css', $root . '/docs/assets/calculator.css');
copy($root . '/assets/calculator.js', $root . '/docs/assets/calculator.js');
copy($root . '/assets/controls.css', $root . '/docs/assets/controls.css');

echo "Built docs/index.html\n";
