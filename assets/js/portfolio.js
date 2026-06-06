/* ============================================================
   portfolio.js — vanilla interactions
   parallax · scroll-reveal · nav state
   (project rows are rendered by PHP / section-projects.php)
   ============================================================ */
(function () {
	'use strict';

	/* ---------- Scroll-reveal + active nav ---------- */
	function initScrollFx() {
		var reveals = [].slice.call( document.querySelectorAll( '.reveal' ) );
		var navMap  = [].slice.call( document.querySelectorAll( '.nav-links a[href^="#"]' ) )
			.map( function ( l ) {
				return { link: l, sec: document.getElementById( l.getAttribute( 'href' ).slice( 1 ) ) };
			} )
			.filter( function ( m ) { return m.sec; } );

		var ticking = false;

		function check() {
			var vh = window.innerHeight;

			/* reveal elements entering viewport */
			for ( var i = reveals.length - 1; i >= 0; i-- ) {
				var r = reveals[ i ].getBoundingClientRect();
				if ( r.top < vh * 0.9 && r.bottom > 0 ) {
					reveals[ i ].classList.add( 'in' );
					reveals.splice( i, 1 );
				}
			}

			/* highlight the current section in nav */
			var mid = vh * 0.4, best = null;
			navMap.forEach( function ( m ) {
				var rr = m.sec.getBoundingClientRect();
				if ( rr.top <= mid && rr.bottom >= mid ) { best = m; }
			} );
			navMap.forEach( function ( m ) {
				m.link.style.opacity = ( best && m === best ) ? '1' : '.55';
			} );

			ticking = false;
		}

		function onScroll() {
			if ( ! ticking ) { window.requestAnimationFrame( check ); ticking = true; }
		}

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll, { passive: true } );
		check();
		setTimeout( check, 300 );
		setTimeout( check, 1200 );
	}

	/* ---------- Parallax (hero elements) ---------- */
	function initParallax() {
		// Skip on touch / small screens — JS-driven transforms during native scroll
		// trigger composite layers and cause visible jank on mobile GPUs.
		if (
			window.innerWidth <= 820 ||
			( window.matchMedia && window.matchMedia( '(pointer: coarse)' ).matches )
		) { return; }

		var items = [].slice.call( document.querySelectorAll( '[data-parallax]' ) );
		if ( ! items.length ) { return; }
		var ticking = false;
		function update() {
			var y = window.pageYOffset || document.documentElement.scrollTop;
			items.forEach( function ( el ) {
				var rate = parseFloat( el.getAttribute( 'data-parallax' ) ) || 0;
				el.style.transform = 'translate3d(0,' + ( y * rate ) + 'px,0)';
			} );
			ticking = false;
		}
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) { window.requestAnimationFrame( update ); ticking = true; }
		}, { passive: true } );
		update();
	}

	function init() {
		initScrollFx();
		initParallax();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
})();
