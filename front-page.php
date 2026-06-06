<?php
/**
 * One-page front template.
 *
 * @package Christian_Portfolio
 */

get_header();
?>

<main id="main" class="site-main" role="main">
	<?php
	get_template_part( 'template-parts/sections/section', 'hero' );
	get_template_part( 'template-parts/sections/section', 'tech-stack-marquee' );
	get_template_part( 'template-parts/sections/section', 'about' );
	get_template_part( 'template-parts/sections/section', 'skills' );
	get_template_part( 'template-parts/sections/section', 'projects' );
	get_template_part( 'template-parts/sections/section', 'experience' );
	get_template_part( 'template-parts/sections/section', 'education' );
	get_template_part( 'template-parts/sections/section', 'contact' );
	?>
</main>

<?php
get_footer();
