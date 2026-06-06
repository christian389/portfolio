/**
 * Theme entry — runs after DOM ready with jQuery.
 *
 * @package My_Portfolio
 */
(function ($) {
	'use strict';

	$(function () {
		if (window.PortfolioTheme && window.PortfolioTheme.App) {
			new window.PortfolioTheme.App($);
		}
	});
})(jQuery);
