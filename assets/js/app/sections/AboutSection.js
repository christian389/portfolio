/**
 * About section — subtle scroll reveal.
 *
 * @package My_Portfolio
 */
(function (window) {
	'use strict';

	const PT = (window.PortfolioTheme = window.PortfolioTheme || {});
	const Base = PT.SectionBase;

	if (!Base) {
		return;
	}

	PT.AboutSection = class AboutSection extends Base {
		init() {
			if (this.prefersReducedMotion()) {
				return;
			}

			const gsap = window.gsap;
			const ScrollTrigger = window.ScrollTrigger;

			if (!gsap || !ScrollTrigger) {
				return;
			}

			gsap.from(this.$root.find('.section__inner'), {
				opacity: 0,
				y: 28,
				duration: 0.65,
				ease: 'power2.out',
				scrollTrigger: {
					trigger: this.root,
					start: 'top 88%',
					once: true,
				},
			});
		}
	};
})(window);
