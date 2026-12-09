# Sfera Interactive Financial Calculators

Accessible **loan**, **mortgage**, and **savings / certificate** calculators for WordPress, available as a block and a shortcode.

- No dependencies: no ACF, no jQuery, no build step
- Live results as visitors type, with an SVG growth chart for savings
- Savings support monthly, daily, or simple (non-compounding) interest
- Any currency (ISO 4217), formatted for the visitor's locale with `Intl.NumberFormat`
- **Color customization without code**: six ready-made schemes, seven adjustable colors, a live preview, and a built-in contrast check, set site-wide, per block, or per shortcode
- Accessible: real `<label>`s, `aria-live` results, a labelled chart with a text summary, visible focus states. **Every built-in color scheme meets WCAG 2.2 AA contrast**, checked automatically on each release.
- Assets load only on pages that show a calculator
- Ready for translation

**[Live demo →](https://sferawebnyc.github.io/sfera-interactive-financial-calculators/)**

## Installation

1. Download or clone this repository into `wp-content/plugins/sfera-interactive-financial-calculators`.
2. Activate **Sfera Interactive Financial Calculators** in **Plugins**.

Requires WordPress 6.3+ and PHP 7.4+.

## Usage

### Block

Add the **Financial Calculator** block (in the Widgets category). In the sidebar you can choose:

| Setting | Options |
| --- | --- |
| Calculator type | Loan, Mortgage, Savings / Certificate |
| Interest (savings) | Compounded monthly, Compounded daily, Simple interest |
| Rate field label (savings) | Annual rate, APY, APR, Annual dividend rate |
| Currency | Any ISO code, e.g. `USD`, `EUR`, `GBP` |
| Headline, description, heading level | Leave empty to use the defaults |

Under the **Styles** tab, pick a **color scheme** or adjust each color individually. The preview updates as you click, and a **Readability** check flags any colors that are hard to read. Use **Use site colors** to go back to the site-wide settings.

The block also supports wide alignment, anchors, and spacing.

### Shortcode

```text
[sfcalc_calculator type="loan"]
[sfcalc_calculator type="mortgage" rate="5.75" years="15"]
[sfcalc_calculator type="savings" compounding="simple" rate_label="apy" deposit="5000" months="18"]
```

| Attribute | Default | Notes |
| --- | --- | --- |
| `type` | `loan` | `loan`, `mortgage`, `savings` |
| `headline` | type default | |
| `description` | type default | |
| `heading` | `h2` | `h2`, `h3`, `h4` |
| `currency` | `USD` | ISO 4217 code |
| `compounding` | `monthly` | Savings only: `monthly`, `daily`, `simple` |
| `rate_label` | `rate` | Savings only: `rate`, `apy`, `apr`, `dividend`, or your own text |

| `scheme` | site colors | `forest`, `ocean`, `slate`, `plum`, `sunset`, `midnight` |
| `background`, `text`, `field_background`, `field_text`, `accent`, `highlight`, `chart_reference` | scheme / site colors | Any hex, `rgb()`, `hsl()`, or color name |

```text
[sfcalc_calculator type="loan" scheme="midnight"]
[sfcalc_calculator type="savings" accent="#7c3aed" highlight="#7c3aed" background="#f5f3ff"]
```

You can also set the starting value of any input:

| Type | Inputs |
| --- | --- |
| Loan | `amount`, `rate`, `months` |
| Mortgage | `home_price`, `down_payment`, `rate`, `years` |
| Savings | `deposit`, `rate`, `months` |

## Colors

Colors are applied in layers, with later layers winning:

1. **Plugin defaults**: the Forest scheme
2. **Site colors**: **Settings → Financial Calculators**, with scheme presets, color pickers, a working live preview, and a readability check
3. **Scheme** on a block or shortcode
4. **Individual colors** on a block or shortcode

| Color | Used for | CSS custom property |
| --- | --- | --- |
| Background | The calculator panel | `--sfcalc-bg` |
| Text | Headline, labels, totals | `--sfcalc-text` |
| Field background | Inputs and the result card | `--sfcalc-surface` |
| Field text | Typed values and the result card label | `--sfcalc-surface-text` |
| Result & chart | Main result figure, chart line | `--sfcalc-accent` |
| Highlight | Result card outline, focus ring | `--sfcalc-highlight` |
| Chart reference line | Starting-deposit line in the chart | `--sfcalc-secondary` |

Muted text and borders are mixed from the current text color, so they work on light and dark schemes alike.

### Accessibility

Every built-in scheme meets WCAG 2.2 AA:

| Check | Minimum |
| --- | --- |
| Text and secondary text on the panel | 4.5:1 |
| Field text and the result label on fields | 4.5:1 |
| Result figure on the result card (large text) | 3:1 |
| Field outlines against the field and the panel | 3:1 |
| Focus ring and result outline | 3:1 |
| Chart line and reference line | 3:1 |

`php bin/check-contrast.php` runs these checks on every scheme (and `bin/build-zip.sh` refuses to build if one fails). The same checks power the **Readability** panel in the block editor and on the settings page, so custom colors get the same feedback.

You can still set the colors in CSS:

```css
.sfcalc {
	--sfcalc-accent: #0b5cad;
	--sfcalc-radius: 0.5rem;
	--sfcalc-heading-font: Georgia, serif;
}
```

Add your own scheme, and it appears in the block editor, the settings page, and the `scheme` shortcode attribute:

```php
add_filter('sfcalc_color_schemes', function (array $schemes): array {
	$schemes['brand'] = [
		'label'  => 'Brand',
		'colors' => [
			'background'  => '#fdf8f3',
			'text'        => '#1c1917',
			'surface'     => '#ffffff',
			'surfaceText' => '#1c1917',
			'accent'      => '#9a3412',
			'highlight'   => '#ea580c',
			'secondary'   => '#78716c',
		],
	];
	return $schemes;
});
```

## Customizing defaults

Change the default copy or starting values with the `sfcalc_calculator_types` filter:

```php
add_filter('sfcalc_calculator_types', function (array $types): array {
	$types['mortgage']['defaults']['rate'] = 5.99;
	$types['savings']['headline_default']  = 'See How Your Savings Grow';
	return $types;
});
```

## How the numbers are calculated

| Calculator | Formula |
| --- | --- |
| Loan / mortgage | Standard amortization: `P · r(1+r)^n / ((1+r)^n − 1)` with monthly rate `r` (a 0% rate divides evenly) |
| Savings, monthly | `P · (1 + r/12)^months` |
| Savings, daily | `P · (1 + r/365)^(365 · years)` |
| Savings, simple | `P · (1 + r · years)` |

Mortgage results are principal and interest only (no taxes, insurance, or PMI). All results are labelled as estimates.

## Development

```text
sfera-interactive-financial-calculators.php   Plugin header, asset registration, JS strings
includes/calculators.php           Types, defaults, option lists
includes/colors.php                Color roles, schemes, sanitizing, CSS output
includes/settings.php              Settings → Financial Calculators
includes/render.php                Shared markup (block + shortcode)
includes/shortcode.php             [sfcalc_calculator]
includes/block.php                 Block registration, editor data
blocks/calculator/                 block.json, server render, editor UI (no build)
assets/calculator.js               Math (pure functions) + DOM behaviour
assets/calculator.css              Styles and custom properties
assets/controls.css                Scheme picker / color controls (editor + settings)
assets/admin.js, admin.css         Settings page
tests/calculator.test.js           Math unit tests
bin/build-demo.php                 Generates docs/ (GitHub Pages demo)
bin/build-zip.sh                   Builds the WordPress.org release zip
bin/check-contrast.php             WCAG contrast check for every scheme
bin/wp-stubs.php                   WordPress stubs for the bin/ scripts
.wordpress-org/                    Directory icon, banner, screenshots
.github/workflows/deploy.yml       Publishes tagged releases to WordPress.org
```

Run the math tests (Node 18+):

```bash
node --test tests/
```

Rebuild the static demo after changing templates or assets:

```bash
php bin/build-demo.php
```

To publish the demo, turn on GitHub Pages for the `docs/` folder on `main`.

## Releasing to WordPress.org

Build the release zip (leaves out everything in `.distignore`):

```bash
bin/build-zip.sh
```

**First release:** upload `dist/sfera-interactive-financial-calculators.zip` at [wordpress.org/plugins/developers/add](https://wordpress.org/plugins/developers/add/) and wait for the review team's approval.

**After approval:** add `SVN_USERNAME` and `SVN_PASSWORD` as GitHub Actions secrets. Then each release is:

1. Bump the version in `sfera-interactive-financial-calculators.php` (header and `SFCALC_VERSION`) and in `readme.txt` (`Stable tag` and changelog).
2. Commit, then tag and push the tag: `git tag 1.0.1 && git push origin 1.0.1`.

The workflow checks that the tag matches both versions, then publishes to SVN, including the images in `.wordpress-org/`.

## License

GPL-2.0-or-later
