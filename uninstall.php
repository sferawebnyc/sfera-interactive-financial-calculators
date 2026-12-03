<?php
/**
 * Removes plugin data when the plugin is deleted.
 *
 * @package SimpleFinancialCalculators
 */

if (! defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}

delete_option('sfcalc_colors');
