/**
 * Settings → Financial Calculators: color pickers, schemes, readability
 * check, and a live preview.
 */
(function ($) {
	'use strict';

	var data = window.sfcalcAdmin || {};
	var roles = data.roles || {};
	var schemes = data.schemes || {};
	var defaults = data.defaults || {};
	var t = data.i18n || {};

	var $form = $('[data-sfcalc-settings]');
	if (!$form.length) {
		return;
	}

	var $inputs = $form.find('[data-sfcalc-role]');
	var $status = $form.find('[data-sfcalc-status]');
	var colors = {};
	var saved = {};
	var applying = false;

	/* ------------------------------------------------------------------ *
	 * Contrast
	 * ------------------------------------------------------------------ */

	function toRgb(color) {
		var hex = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(color || '');
		if (!hex) {
			return null;
		}
		var h = hex[1].length === 3 ? hex[1].replace(/./g, '$&$&') : hex[1];
		return [0, 2, 4].map(function (i) { return parseInt(h.substr(i, 2), 16); });
	}

	function luminance(rgb) {
		var v = rgb.map(function (ch) {
			ch /= 255;
			return ch <= 0.03928 ? ch / 12.92 : Math.pow((ch + 0.055) / 1.055, 2.4);
		});
		return 0.2126 * v[0] + 0.7152 * v[1] + 0.0722 * v[2];
	}

	function ratio(a, b) {
		var la = luminance(a);
		var lb = luminance(b);
		return (Math.max(la, lb) + 0.05) / (Math.min(la, lb) + 0.05);
	}

	/** Lowest ratio for one check from sfcalc_contrast_checks(), or null. */
	function checkRatio(check) {
		var lowest = null;

		check.pairs.every(function (pair) {
			var fg = toRgb(colors[pair[0]]);
			var over = toRgb(colors[pair[1]]);
			var against = toRgb(colors[pair[3]]);

			if (!fg || !over || !against) {
				lowest = null;
				return false;
			}

			var mixed = fg.map(function (ch, i) { return ch * pair[2] + over[i] * (1 - pair[2]); });
			var r = ratio(mixed, against);
			lowest = lowest === null ? r : Math.min(lowest, r);
			return true;
		});

		return lowest;
	}

	function updateReadability() {
		var failing = 0;
		var checks = data.checks || {};
		var $box = $form.find('[data-sfcalc-readability]');

		$box.find('li[data-check]').each(function () {
			var $li = $(this);
			var check = checks[$li.attr('data-check')];
			if (!check) {
				return;
			}

			var min = Number(check.min);
			var value = checkRatio(check);
			var pass = value === null || value >= min;

			if (!pass) {
				failing += 1;
			}

			$li.toggleClass('is-ok', pass).toggleClass('is-warn', !pass);
			$li.find('.sfcalc-readability__ratio')
				.text(value === null ? '—' : value.toFixed(1) + ':1 ' + (pass ? '✓' : '!'))
				.attr('title', (t.needs || '%s').replace('%s', String(min)));
		});

		$box.find('[data-sfcalc-readability-summary]')
			.text(failing ? (t.toReview || '%d').replace('%d', String(failing)) : t.allClear)
			.toggleClass('is-ok', !failing)
			.toggleClass('is-warn', failing > 0);
		$box.find('[data-sfcalc-readability-hint]').prop('hidden', !failing);
	}

	/* ------------------------------------------------------------------ *
	 * Preview + state
	 * ------------------------------------------------------------------ */

	function updatePreview() {
		$form.find('.sfcalc-settings__preview .sfcalc').each(function () {
			var section = this;
			Object.keys(roles).forEach(function (role) {
				if (colors[role]) {
					section.style.setProperty(roles[role]['var'], colors[role]);
				}
			});
		});
	}

	function sameColors(a, b) {
		return Object.keys(roles).every(function (role) {
			return String(a[role] || '').toLowerCase() === String(b[role] || '').toLowerCase();
		});
	}

	function updateSchemes() {
		$form.find('[data-sfcalc-scheme]').each(function () {
			var scheme = schemes[$(this).attr('data-sfcalc-scheme')];
			var match = !!scheme && sameColors(scheme.colors, colors);
			$(this).toggleClass('is-selected', match).attr('aria-pressed', match ? 'true' : 'false');
		});
	}

	function isDirty() {
		return !sameColors(colors, saved);
	}

	function updateStatus() {
		var dirty = isDirty();
		$status.text(dirty ? t.unsaved : '').toggleClass('is-dirty', dirty);
	}

	function refresh() {
		updatePreview();
		updateReadability();
		updateSchemes();
		updateStatus();
	}

	function setColor(role, value) {
		colors[role] = value || defaults[role];
		if (!applying) {
			refresh();
		}
	}

	/** Sets several colors at once, refreshing the UI a single time. */
	function applyColors(next) {
		applying = true;
		Object.keys(roles).forEach(function (role) {
			if (next[role]) {
				$inputs.filter('[data-sfcalc-role="' + role + '"]').wpColorPicker('color', next[role]);
				colors[role] = next[role];
			}
		});
		applying = false;
		refresh();
	}

	/* ------------------------------------------------------------------ *
	 * Wire up
	 * ------------------------------------------------------------------ */

	$inputs.each(function () {
		var $input = $(this);
		var role = $input.attr('data-sfcalc-role');

		colors[role] = $input.val() || defaults[role];
		saved[role] = colors[role];

		$input.wpColorPicker({
			change: function (event, ui) {
				setColor(role, ui.color.toString());
			},
			clear: function () {
				// "Default" button: Iris sets the default value right after this.
				setTimeout(function () { setColor(role, $input.val()); }, 0);
			},
		});

		// Typing a hex by hand.
		$input.on('input', function () {
			if (/^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test($input.val())) {
				setColor(role, $input.val());
			}
		});
	});

	$form.on('click', '[data-sfcalc-scheme]', function () {
		var scheme = schemes[$(this).attr('data-sfcalc-scheme')];
		if (scheme) {
			applyColors(scheme.colors);
		}
	});

	$form.on('click', '[data-sfcalc-reset]', function () {
		applyColors(defaults);
	});

	// Preview tabs (arrow keys move between them, as in a native tablist).
	var $tabs = $form.find('[data-sfcalc-tab]');

	function selectTab($tab) {
		$tabs.attr({ 'aria-selected': 'false', tabindex: '-1' });
		$tab.attr({ 'aria-selected': 'true', tabindex: '0' });
		$form.find('[data-sfcalc-panel]').prop('hidden', true);
		$form.find('[data-sfcalc-panel="' + $tab.attr('data-sfcalc-tab') + '"]').prop('hidden', false);
	}

	$tabs.on('click', function () {
		selectTab($(this));
	}).on('keydown', function (event) {
		var index = $tabs.index(this);
		var next = null;

		if (event.key === 'ArrowRight') {
			next = (index + 1) % $tabs.length;
		} else if (event.key === 'ArrowLeft') {
			next = (index - 1 + $tabs.length) % $tabs.length;
		} else if (event.key === 'Home') {
			next = 0;
		} else if (event.key === 'End') {
			next = $tabs.length - 1;
		}

		if (next !== null) {
			event.preventDefault();
			selectTab($tabs.eq(next));
			$tabs.eq(next).trigger('focus');
		}
	});

	$form.find('[data-sfcalc-form]').on('submit', function () {
		saved = $.extend({}, colors);
	});

	$(window).on('beforeunload', function () {
		return isDirty() ? t.leave : undefined;
	});

	refresh();
}(jQuery));
