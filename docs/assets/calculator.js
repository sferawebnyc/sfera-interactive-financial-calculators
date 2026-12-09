/**
 * Sfera Interactive Financial Calculators: front-end behaviour.
 *
 * The math lives in pure functions (exported for Node tests); the DOM code
 * finds every [data-sfcalc] form and recalculates on input.
 */
(function (root) {
	'use strict';

	/* ------------------------------------------------------------------ *
	 * Math
	 * ------------------------------------------------------------------ */

	/**
	 * Fixed monthly payment for an amortizing loan.
	 * Returns null when there is nothing to calculate.
	 */
	function monthlyPayment(principal, annualRate, months) {
		if (!(principal > 0) || !(months > 0)) {
			return null;
		}

		var rate = annualRate / 100 / 12;

		if (!rate) {
			return principal / months;
		}

		var factor = Math.pow(1 + rate, months);
		return principal * (rate * factor) / (factor - 1);
	}

	function loan(amount, annualRate, months) {
		var payment = monthlyPayment(amount, annualRate, months);

		if (payment === null) {
			return null;
		}

		var totalPaid = payment * months;
		return { payment: payment, totalPaid: totalPaid, totalInterest: totalPaid - amount };
	}

	function mortgage(homePrice, downPayment, annualRate, years) {
		var loanAmount = Math.max(homePrice - downPayment, 0);
		var result = homePrice > 0 ? loan(loanAmount, annualRate, years * 12) : null;

		if (!result) {
			return null;
		}

		result.loanAmount = loanAmount;
		return result;
	}

	/**
	 * Balance of a deposit after `month` months.
	 * compounding: 'simple' | 'monthly' | 'daily'.
	 */
	function savingsBalance(deposit, annualRate, month, compounding) {
		var r = annualRate / 100;
		var years = month / 12;

		if (!month || !r) {
			return deposit;
		}

		if (compounding === 'simple') {
			return deposit * (1 + r * years);
		}

		if (compounding === 'daily') {
			return deposit * Math.pow(1 + r / 365, 365 * years);
		}

		return deposit * Math.pow(1 + r / 12, month);
	}

	function savings(deposit, annualRate, months, compounding) {
		if (!(deposit > 0) || !(months > 0)) {
			return null;
		}

		var maturityValue = savingsBalance(deposit, annualRate, months, compounding);
		return { maturityValue: maturityValue, interestEarned: maturityValue - deposit };
	}

	var math = {
		monthlyPayment: monthlyPayment,
		loan: loan,
		mortgage: mortgage,
		savingsBalance: savingsBalance,
		savings: savings,
	};

	if (typeof module !== 'undefined' && module.exports) {
		module.exports = math;
	}

	if (typeof document === 'undefined') {
		return;
	}

	root.SFCalc = math;

	/* ------------------------------------------------------------------ *
	 * Strings (overridden by wp_localize_script in WordPress)
	 * ------------------------------------------------------------------ */

	var t = Object.assign({
		monthlyPayment: 'Estimated monthly payment',
		monthlyPaymentPI: 'Estimated monthly payment (P&I)',
		loanAmount: 'Loan amount',
		totalInterest: 'Total interest',
		totalPaid: 'Total amount paid',
		maturityValue: 'Estimated value at maturity',
		interestEarned: 'Interest earned',
		initialDeposit: 'Initial deposit',
		start: 'Start',
		yearsShort: '%d yr',
		monthsShort: '%d mo',
		chartSummary: 'Balance grows from %1$s to %2$s over %3$s months at %4$s%% (%5$s).',
		chartLabel: 'Savings growth chart from %1$s to %2$s over %3$s months.',
		simpleInterest: 'simple interest',
		monthlyCompound: 'compounded monthly',
		dailyCompound: 'compounded daily',
	}, root.sfcalcI18n || {});

	/** Minimal sprintf: supports %s, %d, %1$s style and %%. */
	function format(template) {
		var args = Array.prototype.slice.call(arguments, 1);
		var index = 0;

		return template.replace(/%(?:(\d+)\$)?([sd%])/g, function (match, position, kind) {
			if (kind === '%') {
				return '%';
			}

			var value = position ? args[Number(position) - 1] : args[index++];
			return String(value);
		});
	}

	var SVG_NS = 'http://www.w3.org/2000/svg';

	function svgEl(doc, name, attrs, text) {
		var node = doc.createElementNS(SVG_NS, name);

		Object.keys(attrs).forEach(function (key) {
			node.setAttribute(key, String(attrs[key]));
		});

		if (text !== undefined) {
			node.textContent = text;
		}

		return node;
	}

	/* ------------------------------------------------------------------ *
	 * One calculator instance
	 * ------------------------------------------------------------------ */

	function Calculator(section) {
		var form = section.querySelector('[data-sfcalc]');

		if (!form || section.sfcalcReady) {
			return;
		}

		section.sfcalcReady = true;

		// The block editor renders inside an iframe: use that frame's document.
		var doc = section.ownerDocument || document;
		var win = doc.defaultView || root;

		var type = section.getAttribute('data-sfcalc-type') || 'loan';
		var compounding = section.getAttribute('data-sfcalc-compounding') || 'monthly';
		var currency = section.getAttribute('data-sfcalc-currency') || 'USD';
		var q = function (name) { return section.querySelector('[data-sfcalc-' + name + ']'); };

		var placeholder = q('placeholder');
		var primary = q('primary');
		var primaryLabel = q('primary-label');
		var primaryValue = q('primary-value');
		var breakdown = q('breakdown');
		var chart = q('chart');
		var chartSvg = q('chart-svg');
		var chartSummary = q('chart-summary');

		var money;
		var compactMoney;

		try {
			money = new Intl.NumberFormat(undefined, { style: 'currency', currency: currency });
			compactMoney = new Intl.NumberFormat(undefined, {
				style: 'currency',
				currency: currency,
				notation: 'compact',
				maximumFractionDigits: 1,
			});
		} catch (error) {
			money = new Intl.NumberFormat(undefined, { style: 'currency', currency: 'USD' });
			compactMoney = money;
		}

		function formatCurrency(value) {
			return money.format(value);
		}

		function num(name) {
			var field = form.elements[name];
			var value = field ? parseFloat(field.value) : NaN;
			return isFinite(value) ? value : 0;
		}

		function setBreakdown(rows) {
			breakdown.textContent = '';

			rows.forEach(function (row) {
				var item = doc.createElement('div');
				var term = doc.createElement('dt');
				var value = doc.createElement('dd');

				term.textContent = row[0];
				value.textContent = formatCurrency(row[1]);
				item.appendChild(term);
				item.appendChild(value);
				breakdown.appendChild(item);
			});

			breakdown.hidden = rows.length === 0;
		}

		function showResults(label, value, rows) {
			placeholder.hidden = true;
			primary.hidden = false;
			primaryLabel.textContent = label;
			primaryValue.textContent = formatCurrency(value);
			setBreakdown(rows);
		}

		function showPlaceholder() {
			placeholder.hidden = false;
			primary.hidden = true;
			primaryLabel.textContent = '';
			primaryValue.textContent = '';
			setBreakdown([]);
			hideChart();
		}

		function hideChart() {
			if (!chart) {
				return;
			}

			chart.hidden = true;
			chartSvg.textContent = '';
			chartSvg.removeAttribute('aria-label');
			chartSummary.textContent = '';
		}

		function axisMoney(value, range) {
			return range < 1000 ? formatCurrency(Math.round(value)).replace(/[.,]00$/, '') : compactMoney.format(value);
		}

		function renderChart(deposit, rate, months, maturityValue) {
			if (!chart || !chartSvg) {
				return;
			}

			chart.hidden = false;

			var width = Math.max(Math.round(chart.getBoundingClientRect().width), 280);
			var height = Math.min(320, Math.max(210, Math.round(width * 0.36)));
			var minValue = deposit;
			var maxValue = Math.max(maturityValue, deposit * 1.02);
			var range = Math.max(maxValue - minValue, 1);
			var yValues = [minValue, minValue + range / 2, maxValue];
			var tickCount = Math.min(5, months);
			var ticks = [];
			var i;

			for (i = 0; i <= tickCount; i += 1) {
				var month = Math.round((months / tickCount) * i);
				var label = month === 0
					? t.start
					: (months % 12 === 0 && month % 12 === 0 ? format(t.yearsShort, month / 12) : format(t.monthsShort, month));
				ticks.push({ month: month, label: label });
			}

			var longestY = Math.max.apply(null, yValues.map(function (v) { return axisMoney(v, range).length; }));
			var pad = { top: 20, right: 24, bottom: 28, left: Math.max(48, longestY * 7.5 + 12) };
			var plotW = width - pad.left - pad.right;
			var plotH = height - pad.top - pad.bottom;

			function x(m) { return pad.left + (m / months) * plotW; }
			function y(v) { return pad.top + plotH - ((v - minValue) / range) * plotH; }

			var line = '';
			for (i = 0; i <= months; i += 1) {
				line += (i ? ' L ' : 'M ') + x(i).toFixed(2) + ' ' + y(savingsBalance(deposit, rate, i, compounding)).toFixed(2);
			}
			var area = line + ' L ' + x(months).toFixed(2) + ' ' + y(minValue).toFixed(2) + ' L ' + x(0).toFixed(2) + ' ' + y(minValue).toFixed(2) + ' Z';

			chartSvg.textContent = '';
			chartSvg.setAttribute('width', width);
			chartSvg.setAttribute('height', height);
			chartSvg.setAttribute('viewBox', '0 0 ' + width + ' ' + height);

			yValues.forEach(function (value) {
				var yy = y(value).toFixed(2);
				chartSvg.appendChild(svgEl(doc, 'line', { class: 'sfcalc__chart-grid', x1: pad.left, y1: yy, x2: width - pad.right, y2: yy }));
				chartSvg.appendChild(svgEl(doc, 'text', { class: 'sfcalc__chart-axis', x: pad.left - 8, y: yy, 'text-anchor': 'end', 'dominant-baseline': 'middle' }, axisMoney(value, range)));
			});

			var depositY = y(deposit).toFixed(2);
			chartSvg.appendChild(svgEl(doc, 'line', { class: 'sfcalc__chart-deposit', x1: pad.left, y1: depositY, x2: width - pad.right, y2: depositY }));
			chartSvg.appendChild(svgEl(doc, 'path', { class: 'sfcalc__chart-area', d: area }));
			chartSvg.appendChild(svgEl(doc, 'path', { class: 'sfcalc__chart-line', d: line }));
			chartSvg.appendChild(svgEl(doc, 'circle', { class: 'sfcalc__chart-point', cx: x(0), cy: y(deposit), r: 4 }));
			chartSvg.appendChild(svgEl(doc, 'circle', { class: 'sfcalc__chart-point', cx: x(months), cy: y(maturityValue), r: 4 }));

			ticks.forEach(function (tick, index) {
				var first = index === 0;
				var last = index === ticks.length - 1;
				chartSvg.appendChild(svgEl(doc, 'text', {
					class: 'sfcalc__chart-axis',
					x: (first ? pad.left : (last ? width - pad.right : x(tick.month))).toFixed(2),
					y: height - 8,
					'text-anchor': first ? 'start' : (last ? 'end' : 'middle'),
				}, tick.label));
			});

			var method = compounding === 'simple' ? t.simpleInterest : (compounding === 'daily' ? t.dailyCompound : t.monthlyCompound);

			chartSummary.textContent = format(t.chartSummary, formatCurrency(deposit), formatCurrency(maturityValue), months, rate, method);
			chartSvg.setAttribute('aria-label', format(t.chartLabel, formatCurrency(deposit), formatCurrency(maturityValue), months));
		}

		function calculate() {
			var result;

			if (type === 'mortgage') {
				result = mortgage(num('home_price'), num('down_payment'), num('rate'), num('years'));
				if (!result) {
					return showPlaceholder();
				}
				return showResults(t.monthlyPaymentPI, result.payment, [
					[t.loanAmount, result.loanAmount],
					[t.totalInterest, result.totalInterest],
					[t.totalPaid, result.totalPaid],
				]);
			}

			if (type === 'savings') {
				var deposit = num('deposit');
				var rate = num('rate');
				var months = Math.round(num('months'));

				result = savings(deposit, rate, months, compounding);
				if (!result) {
					return showPlaceholder();
				}
				showResults(t.maturityValue, result.maturityValue, [
					[t.interestEarned, result.interestEarned],
					[t.initialDeposit, deposit],
				]);
				return renderChart(deposit, rate, months, result.maturityValue);
			}

			result = loan(num('amount'), num('rate'), Math.round(num('months')));
			if (!result) {
				return showPlaceholder();
			}
			return showResults(t.monthlyPayment, result.payment, [
				[t.totalInterest, result.totalInterest],
				[t.totalPaid, result.totalPaid],
			]);
		}

		form.addEventListener('input', calculate);
		form.addEventListener('submit', function (event) {
			event.preventDefault();
			calculate();
		});

		if (chart && typeof win.ResizeObserver === 'function') {
			var timer = null;
			var lastWidth = 0;

			new win.ResizeObserver(function (entries) {
				var width = Math.round(entries[0].contentRect.width);
				if (width === lastWidth) {
					return;
				}
				lastWidth = width;
				clearTimeout(timer);
				timer = setTimeout(calculate, 120);
			}).observe(form);
		}

		calculate();
	}

	function init(scope) {
		(scope || document).querySelectorAll('[data-sfcalc-type]').forEach(Calculator);
	}

	root.SFCalc.init = init;

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () { init(); });
	} else {
		init();
	}
}(typeof window !== 'undefined' ? window : globalThis));
