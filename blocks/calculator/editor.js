/**
 * Editor UI for the Financial Calculator block.
 *
 * Plain ES5 + wp globals so the plugin needs no build step. The markup comes
 * from PHP through ServerSideRender; the front-end script is then run on it
 * so the preview shows live results. Color changes are applied instantly
 * through CSS custom properties without another server round trip.
 */
(function (wp) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useRef = wp.element.useRef;
	var useEffect = wp.element.useEffect;
	var __ = wp.i18n.__;
	var sprintf = wp.i18n.sprintf;
	var be = wp.blockEditor;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;

	var data = window.sfcalcEditor || {};
	var ROLES = data.colorRoles || {};
	var GROUPS = data.colorGroups || {};
	var SCHEMES = data.schemes || {};
	var SITE = data.siteColors || {};

	/* ------------------------------------------------------------------ *
	 * Color helpers
	 * ------------------------------------------------------------------ */

	var SAFE_COLOR = /^(#[0-9a-f]{3,8}|(rgba?|hsla?)\([0-9a-z.%\s,\/+-]+\)|var\(--wp--preset--color--[a-z0-9-]+\)|[a-z]{3,20})$/i;

	/** A copy of a scheme's colors, so callers can never change the shared scheme. */
	function schemeColors(slug) {
		return slug && SCHEMES[slug] ? Object.assign({}, SCHEMES[slug].colors) : {};
	}

	/** Base colors before individual overrides: scheme, else site colors. */
	function baseColors(scheme) {
		return Object.assign({}, SITE, schemeColors(scheme));
	}

	function effectiveColors(attributes) {
		return Object.assign(baseColors(attributes.scheme), attributes.colors || {});
	}

	function toRgb(color) {
		var hex = /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(color || '');
		if (hex) {
			var h = hex[1].length === 3 ? hex[1].replace(/./g, '$&$&') : hex[1];
			return [0, 2, 4].map(function (i) { return parseInt(h.substr(i, 2), 16); });
		}
		var rgb = /^rgba?\(\s*(\d+)[\s,]+(\d+)[\s,]+(\d+)/i.exec(color || '');
		return rgb ? [Number(rgb[1]), Number(rgb[2]), Number(rgb[3])] : null;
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

	/**
	 * Runs the WCAG checks defined in PHP (sfcalc_contrast_checks()). Each pair
	 * mixes a foreground over a background at an opacity, as the CSS does, and
	 * compares the result with another color. Returns the lowest ratio per check.
	 */
	function runChecks(colors) {
		var checks = data.contrastChecks || {};

		return Object.keys(checks).map(function (key) {
			var check = checks[key];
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

			return { key: key, label: check.label, min: Number(check.min), ratio: lowest };
		});
	}

	function cssFor(selector, colors) {
		var decl = Object.keys(ROLES).map(function (role) {
			var value = colors[role];
			return value && SAFE_COLOR.test(value) ? ROLES[role]['var'] + ':' + value + ';' : '';
		}).join('');
		return decl ? selector + '{' + decl + '}' : '';
	}

	/** Theme palette from theme.json, across WordPress versions. */
	var useThemePalette = be.useSettings
		? function () { return be.useSettings('color.palette')[0]; }
		: function () { return be.useSetting('color.palette'); };

	function flattenPalette(palette) {
		if (Array.isArray(palette)) {
			return palette;
		}
		if (palette && typeof palette === 'object') {
			return [].concat(palette.custom || [], palette.theme || [], palette['default'] || []);
		}
		return [];
	}

	/* ------------------------------------------------------------------ *
	 * Scheme picker
	 * ------------------------------------------------------------------ */

	function SchemeSwatch(props) {
		var colors = props.colors;
		return el('span', {
			className: 'sfcalc-scheme__swatch',
			style: { background: colors.background, color: colors.text },
			'aria-hidden': true,
		},
			el('span', { className: 'sfcalc-scheme__card', style: { background: colors.surface, boxShadow: 'inset 0 0 0 2px ' + colors.highlight } },
				el('span', { className: 'sfcalc-scheme__value', style: { background: colors.accent } })
			),
			el('span', { className: 'sfcalc-scheme__lines' },
				el('span', { style: { background: colors.text } }),
				el('span', { style: { background: colors.text } })
			)
		);
	}

	function SchemePicker(props) {
		var options = [{ slug: '', label: __('Site colors', 'sfera-interactive-financial-calculators'), colors: SITE }].concat(
			Object.keys(SCHEMES).map(function (slug) {
				return { slug: slug, label: SCHEMES[slug].label, colors: SCHEMES[slug].colors };
			})
		);

		return el('div', { className: 'sfcalc-scheme', role: 'group', 'aria-label': __('Color scheme', 'sfera-interactive-financial-calculators') },
			options.map(function (option) {
				var selected = props.value === option.slug;
				return el('button', {
					key: option.slug || 'site',
					type: 'button',
					className: 'sfcalc-scheme__option' + (selected ? ' is-selected' : ''),
					'aria-pressed': selected,
					onClick: function () { props.onChange(option.slug); },
				},
					el(SchemeSwatch, { colors: Object.assign({}, SITE, option.colors) }),
					el('span', { className: 'sfcalc-scheme__label' }, option.label)
				);
			})
		);
	}

	/* ------------------------------------------------------------------ *
	 * One color role
	 * ------------------------------------------------------------------ */

	function ColorRow(props) {
		var role = props.role;
		var config = ROLES[role];
		var isCustom = props.isCustom;

		return el(c.Dropdown, {
			className: 'sfcalc-color',
			contentClassName: 'sfcalc-color__popover',
			popoverProps: { placement: 'left-start', offset: 36, shift: true },
			renderToggle: function (toggle) {
				return el('button', {
					type: 'button',
					className: 'sfcalc-color__toggle' + (toggle.isOpen ? ' is-open' : ''),
					'aria-expanded': toggle.isOpen,
					onClick: toggle.onToggle,
				},
					el(c.ColorIndicator, { colorValue: props.value }),
					el('span', { className: 'sfcalc-color__text' },
						el('span', { className: 'sfcalc-color__label' }, config.label),
						el('span', { className: 'sfcalc-color__help' }, config.help)
					),
					isCustom && el('span', { className: 'sfcalc-color__badge' }, __('Custom', 'sfera-interactive-financial-calculators'))
				);
			},
			renderContent: function () {
				return el('div', { className: 'sfcalc-color__panel' },
					el('p', { className: 'sfcalc-color__panel-title' }, config.label),
					el('p', { className: 'sfcalc-color__panel-help' }, config.help),
					el(c.ColorPalette, {
						colors: props.palette,
						value: props.value,
						clearable: false,
						enableAlpha: false,
						__experimentalIsRenderedInSidebar: true,
						onChange: function (value) { props.onChange(value || undefined); },
					}),
					isCustom && el('div', { className: 'sfcalc-color__panel-footer' },
						el(c.Button, {
							variant: 'tertiary',
							size: 'small',
							onClick: function () { props.onChange(undefined); },
						}, props.resetLabel)
					)
				);
			},
		});
	}

	/* ------------------------------------------------------------------ *
	 * Readability check
	 * ------------------------------------------------------------------ */

	function Readability(props) {
		var colors = props.colors;
		var checks = runChecks(colors).filter(function (check) { return check.ratio !== null; });

		if (!checks.length) {
			return null;
		}

		var failing = checks.filter(function (check) { return check.ratio < check.min; }).length;

		return el('div', { className: 'sfcalc-readability' },
			el('p', { className: 'sfcalc-readability__title' },
				__('Readability', 'sfera-interactive-financial-calculators'),
				el('span', { className: 'sfcalc-readability__summary ' + (failing ? 'is-warn' : 'is-ok') },
					/* translators: %d: number of color pairs with low contrast. */
					failing ? sprintf(__('%d to review', 'sfera-interactive-financial-calculators'), failing) : __('All clear', 'sfera-interactive-financial-calculators')
				)
			),
			el('ul', null, checks.map(function (check) {
				var pass = check.ratio >= check.min;
				return el('li', { key: check.key, className: pass ? 'is-ok' : 'is-warn' },
					el('span', null, check.label),
					el('span', {
						className: 'sfcalc-readability__ratio',
						/* translators: %s: minimum contrast ratio, e.g. 4.5. */
						title: sprintf(__('Needs at least %s:1', 'sfera-interactive-financial-calculators'), check.min),
					}, check.ratio.toFixed(1) + ':1 ' + (pass ? '✓' : '!'))
				);
			})),
			failing > 0 && el('p', { className: 'sfcalc-readability__hint' },
				__('Low contrast makes figures hard to read, especially on phones and for people with low vision.', 'sfera-interactive-financial-calculators')
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Colors panel
	 * ------------------------------------------------------------------ */

	function ColorsPanel(props) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var overrides = attributes.colors || {};
		var base = baseColors(attributes.scheme);
		var colors = effectiveColors(attributes);
		var themePalette = flattenPalette(useThemePalette());
		var hasChanges = !!attributes.scheme || Object.keys(overrides).length > 0;
		var resetLabel = attributes.scheme
			/* translators: %s: color scheme name. */
			? sprintf(__('Reset to %s', 'sfera-interactive-financial-calculators'), SCHEMES[attributes.scheme] ? SCHEMES[attributes.scheme].label : '')
			: __('Reset to site color', 'sfera-interactive-financial-calculators');

		var schemePalette = Object.keys(ROLES).map(function (role) {
			return { name: ROLES[role].label, color: base[role], slug: 'sfcalc-' + role };
		}).filter(function (item, index, list) {
			return item.color && list.findIndex(function (other) { return other.color === item.color; }) === index;
		});

		var palette = [{ name: attributes.scheme ? __('Scheme', 'sfera-interactive-financial-calculators') : __('Site colors', 'sfera-interactive-financial-calculators'), colors: schemePalette }];
		if (themePalette.length) {
			palette.push({ name: __('Theme', 'sfera-interactive-financial-calculators'), colors: themePalette });
		}

		function setColor(role, value) {
			var next = Object.assign({}, overrides);
			if (value === undefined || value === base[role]) {
				delete next[role];
			} else {
				next[role] = value;
			}
			setAttributes({ colors: next });
		}

		var groups = Object.keys(GROUPS).map(function (group) {
			var roles = Object.keys(ROLES).filter(function (role) { return ROLES[role].group === group; });
			return el('div', { key: group, className: 'sfcalc-colors__group' },
				el('p', { className: 'sfcalc-colors__group-title' }, GROUPS[group]),
				el('div', { className: 'sfcalc-colors__list' }, roles.map(function (role) {
					return el(ColorRow, {
						key: role,
						role: role,
						value: colors[role],
						isCustom: Object.prototype.hasOwnProperty.call(overrides, role),
						palette: palette,
						resetLabel: resetLabel,
						onChange: function (value) { setColor(role, value); },
					});
				}))
			);
		});

		return el(Fragment, null,
			el(c.PanelBody, { title: __('Color scheme', 'sfera-interactive-financial-calculators'), className: 'sfcalc-panel' },
				el(SchemePicker, {
					value: attributes.scheme || '',
					onChange: function (slug) { setAttributes({ scheme: slug, colors: {} }); },
				}),
				el('p', { className: 'sfcalc-panel__note' },
					__('Picking a scheme replaces any custom colors on this block.', 'sfera-interactive-financial-calculators')
				)
			),
			el(c.PanelBody, { title: __('Colors', 'sfera-interactive-financial-calculators'), className: 'sfcalc-panel' },
				groups,
				el(Readability, { colors: colors }),
				el('div', { className: 'sfcalc-panel__actions' },
					el(c.Button, {
						variant: 'secondary',
						size: 'compact',
						disabled: !hasChanges,
						onClick: function () { setAttributes({ scheme: '', colors: {} }); },
					}, __('Use site colors', 'sfera-interactive-financial-calculators')),
					data.settingsUrl && el(c.ExternalLink, { href: data.settingsUrl }, __('Edit site colors', 'sfera-interactive-financial-calculators'))
				)
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Live preview
	 * ------------------------------------------------------------------ */

	function Preview(props) {
		var ref = useRef(null);

		useEffect(function () {
			var node = ref.current;
			if (!node || !window.SFCalc) {
				return undefined;
			}

			var Observer = (node.ownerDocument.defaultView || window).MutationObserver;
			var observer = new Observer(function () { window.SFCalc.init(node); });
			observer.observe(node, { childList: true, subtree: true });
			window.SFCalc.init(node);

			return function () { observer.disconnect(); };
		}, []);

		// Colors are excluded so changing them never re-fetches the preview.
		var renderAttributes = Object.assign({}, props.attributes, { scheme: '', colors: {} });

		return el('div', { ref: ref, className: 'sfcalc-editor-preview' },
			el(c.Disabled, null, el(ServerSideRender, {
				block: 'sfcalc/calculator',
				attributes: renderAttributes,
			}))
		);
	}

	/* ------------------------------------------------------------------ *
	 * Block
	 * ------------------------------------------------------------------ */

	wp.blocks.registerBlockType('sfcalc/calculator', {
		edit: function (props) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var isSavings = attributes.type === 'savings';
			var blockProps = be.useBlockProps();
			var colorCss = cssFor(
				'#' + blockProps.id + ' .sfcalc',
				Object.assign({}, schemeColors(attributes.scheme), attributes.colors || {})
			);

			var settings = el(c.PanelBody, { title: __('Calculator', 'sfera-interactive-financial-calculators') },
				el(c.SelectControl, {
					label: __('Calculator type', 'sfera-interactive-financial-calculators'),
					value: attributes.type,
					options: data.types,
					onChange: function (value) { setAttributes({ type: value }); },
					__nextHasNoMarginBottom: true,
				}),
				isSavings && el(c.SelectControl, {
					label: __('Interest', 'sfera-interactive-financial-calculators'),
					value: attributes.compounding,
					options: data.compounding,
					onChange: function (value) { setAttributes({ compounding: value }); },
					__nextHasNoMarginBottom: true,
				}),
				isSavings && el(c.SelectControl, {
					label: __('Rate field label', 'sfera-interactive-financial-calculators'),
					value: attributes.rateLabel,
					options: data.rateLabels,
					onChange: function (value) { setAttributes({ rateLabel: value }); },
					__nextHasNoMarginBottom: true,
				}),
				el(c.TextControl, {
					label: __('Currency (ISO code)', 'sfera-interactive-financial-calculators'),
					value: attributes.currency,
					maxLength: 3,
					onChange: function (value) { setAttributes({ currency: value.toUpperCase() }); },
					__nextHasNoMarginBottom: true,
				})
			);

			var copy = el(c.PanelBody, { title: __('Text', 'sfera-interactive-financial-calculators'), initialOpen: false },
				el(c.TextControl, {
					label: __('Headline', 'sfera-interactive-financial-calculators'),
					help: __('Leave empty to use the default for this calculator type.', 'sfera-interactive-financial-calculators'),
					value: attributes.headline,
					onChange: function (value) { setAttributes({ headline: value }); },
					__nextHasNoMarginBottom: true,
				}),
				el(c.SelectControl, {
					label: __('Heading level', 'sfera-interactive-financial-calculators'),
					value: String(attributes.headingLevel),
					options: [
						{ value: '2', label: 'H2' },
						{ value: '3', label: 'H3' },
						{ value: '4', label: 'H4' },
					],
					onChange: function (value) { setAttributes({ headingLevel: Number(value) }); },
					__nextHasNoMarginBottom: true,
				}),
				el(c.TextareaControl, {
					label: __('Description', 'sfera-interactive-financial-calculators'),
					help: __('Leave empty to use the default for this calculator type.', 'sfera-interactive-financial-calculators'),
					value: attributes.description,
					onChange: function (value) { setAttributes({ description: value }); },
					__nextHasNoMarginBottom: true,
				})
			);

			return el('div', blockProps,
				el(be.InspectorControls, null, settings, copy),
				el(be.InspectorControls, { group: 'styles' },
					el(ColorsPanel, { attributes: attributes, setAttributes: setAttributes })
				),
				colorCss && el('style', null, colorCss),
				el(Preview, { attributes: attributes })
			);
		},
		save: function () {
			return null;
		},
	});
}(window.wp));
