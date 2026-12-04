<?php
/**
 * Checks every built-in color scheme (and the plugin defaults) against the
 * WCAG 2.2 AA contrast checks in sfcalc_contrast_checks(). Exits 1 on failure.
 *
 * Usage: php bin/check-contrast.php
 *
 * @package SimpleFinancialCalculators
 */

// phpcs:disable

if (PHP_SAPI !== 'cli') {
	exit;
}

require __DIR__ . '/wp-stubs.php';
require dirname(__DIR__) . '/includes/colors.php';

$checks = sfcalc_contrast_checks();
$failed = 0;

foreach (sfcalc_color_schemes() as $slug => $scheme) {
	$results = sfcalc_check_contrast((array) $scheme['colors']);
	$lines   = [];

	foreach ($results as $key => $ratio) {
		$min  = $checks[ $key ]['min'];
		$pass = null !== $ratio && $ratio >= $min;
		$failed += $pass ? 0 : 1;
		$lines[] = sprintf(
			'  %s %-32s %s (needs %.1f:1)',
			$pass ? 'ok  ' : 'FAIL',
			$checks[ $key ]['label'],
			null === $ratio ? 'unparsable' : sprintf('%5.2f:1', $ratio),
			$min
		);
	}

	echo $scheme['label'], "\n", implode("\n", $lines), "\n";
}

echo $failed ? "\n{$failed} check(s) failed.\n" : "\nAll schemes meet WCAG 2.2 AA.\n";
exit($failed ? 1 : 0);
