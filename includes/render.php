<?php
/**
 * Calculator markup, shared by the block and the shortcode.
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Renders a calculator.
 *
 * @param array<string, mixed> $args {
 *     @type string $type         loan|mortgage|savings.
 *     @type string $headline     Heading text. Empty uses the type default.
 *     @type string $description  Intro text. Empty uses the type default.
 *     @type string $rate_label   Savings rate label key (rate|apy|apr|dividend) or custom text.
 *     @type string $compounding  Savings compounding: monthly|daily|simple.
 *     @type string $currency     ISO 4217 code, e.g. USD.
 *     @type string $heading_tag  h2–h4.
 *     @type array  $values       Default input values, keyed by input name.
 *     @type string $scheme       Color scheme slug (see sfcalc_color_schemes()). Empty uses the site colors.
 *     @type array  $colors       Individual color overrides, keyed by role (see sfcalc_color_roles()).
 * }
 * @param string $wrapper_attributes Pre-built attributes for the outer element (from the block).
 */
function sfcalc_render(array $args, string $wrapper_attributes = ''): string {
	$type        = sfcalc_normalize_type((string) ($args['type'] ?? 'loan'));
	$config      = sfcalc_calculator_type($type);
	$values      = sfcalc_calculator_defaults($type, (array) ($args['values'] ?? []));
	$compounding = sfcalc_normalize_compounding((string) ($args['compounding'] ?? 'monthly'));
	$currency    = sfcalc_normalize_currency((string) ($args['currency'] ?? 'USD'));
	$heading_tag = in_array($args['heading_tag'] ?? 'h2', ['h2', 'h3', 'h4'], true) ? $args['heading_tag'] : 'h2';

	$headline    = trim((string) ($args['headline'] ?? ''));
	$description = trim((string) ($args['description'] ?? ''));
	$headline    = '' !== $headline ? $headline : (string) $config['headline_default'];
	$description = '' !== $description ? $description : (string) $config['description_default'];

	$id         = wp_unique_id('sfcalc-');
	$heading_id = $id . '-heading';

	if ('' === $wrapper_attributes) {
		$style              = sfcalc_instance_style((string) ($args['scheme'] ?? ''), (array) ($args['colors'] ?? []));
		$wrapper_attributes = 'class="sfcalc"' . ('' !== $style ? ' style="' . esc_attr($style) . '"' : '');
	}

	wp_enqueue_style('sfcalc');
	wp_enqueue_script('sfcalc');

	$fields = sfcalc_fields($type, $args);

	ob_start();
	?>
	<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput -- built by get_block_wrapper_attributes() or a literal. ?>
		data-sfcalc-type="<?php echo esc_attr($type); ?>"
		data-sfcalc-currency="<?php echo esc_attr($currency); ?>"
		<?php if ('savings' === $type) : ?>data-sfcalc-compounding="<?php echo esc_attr($compounding); ?>"<?php endif; ?>
		aria-labelledby="<?php echo esc_attr($heading_id); ?>">
		<div class="sfcalc__header">
			<<?php echo esc_html($heading_tag); ?> id="<?php echo esc_attr($heading_id); ?>" class="sfcalc__title"><?php echo esc_html($headline); ?></<?php echo esc_html($heading_tag); ?>>
			<?php if ('' !== $description) : ?>
				<p class="sfcalc__description"><?php echo esc_html($description); ?></p>
			<?php endif; ?>
		</div>

		<form class="sfcalc__form" data-sfcalc novalidate>
			<?php foreach ($fields as $name => $field) : ?>
				<label class="sfcalc__field">
					<span class="sfcalc__label"><?php echo esc_html($field['label']); ?></span>
					<input
						type="number"
						name="<?php echo esc_attr($name); ?>"
						min="<?php echo esc_attr((string) $field['min']); ?>"
						<?php if (isset($field['max'])) : ?>max="<?php echo esc_attr((string) $field['max']); ?>"<?php endif; ?>
						step="<?php echo esc_attr((string) $field['step']); ?>"
						inputmode="<?php echo esc_attr($field['inputmode']); ?>"
						value="<?php echo esc_attr((string) ($values[ $name ] ?? '')); ?>">
				</label>
			<?php endforeach; ?>

			<div class="sfcalc__results" aria-live="polite" aria-atomic="true">
				<p class="sfcalc__placeholder" data-sfcalc-placeholder hidden>
					<?php
					echo esc_html(
						'savings' === $type
							? __('Enter values to estimate your savings.', 'sfera-interactive-financial-calculators')
							: __('Enter values to estimate a payment.', 'sfera-interactive-financial-calculators')
					);
					?>
				</p>
				<div class="sfcalc__primary" data-sfcalc-primary hidden>
					<p class="sfcalc__primary-label" data-sfcalc-primary-label></p>
					<p class="sfcalc__primary-value" data-sfcalc-primary-value></p>
				</div>
				<dl class="sfcalc__breakdown" data-sfcalc-breakdown hidden></dl>

				<?php if ('savings' === $type) : ?>
					<div class="sfcalc__chart" data-sfcalc-chart hidden>
						<p class="sfcalc__chart-title"><?php esc_html_e('Growth over time', 'sfera-interactive-financial-calculators'); ?></p>
						<figure class="sfcalc__chart-figure">
							<svg class="sfcalc__chart-svg" data-sfcalc-chart-svg role="img" focusable="false" preserveAspectRatio="xMidYMid meet"></svg>
							<figcaption class="sfcalc__chart-caption" data-sfcalc-chart-summary></figcaption>
						</figure>
						<ul class="sfcalc__legend" aria-hidden="true">
							<li><span class="sfcalc__swatch sfcalc__swatch--balance"></span><?php esc_html_e('Balance', 'sfera-interactive-financial-calculators'); ?></li>
							<li><span class="sfcalc__swatch sfcalc__swatch--deposit"></span><?php esc_html_e('Initial deposit', 'sfera-interactive-financial-calculators'); ?></li>
						</ul>
					</div>
				<?php endif; ?>

				<p class="sfcalc__disclaimer"><?php esc_html_e('Values shown are estimates only.', 'sfera-interactive-financial-calculators'); ?></p>
			</div>
		</form>
	</section>
	<?php

	return (string) ob_get_clean();
}

