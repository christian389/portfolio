/**
 * Base class for one-page sections (OOP hook for GSAP / teardown).
 *
 * @package My_Portfolio
 */
(function (window) {
	'use strict';

	window.PortfolioTheme = window.PortfolioTheme || {};

	window.PortfolioTheme.SectionBase = class SectionBase {
		/**
		 * @param {HTMLElement} root
		 * @param {JQueryStatic} $ jQuery
		 */
		constructor(root, $) {
			this.root = root;
			this.$ = $;
			this.$root = $(root);
		}

		/**
		 * @returns {boolean}
		 */
		prefersReducedMotion() {
			return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		}

		init() {}

		destroy() {}
	};
})(window);
