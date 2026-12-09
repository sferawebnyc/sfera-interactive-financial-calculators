<?php
/**
 * Calculator types, defaults, and option lists.
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Registered calculator types with their default copy and input values.
 *
 * Filter with `sfcalc_calculator_types` to change default copy or values.
 *
 * @return array<string, array<string, mixed>>
 */
function sfcalc_calculator_types(): array {
	$types = [
		'loan'     => [
			'label'               => __('Loan', 'sfera-interactive-financial-calculators'),
			'headline_default'    => __('Estimate Your Loan Payment', 'sfera-interactive-financial-calculators'),
			'description_default' => __('Use this calculator as an estimate. Final terms depend on credit approval and current rates.', 'sfera-interactive-financial-calculators'),
			'defaults'            => [
				'amount' => 25000,
				'rate'   => 6.5,
				'months' => 60,
			],
		],
		'mortgage' => [
			'label'               => __('Mortgage', 'sfera-interactive-financial-calculators'),
			'headline_default'    => __('Estimate Your Mortgage Payment', 'sfera-interactive-financial-calculators'),
			'description_default' => __('Estimate principal and interest for a home loan. Taxes, insurance, and HOA dues are not included.', 'sfera-interactive-financial-calculators'),
			'defaults'            => [
				'home_price'   => 350000,
				'down_payment' => 70000,
				'rate'         => 6.25,
				'years'        => 30,
			],
		],
		'savings'  => [
			'label'               => __('Savings / Certificate', 'sfera-interactive-financial-calculators'),
			'headline_default'    => __('Estimate Your Savings Growth', 'sfera-interactive-financial-calculators'),
			'description_default' => __('This estimate assumes funds stay on deposit for the full term with no additional deposits or withdrawals.', 'sfera-interactive-financial-calculators'),
			'defaults'            => [
				'deposit' => 10000,
				'rate'    => 3.0,
				'months'  => 12,
			],
		],
	];

	return (array) apply_filters('sfcalc_calculator_types', $types);
}

/**
 * Config for a calculator type, falling back to loan.
 *
 * @return array<string, mixed>
 */
function sfcalc_calculator_type(string $type): array {
	$types = sfcalc_calculator_types();

	return $types[ $type ] ?? $types['loan'];
}

/**
 * Returns a valid calculator type slug.
 */
function sfcalc_normalize_type(string $type): string {
	$type = sanitize_key($type);

	return isset(sfcalc_calculator_types()[ $type ]) ? $type : 'loan';
}

/**
 * Default input values for a type, optionally overridden by numeric values
 * from `$overrides` (keys that the type does not use are ignored).
 *
 * @param array<string, mixed> $overrides
 * @return array<string, int|float>
 */
function sfcalc_calculator_defaults(string $type, array $overrides = []): array {
	$config   = sfcalc_calculator_type($type);
	$defaults = is_array($config['defaults'] ?? null) ? $config['defaults'] : [];

	foreach ($defaults as $key => $value) {
		if (isset($overrides[ $key ]) && '' !== $overrides[ $key ] && is_numeric($overrides[ $key ])) {
			$defaults[ $key ] = max(0, (float) $overrides[ $key ]);
		}
	}

	return $defaults;
}

/**
 * Compounding options for the savings calculator.
 *
 * @return array<string, string>
 */
function sfcalc_compounding_options(): array {
	return [
		'monthly' => __('Compounded monthly', 'sfera-interactive-financial-calculators'),
		'daily'   => __('Compounded daily', 'sfera-interactive-financial-calculators'),
		'simple'  => __('Simple interest (not compounded)', 'sfera-interactive-financial-calculators'),
	];
}

/**
 * Returns a valid compounding slug.
 */
function sfcalc_normalize_compounding(string $compounding): string {
	$compounding = sanitize_key($compounding);

	return isset(sfcalc_compounding_options()[ $compounding ]) ? $compounding : 'monthly';
}

/**
 * Rate input labels for the savings calculator.
 *
 * @return array<string, string>
 */
function sfcalc_rate_label_options(): array {
	return [
		'rate'     => __('Annual rate (%)', 'sfera-interactive-financial-calculators'),
		'apy'      => __('APY (%)', 'sfera-interactive-financial-calculators'),
		'apr'      => __('APR (%)', 'sfera-interactive-financial-calculators'),
		'dividend' => __('Annual dividend rate (%)', 'sfera-interactive-financial-calculators'),
	];
}

/**
 * Label for the savings rate input. Accepts a known key or custom text.
 */
function sfcalc_rate_label(string $rate_label = ''): string {
	$options = sfcalc_rate_label_options();

	if ('' === $rate_label) {
		return $options['rate'];
	}

	return $options[ strtolower($rate_label) ] ?? $rate_label;
}

/**
 * Returns a valid ISO 4217 currency code, defaulting to USD.
 */
function sfcalc_normalize_currency(string $currency): string {
	$currency = strtoupper(trim($currency));

	return preg_match('/^[A-Z]{3}$/', $currency) ? $currency : 'USD';
}
