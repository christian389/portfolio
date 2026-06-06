<?php
/**
 * Theme header.
 *
 * @package Christian_Portfolio
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-motion="lively">
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'my-portfolio' ); ?></a>

<nav class="nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'my-portfolio' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
		<span class="dot" aria-hidden="true"></span>CMC<span style="opacity:.5" aria-hidden="true">/</span>caga-anan
	</a>
	<div class="nav-links">
		<a href="#about"><?php esc_html_e( 'About', 'my-portfolio' ); ?></a>
		<a href="#skills"><?php esc_html_e( 'Skills', 'my-portfolio' ); ?></a>
		<a href="#work"><?php esc_html_e( 'Work', 'my-portfolio' ); ?></a>
		<a href="#experience"><?php esc_html_e( 'Experience', 'my-portfolio' ); ?></a>
		<a href="#contact" class="nav-cta"><?php esc_html_e( 'Contact', 'my-portfolio' ); ?> ↗</a>
	</div>
</nav>