/**
 * Input definitions for a calculator type.
 *
 * @param array<string, mixed> $args Render args (for the savings rate label).
 * @return array<string, array<string, mixed>>
 */
function sfcalc_fields(string $type, array $args = []): array {
	$money = ['min' => 0, 'inputmode' => 'decimal'];
	$rate  = ['min' => 0, 'step' => 0.01, 'inputmode' => 'decimal'];
	$count = ['min' => 1, 'step' => 1, 'inputmode' => 'numeric'];

	switch ($type) {
		case 'mortgage':
			return [
				'home_price'   => $money + ['step' => 1000, 'label' => __('Home price', 'sfera-interactive-financial-calculators')],
				'down_payment' => $money + ['step' => 1000, 'label' => __('Down payment', 'sfera-interactive-financial-calculators')],
				'rate'         => $rate + ['label' => __('Annual interest rate (%)', 'sfera-interactive-financial-calculators')],
				'years'        => $count + ['max' => 40, 'label' => __('Loan term (years)', 'sfera-interactive-financial-calculators')],
			];

		case 'savings':
			return [
				'deposit' => $money + ['step' => 100, 'label' => __('Initial deposit', 'sfera-interactive-financial-calculators')],
				'rate'    => $rate + ['label' => sfcalc_rate_label((string) ($args['rate_label'] ?? ''))],
				'months'  => $count + ['label' => __('Term (months)', 'sfera-interactive-financial-calculators')],
			];

		default:
			return [
				'amount' => $money + ['step' => 100, 'label' => __('Loan amount', 'sfera-interactive-financial-calculators')],
				'rate'   => $rate + ['label' => __('Annual interest rate (%)', 'sfera-interactive-financial-calculators')],
				'months' => $count + ['label' => __('Term (months)', 'sfera-interactive-financial-calculators')],
			];
	}
}
