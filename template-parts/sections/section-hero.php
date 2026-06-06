<?php
/**
 * Hero section.
 *
 * @package Christian_Portfolio
 */
?>
<header class="hero" id="top">
	<div class="hero-ghost" aria-hidden="true" data-parallax="0.18">DEVELOPER</div>

	<div class="hero-photo" data-parallax="-0.12">
		<img
			src="<?php echo esc_url( MY_PORTFOLIO_URI . '/assets/images/portrait-cutout.png' ); ?>"
			alt="<?php esc_attr_e( 'Christian Mark Caga-anan', 'my-portfolio' ); ?>"
		/>
	</div>

	<div class="wrap grid12 hero-grid">
		<div class="hero-eyebrow">
			<div class="kicker kicker--plain mono">Front-end &middot; WordPress Developer</div>
			<div class="loc mono">Riviera Hts, Sta. Rosa, Laguna &mdash; Philippines</div>
		</div>

		<div class="hero-title">
			<h1>
				<span class="l1">Christian</span><br>
				<span class="l2">Mark <span class="amp">A.</span></span><br>
				<span class="l1">Caga-anan</span>
			</h1>
		</div>

		<p class="hero-sub reveal">
			I turn designs into <strong>fast, responsive, pixel-accurate</strong>
			WordPress sites &mdash; from custom themes to WooCommerce builds.
		</p>
	</div>

	<a href="#about" class="scroll-cue mono" aria-label="<?php esc_attr_e( 'Scroll to About', 'my-portfolio' ); ?>">
		<span class="bar" aria-hidden="true"></span>Scroll
	</a>
</header>
