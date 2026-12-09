<?php
/**
 * Settings → Financial Calculators: site-wide colors with a live preview.
 *
 * @package SimpleFinancialCalculators
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Registers the option.
 */
function sfcalc_register_settings(): void {
	register_setting(
		'sfcalc',
		'sfcalc_colors',
		[
			'type'              => 'array',
			'default'           => [],
			'sanitize_callback' => 'sfcalc_sanitize_site_colors',
			'show_in_rest'      => false,
		]
	);
}
add_action('admin_init', 'sfcalc_register_settings');

/**
 * Keeps valid colors and drops those equal to the plugin defaults, so only
 * real changes are stored and printed.
 *
 * @param mixed $value Submitted colors.
 * @return array<string, string>
 */
function sfcalc_sanitize_site_colors($value): array {
	$defaults = sfcalc_default_colors();
	$colors   = sfcalc_sanitize_colors($value);

	foreach ($colors as $role => $color) {
		if (isset($defaults[ $role ]) && strtolower($defaults[ $role ]) === $color) {
			unset($colors[ $role ]);
		}
	}

	return $colors;
}

/**
 * Adds the page under Settings.
 */
function sfcalc_add_settings_page(): void {
	$hook = add_options_page(
		__('Financial Calculators', 'sfera-interactive-financial-calculators'),
		__('Financial Calculators', 'sfera-interactive-financial-calculators'),
		'manage_options',
		'sfcalc',
		'sfcalc_render_settings_page'
	);

	add_action('admin_enqueue_scripts', static function (string $current) use ($hook): void {
		if ($current !== $hook) {
			return;
		}

		wp_enqueue_style('wp-color-picker');
		wp_enqueue_style('sfcalc');
		wp_enqueue_style('sfcalc-controls', SFCALC_URL . 'assets/controls.css', [], sfcalc_asset_version('assets/controls.css'));
		wp_enqueue_style('sfcalc-admin', SFCALC_URL . 'assets/admin.css', ['wp-color-picker', 'sfcalc-controls'], sfcalc_asset_version('assets/admin.css'));
		wp_enqueue_script('sfcalc-admin', SFCALC_URL . 'assets/admin.js', ['jquery', 'wp-color-picker', 'sfcalc'], sfcalc_asset_version('assets/admin.js'), true);
		wp_localize_script(
			'sfcalc-admin',
			'sfcalcAdmin',
			[
				'roles'    => sfcalc_color_roles(),
				'schemes'  => sfcalc_color_schemes(),
				'defaults' => sfcalc_default_colors(),
				'saved'    => sfcalc_effective_site_colors(),
				'checks'   => sfcalc_contrast_checks(),
				'i18n'     => [
					'allClear'  => __('All clear', 'sfera-interactive-financial-calculators'),
					/* translators: %d: number of color pairs with low contrast. */
					'toReview'  => __('%d to review', 'sfera-interactive-financial-calculators'),
					/* translators: %s: minimum contrast ratio, e.g. 4.5. */
					'needs'     => __('Needs at least %s:1', 'sfera-interactive-financial-calculators'),
					'unsaved'   => __('Unsaved changes', 'sfera-interactive-financial-calculators'),
					'leave'     => __('You have unsaved color changes.', 'sfera-interactive-financial-calculators'),
				],
			]
		);
	});
}
add_action('admin_menu', 'sfcalc_add_settings_page');

/**
 * "Settings" link on the Plugins screen.
 *
 * @param array<int|string, string> $links
 * @return array<int|string, string>
 */
function sfcalc_plugin_action_links(array $links): array {
	array_unshift(
		$links,
		'<a href="' . esc_url(admin_url('options-general.php?page=sfcalc')) . '">' . esc_html__('Settings', 'sfera-interactive-financial-calculators') . '</a>'
	);

	return $links;
}
add_filter('plugin_action_links_' . plugin_basename(SFCALC_FILE), 'sfcalc_plugin_action_links');

/**
 * "View on GitHub" link in the plugin's row on the Plugins screen, beside
 * "Visit plugin site".
 *
 * @param array<int|string, string> $links
 * @param string                    $file
 * @return array<int|string, string>
 */
