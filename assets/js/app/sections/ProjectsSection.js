/**
 * Projects section — subtle scroll reveal.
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

	PT.ProjectsSection = class ProjectsSection extends Base {
		init() {
			if (this.prefersReducedMotion()) {
				return;
			}

			const gsap = window.gsap;
			const ScrollTrigger = window.ScrollTrigger;

			if (!gsap || !ScrollTrigger) {
				return;
			}

			gsap.from(this.$root.find('.project-list__item'), {
				opacity: 0,
				y: 20,
				duration: 0.55,
				ease: 'power2.out',
				stagger: 0.12,
				scrollTrigger: {
					trigger: this.root,
					start: 'top 85%',
					once: true,
				},
			});
		}
	};
})(window);
