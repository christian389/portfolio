<?php
/**
 * About section.
 *
 * @package Christian_Portfolio
 */
?>
<section class="section" id="about">
	<div class="wrap grid12">

		<div class="about-photo reveal">
			<div class="frame">
				<img
					src="<?php echo esc_url( MY_PORTFOLIO_URI . '/assets/images/portrait-about.png' ); ?>"
					alt="<?php esc_attr_e( 'Christian Mark Caga-anan portrait', 'my-portfolio' ); ?>"
				/>
				<span class="tag mono">Christian, IRL</span>
			</div>
		</div>

		<div class="about-body">
			<div class="kicker mono">(01) &mdash; About</div>
			<h2 class="reveal">Five years building the web, one <em>responsive</em> pixel at a time.</h2>
			<p class="reveal" data-d="1">
				Experienced front-end developer with a strong background in
				<strong>WordPress development, HTML, CSS, and jQuery</strong>.
				I take a design and turn it into a functional, responsive site that behaves on every device.
			</p>
			<p class="reveal" data-d="2">
				Comfortable across the major builders &mdash;
				<strong>Elementor Pro, WP Bakery, Divi, Beaver Builder</strong> &mdash;
				and hand-coding custom themes when a project calls for it.
				I troubleshoot, debug, and maintain so the site keeps running long after launch.
			</p>
			<div class="about-stats reveal" data-d="2">
				<div class="stat"><div class="n">5+</div><div class="l">Years building</div></div>
				<div class="stat"><div class="n">11</div><div class="l">Live sites shipped</div></div>
				<div class="stat"><div class="n">3</div><div class="l">Agency teams</div></div>
			</div>
		</div>

	</div>
</section>