function sfcalc_plugin_row_meta(array $links, string $file): array {
	if (plugin_basename(SFCALC_FILE) === $file) {
		$links[] = '<a href="https://github.com/sferawebnyc/sfera-interactive-financial-calculators">' . esc_html__('View on GitHub', 'sfera-interactive-financial-calculators') . '</a>';
	}

	return $links;
}
add_filter('plugin_row_meta', 'sfcalc_plugin_row_meta', 10, 2);

/**
 * Small scheme thumbnail (shared look with the block editor picker).
 *
 * @param array<string, string> $colors
 */
function sfcalc_scheme_swatch(array $colors): string {
	return sprintf(
		'<span class="sfcalc-scheme__swatch" style="background:%1$s" aria-hidden="true"><span class="sfcalc-scheme__card" style="background:%2$s;box-shadow:inset 0 0 0 2px %3$s"><span class="sfcalc-scheme__value" style="background:%4$s"></span></span><span class="sfcalc-scheme__lines"><span style="background:%5$s"></span><span style="background:%5$s"></span></span></span>',
		esc_attr($colors['background'] ?? ''),
		esc_attr($colors['surface'] ?? ''),
		esc_attr($colors['highlight'] ?? ''),
		esc_attr($colors['accent'] ?? ''),
		esc_attr($colors['text'] ?? '')
	);
}

/**
 * Page markup.
 */
