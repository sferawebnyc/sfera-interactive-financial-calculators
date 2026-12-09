<?php
/**
 * Plugin Name:       Sfera Interactive Financial Calculators
 * Plugin URI:        https://sferawebnyc.github.io/sfera-interactive-financial-calculators/
 * Description:       Accessible loan, mortgage, and savings calculators as a block and a shortcode, with color schemes and a live preview.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Stan Felix
 * Author URI:        https://sferainteractive.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sfera-interactive-financial-calculators
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

define('SFCALC_VERSION', '1.0.0');
define('SFCALC_FILE', __FILE__);
define('SFCALC_DIR', plugin_dir_path(__FILE__));
define('SFCALC_URL', plugin_dir_url(__FILE__));

require_once SFCALC_DIR . 'includes/calculators.php';
require_once SFCALC_DIR . 'includes/colors.php';
require_once SFCALC_DIR . 'includes/render.php';
require_once SFCALC_DIR . 'includes/shortcode.php';
require_once SFCALC_DIR . 'includes/block.php';

if (is_admin()) {
	require_once SFCALC_DIR . 'includes/settings.php';
}

/**
 * Asset version: the plugin version plus the file's modification time, so
 * browsers always fetch a changed file (after an update or a local edit).
 */
function sfcalc_asset_version(string $relative_path): string {
	$file = SFCALC_DIR . $relative_path;

	return file_exists($file) ? SFCALC_VERSION . '.' . filemtime($file) : SFCALC_VERSION;
}

/**
 * Registers the shared front-end assets. They are enqueued only when a
 * calculator renders, so pages without one load nothing extra.
 */
function sfcalc_register_assets(): void {
	wp_register_style(
		'sfcalc',
		SFCALC_URL . 'assets/calculator.css',
		[],
		sfcalc_asset_version('assets/calculator.css')
	);

	wp_register_script(
		'sfcalc',
		SFCALC_URL . 'assets/calculator.js',
		[],
		sfcalc_asset_version('assets/calculator.js'),
		['in_footer' => true, 'strategy' => 'defer']
	);

	wp_localize_script('sfcalc', 'sfcalcI18n', sfcalc_script_strings());
}
add_action('init', 'sfcalc_register_assets', 5);

/**
 * Translatable strings used by the front-end script.
 *
 * @return array<string, string>
 */
function sfcalc_script_strings(): array {
	return [
		'monthlyPayment'   => __('Estimated monthly payment', 'sfera-interactive-financial-calculators'),
		'monthlyPaymentPI' => __('Estimated monthly payment (P&I)', 'sfera-interactive-financial-calculators'),
		'loanAmount'       => __('Loan amount', 'sfera-interactive-financial-calculators'),
		'totalInterest'    => __('Total interest', 'sfera-interactive-financial-calculators'),
		'totalPaid'        => __('Total amount paid', 'sfera-interactive-financial-calculators'),
		'maturityValue'    => __('Estimated value at maturity', 'sfera-interactive-financial-calculators'),
		'interestEarned'   => __('Interest earned', 'sfera-interactive-financial-calculators'),
		'initialDeposit'   => __('Initial deposit', 'sfera-interactive-financial-calculators'),
		'start'            => __('Start', 'sfera-interactive-financial-calculators'),
		/* translators: %d: number of years. */
		'yearsShort'       => __('%d yr', 'sfera-interactive-financial-calculators'),
		/* translators: %d: number of months. */
		'monthsShort'      => __('%d mo', 'sfera-interactive-financial-calculators'),
		/* translators: 1: starting balance, 2: ending balance, 3: number of months, 4: annual rate, 5: compounding description. */
		'chartSummary'     => __('Balance grows from %1$s to %2$s over %3$s months at %4$s%% (%5$s).', 'sfera-interactive-financial-calculators'),
		/* translators: 1: starting balance, 2: ending balance, 3: number of months. */
		'chartLabel'       => __('Savings growth chart from %1$s to %2$s over %3$s months.', 'sfera-interactive-financial-calculators'),
		'simpleInterest'   => __('simple interest', 'sfera-interactive-financial-calculators'),
		'monthlyCompound'  => __('compounded monthly', 'sfera-interactive-financial-calculators'),
		'dailyCompound'    => __('compounded daily', 'sfera-interactive-financial-calculators'),
	];
}
