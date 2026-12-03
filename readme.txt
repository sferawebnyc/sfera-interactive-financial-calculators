=== Simple Financial Calculators ===
Contributors: yourwporgusername
Tags: calculator, loan calculator, mortgage calculator, savings, finance
Requires at least: 6.3
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accessible loan, mortgage, and savings calculators as a block and a shortcode. No dependencies, no build step.

== Description ==

Add a live loan, mortgage, or savings / certificate calculator to any page with the Financial Calculator block or the [financial_calculator] shortcode.

* Results update as visitors type
* Savings calculator with a growth chart, plus monthly, daily, or simple interest
* Any currency, formatted for the visitor's locale
* Six color schemes and seven adjustable colors, set site-wide (Settings → Financial Calculators), per block, or per shortcode, with a live preview and contrast check
* Accessible labels, live results, and a chart with a text summary
* Loads assets only where a calculator appears

== Installation ==

1. Upload the plugin folder to /wp-content/plugins/.
2. Activate it in Plugins.
3. Add the Financial Calculator block, or use the shortcode, e.g. [financial_calculator type="mortgage"].

== Frequently Asked Questions ==

= Do the calculators use live rates? =

No. Visitors enter their own rate. You can set the starting rate with a shortcode attribute or the sfcalc_calculator_types filter.

= How do I change the colors? =

Go to Settings → Financial Calculators for site-wide colors. To give one calculator different colors, use the block's Styles tab, or shortcode attributes such as scheme="midnight" or accent="#0b5cad".

= Does the mortgage estimate include taxes and insurance? =

No. It shows principal and interest only.

== Changelog ==

= 1.0.0 =
* Initial release.