function sfcalc_render_settings_page(): void {
	if (! current_user_can('manage_options')) {
		return;
	}

	$roles    = sfcalc_color_roles();
	$groups   = sfcalc_color_groups();
	$defaults = sfcalc_default_colors();
	$current  = sfcalc_effective_site_colors();
	$schemes  = sfcalc_color_schemes();
	$previews = [
		'savings'  => __('Savings', 'sfera-interactive-financial-calculators'),
		'loan'     => __('Loan', 'sfera-interactive-financial-calculators'),
		'mortgage' => __('Mortgage', 'sfera-interactive-financial-calculators'),
	];
	?>
	<div class="wrap sfcalc-settings">
		<h1><?php esc_html_e('Financial Calculators', 'sfera-interactive-financial-calculators'); ?></h1>
		<p class="sfcalc-settings__intro">
			<?php esc_html_e('Choose the colors every calculator on your site uses. A block or shortcode can still pick its own scheme or colors.', 'sfera-interactive-financial-calculators'); ?>
		</p>

		<?php // The preview holds its own <form> elements, so it sits beside the settings form, never inside it. ?>
		<div class="sfcalc-settings__layout" data-sfcalc-settings>
				<form method="post" action="options.php" class="sfcalc-settings__controls" data-sfcalc-form>
					<?php settings_fields('sfcalc'); ?>

					<section class="sfcalc-card" aria-labelledby="sfcalc-schemes-title">
						<h2 id="sfcalc-schemes-title" class="sfcalc-card__title"><?php esc_html_e('Start from a scheme', 'sfera-interactive-financial-calculators'); ?></h2>
						<p class="sfcalc-card__help"><?php esc_html_e('Apply a ready-made palette, then fine-tune any color below.', 'sfera-interactive-financial-calculators'); ?></p>
						<div class="sfcalc-scheme sfcalc-scheme--wide" role="group" aria-labelledby="sfcalc-schemes-title">
							<?php foreach ($schemes as $slug => $scheme) : ?>
								<button type="button" class="sfcalc-scheme__option" data-sfcalc-scheme="<?php echo esc_attr($slug); ?>" aria-pressed="false">
									<?php echo sfcalc_scheme_swatch((array) $scheme['colors']); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in function. ?>
									<span class="sfcalc-scheme__label"><?php echo esc_html($scheme['label']); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</section>

					<section class="sfcalc-card" aria-labelledby="sfcalc-colors-title">
						<h2 id="sfcalc-colors-title" class="sfcalc-card__title"><?php esc_html_e('Colors', 'sfera-interactive-financial-calculators'); ?></h2>

						<?php foreach ($groups as $group => $group_label) : ?>
							<fieldset class="sfcalc-group">
								<legend class="sfcalc-group__title"><?php echo esc_html($group_label); ?></legend>
								<?php foreach ($roles as $role => $config) : ?>
									<?php if ($config['group'] !== $group) { continue; } ?>
									<div class="sfcalc-field">
										<label class="sfcalc-field__text" for="sfcalc-color-<?php echo esc_attr($role); ?>">
											<span class="sfcalc-field__label"><?php echo esc_html($config['label']); ?></span>
											<span class="sfcalc-field__help"><?php echo esc_html($config['help']); ?></span>
										</label>
										<div class="sfcalc-field__control">
											<input
												type="text"
												id="sfcalc-color-<?php echo esc_attr($role); ?>"
												name="sfcalc_colors[<?php echo esc_attr($role); ?>]"
												value="<?php echo esc_attr($current[ $role ] ?? ''); ?>"
												data-default-color="<?php echo esc_attr($defaults[ $role ] ?? ''); ?>"
												data-sfcalc-role="<?php echo esc_attr($role); ?>"
												class="sfcalc-color-input">
										</div>
									</div>
								<?php endforeach; ?>
							</fieldset>
						<?php endforeach; ?>

						<div class="sfcalc-readability" data-sfcalc-readability aria-live="polite">
							<p class="sfcalc-readability__title">
								<?php esc_html_e('Readability', 'sfera-interactive-financial-calculators'); ?>
								<span class="sfcalc-readability__summary" data-sfcalc-readability-summary></span>
							</p>
							<ul data-sfcalc-readability-list>
								<?php foreach (sfcalc_contrast_checks() as $key => $check) : ?>
									<li data-check="<?php echo esc_attr($key); ?>"><span><?php echo esc_html($check['label']); ?></span><span class="sfcalc-readability__ratio"></span></li>
								<?php endforeach; ?>
							</ul>
							<p class="sfcalc-readability__hint" data-sfcalc-readability-hint hidden>
								<?php esc_html_e('Low contrast makes figures hard to read, especially on phones and for people with low vision. Aim for the ratio shown on each line.', 'sfera-interactive-financial-calculators'); ?>
							</p>
						</div>
					</section>

					<div class="sfcalc-settings__actions">
						<?php submit_button(__('Save colors', 'sfera-interactive-financial-calculators'), 'primary', 'submit', false); ?>
						<button type="button" class="button" data-sfcalc-reset><?php esc_html_e('Reset to defaults', 'sfera-interactive-financial-calculators'); ?></button>
						<span class="sfcalc-settings__status" data-sfcalc-status aria-live="polite"></span>
					</div>
				</form>

				<div class="sfcalc-settings__preview">
					<div class="sfcalc-card sfcalc-card--preview">
						<div class="sfcalc-preview__bar">
							<h2 class="sfcalc-card__title"><?php esc_html_e('Preview', 'sfera-interactive-financial-calculators'); ?></h2>
							<div class="sfcalc-segmented" role="tablist" aria-label="<?php esc_attr_e('Calculator to preview', 'sfera-interactive-financial-calculators'); ?>">
								<?php $first = true; foreach ($previews as $type => $label) : ?>
									<button type="button" role="tab" id="sfcalc-tab-<?php echo esc_attr($type); ?>" aria-controls="sfcalc-panel-<?php echo esc_attr($type); ?>" aria-selected="<?php echo esc_attr($first ? 'true' : 'false'); ?>" tabindex="<?php echo esc_attr($first ? '0' : '-1'); ?>" data-sfcalc-tab="<?php echo esc_attr($type); ?>"><?php echo esc_html($label); ?></button>
								<?php $first = false; endforeach; ?>
							</div>
						</div>
						<?php $first = true; foreach ($previews as $type => $label) : ?>
							<div role="tabpanel" id="sfcalc-panel-<?php echo esc_attr($type); ?>" aria-labelledby="sfcalc-tab-<?php echo esc_attr($type); ?>" data-sfcalc-panel="<?php echo esc_attr($type); ?>" <?php echo esc_attr($first ? '' : 'hidden'); ?>>
								<?php
								echo sfcalc_render(['type' => $type, 'heading_tag' => 'h3']); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
								?>
							</div>
						<?php $first = false; endforeach; ?>
						<p class="sfcalc-preview__note"><?php esc_html_e('Try the inputs: the preview is a working calculator.', 'sfera-interactive-financial-calculators'); ?></p>
					</div>
				</div>
		</div>
	</div>
	<?php
}
