/**
 * Bootstraps section modules from `[data-section]` attributes.
 *
 * @package My_Portfolio
 */
(function (window) {
	'use strict';

	const PT = (window.PortfolioTheme = window.PortfolioTheme || {});

	PT.App = class App {
		/**
		 * @param {JQueryStatic} $ jQuery
		 */
		constructor($) {
			this.$ = $;
			/** @type {unknown[]} */
			this.instances = [];

			if (window.gsap && window.ScrollTrigger) {
				window.gsap.registerPlugin(window.ScrollTrigger);
			}

			this.initSections();
		}

		initSections() {
			const registry = {
				about: PT.AboutSection,
				projects: PT.ProjectsSection,
				contact: PT.ContactSection,
			};

			this.$('[data-section]').each((index, el) => {
				const key = el.getAttribute('data-section');
				const Ctor = key ? registry[key] : null;

				if (!Ctor) {
					return;
				}

				const instance = new Ctor(el, this.$);
				instance.init();
				this.instances.push(instance);
			});
		}
	};
})(window);
