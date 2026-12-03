// Run with: node --test tests/
const test = require('node:test');
const assert = require('node:assert/strict');
const calc = require('../assets/calculator.js');

const close = (actual, expected, tolerance = 0.01) =>
	assert.ok(Math.abs(actual - expected) <= tolerance, `${actual} is not within ${tolerance} of ${expected}`);

test('loan: standard amortized payment', () => {
	const r = calc.loan(25000, 6.5, 60);
	close(r.payment, 489.15);
	close(r.totalPaid, r.payment * 60);
	close(r.totalInterest, r.totalPaid - 25000);
});

test('loan: zero interest divides evenly', () => {
	assert.equal(calc.loan(12000, 0, 12).payment, 1000);
});

test('loan: empty input returns null', () => {
	assert.equal(calc.loan(0, 5, 60), null);
	assert.equal(calc.loan(1000, 5, 0), null);
});

test('mortgage: 30-year fixed principal and interest', () => {
	const r = calc.mortgage(350000, 70000, 6.25, 30);
	assert.equal(r.loanAmount, 280000);
	close(r.payment, 1724.01);
});

test('mortgage: down payment above price never goes negative', () => {
	assert.equal(calc.mortgage(100000, 150000, 6, 30), null);
});

test('savings: simple interest (no compounding)', () => {
	const r = calc.savings(10000, 3, 12, 'simple');
	close(r.maturityValue, 10300);
	close(r.interestEarned, 300);
});

test('savings: monthly compounding', () => {
	close(calc.savings(10000, 3, 12, 'monthly').maturityValue, 10304.16);
});

test('savings: daily compounding', () => {
	close(calc.savings(10000, 3, 12, 'daily').maturityValue, 10304.53);
});

test('savings: balance at month 0 is the deposit', () => {
	assert.equal(calc.savingsBalance(5000, 4, 0, 'monthly'), 5000);
});
