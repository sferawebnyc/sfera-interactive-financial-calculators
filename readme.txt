=== Sfera Interactive Financial Calculators ===
Contributors: stanfelix
Tags: calculator, loan calculator, mortgage calculator, savings calculator, finance
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accessible loan, mortgage, and savings calculators as a block and a shortcode, with color schemes and a live preview.

== Description ==

Add a live loan, mortgage, or savings / certificate calculator to any page with the **Financial Calculator** block or the `[sfcalc_calculator]` shortcode. Results update as visitors type.

= Calculators =

* **Loan**: monthly payment, total interest, and total paid
* **Mortgage**: principal and interest from home price, down payment, rate, and term
* **Savings / certificate**: value at maturity and interest earned, with a growth chart. Choose monthly, daily, or simple (non-compounding) interest.

= Colors without code =

* Six ready-made color schemes, including a dark scheme, all meeting WCAG 2.2 AA contrast
* Seven adjustable colors with plain-language names
* Site-wide colors under **Settings → Financial Calculators**, with a working live preview
* Per-block colors in the editor's Styles tab, and per-shortcode colors through attributes
* A built-in readability check tests your custom colors against the same WCAG contrast rules

= Built to fit in =

* Any currency, formatted for the visitor's locale
* Accessible labels, live-announced results, visible focus states, and a chart with a text summary
* Loads its CSS and JavaScript only on pages that show a calculator
* No jQuery on the front end, no external requests, no tracking
* Ready for translation

= Shortcode =

`[sfcalc_calculator type="loan"]`
`[sfcalc_calculator type="mortgage" rate="5.75" years="15" scheme="ocean"]`
`[sfcalc_calculator type="savings" compounding="simple" rate_label="apy" deposit="5000" months="18"]`

Attributes:

* `type`: `loan`, `mortgage`, or `savings`
* `headline`, `description`: replace the default text
* `heading`: `h2`, `h3`, or `h4`
* `currency`: an ISO 4217 code such as `USD`, `EUR`, or `GBP`
* `compounding` (savings): `monthly`, `daily`, or `simple`
* `rate_label` (savings): `rate`, `apy`, `apr`, `dividend`, or your own text
* `scheme`: `forest`, `ocean`, `slate`, `plum`, `sunset`, or `midnight`
* Colors: `background`, `text`, `field_background`, `field_text`, `accent`, `highlight`, `chart_reference`
* Starting values: `amount`, `rate`, `months` (loan); `home_price`, `down_payment`, `rate`, `years` (mortgage); `deposit`, `rate`, `months` (savings)

= For developers =

* `sfcalc_calculator_types` filter: change default text and starting values
* `sfcalc_color_schemes` filter: add your own color schemes
* CSS custom properties such as `--sfcalc-accent` for theme-level styling

Development happens on [GitHub](https://github.com/sferawebnyc/sfera-interactive-financial-calculators).

== Installation ==

1. In your dashboard, go to **Plugins → Add New**, search for "Sfera Interactive Financial Calculators", then install and activate it. Or upload the plugin folder to `/wp-content/plugins/` and activate it on the **Plugins** screen.
2. Optional: choose site-wide colors under **Settings → Financial Calculators**.
3. Add the **Financial Calculator** block to a page, or use the `[sfcalc_calculator]` shortcode.

== Frequently Asked Questions ==

= Do the calculators use live rates? =

No. Visitors enter their own rate. You can set the starting rate with a shortcode attribute or the `sfcalc_calculator_types` filter.

= Does the mortgage estimate include taxes and insurance? =

No. It shows principal and interest only. Taxes, insurance, PMI, and HOA dues are not included.

= How do I change the colors? =

Go to **Settings → Financial Calculators** for site-wide colors. To give one calculator different colors, use the block's **Styles** tab, or shortcode attributes such as `scheme="midnight"` or `accent="#0b5cad"`.

= Does the plugin collect any data? =

No. The calculations run in the visitor's browser. Nothing is stored, sent to another server, or tracked.

= Does it work with classic themes and page builders? =

Yes. Use the shortcode anywhere shortcodes are supported.

== Changelog ==

= 1.0.0 =
* Initial release: loan, mortgage, and savings calculators as a block and a shortcode.
* Color schemes, per-color customization, site-wide settings with a live preview, and a readability check.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
