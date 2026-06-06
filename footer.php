<?php
/**
 * Theme footer.
 *
 * @package Christian_Portfolio
 */
?>
<footer class="foot" role="contentinfo">
	<div class="big" aria-hidden="true">CAGA-ANAN</div>
	<div class="wrap">
		<div class="foot-meta">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Christian Mark A. Caga-anan</span>
			<span>Front-end &middot; WordPress Developer</span>
			<a href="#top"><?php esc_html_e( 'Back to top', 'my-portfolio' ); ?> ↑</a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
