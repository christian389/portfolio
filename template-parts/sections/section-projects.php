<?php
/**
 * Projects / Work section.
 *
 * Renders live-site rows from the `portfolio_project` CPT.
 * Order is controlled by the "Order" field (page-attributes) on each post.
 * The Featured Image is used as the hover-preview thumbnail.
 *
 * @package Christian_Portfolio
 */

$portfolio_projects = new WP_Query(
	array(
		'post_type'      => 'portfolio_project',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

$project_count = $portfolio_projects->found_posts;
?>
<section class="section" id="work">
	<div class="wrap grid12">

		<div class="work-head">
			<div>
				<div class="kicker mono">(03) &mdash; Selected Work</div>
				<h2 class="reveal">Live sites</h2>
			</div>
			<?php if ( $project_count ) : ?>
			<div class="sec-no">
				<?php
				echo esc_html(
					/* translators: %d: number of projects */
					sprintf( _n( '%d project', '%d projects', $project_count, 'my-portfolio' ), $project_count )
				);
				?>
			</div>
			<?php endif; ?>
		</div>

		<div class="work-list" id="workList">
			<?php
			if ( $portfolio_projects->have_posts() ) :
				$idx = 0;
				while ( $portfolio_projects->have_posts() ) :
					$portfolio_projects->the_post();
					$idx++;

					$proj_id  = get_the_ID();
					$n        = str_pad( $idx, 2, '0', STR_PAD_LEFT );
					$url      = get_post_meta( $proj_id, '_project_url',      true );
					$category = get_post_meta( $proj_id, '_project_category', true );
					$build    = get_post_meta( $proj_id, '_project_build',    true );
					$domain   = get_the_title();

					/*
					 * Thumbnail source:
					 *   1. Featured image uploaded in the admin (best quality, instant load).
					 *   2. WordPress mshots live-thumbnail API as automatic fallback.
					 */
					if ( has_post_thumbnail( $proj_id ) ) {
						$shot_url = get_the_post_thumbnail_url( $proj_id, 'large' );
					} else {
						$shot_url = 'https://s0.wordpress.com/mshots/v1/' . rawurlencode( $url ) . '?w=640';
					}
					?>
					<a class="proj reveal"
					   href="<?php echo esc_url( $url ); ?>"
					   target="_blank"
					   rel="noopener noreferrer">

						<div class="pn"><?php echo esc_html( $n ); ?></div>

						<div class="main">
							<span class="domain"><?php echo esc_html( $domain ); ?></span>
							<div class="cat">
								<span><?php echo esc_html( $category ); ?></span>
								<span class="build"><?php echo esc_html( $build ); ?></span>
							</div>
						</div>

						<div class="go">
							<?php esc_html_e( 'Visit', 'my-portfolio' ); ?>
							<span class="arr">&#8599;</span>
						</div>

						<div class="proj-thumb"
						     aria-hidden="true"
						     style="background-image:url('<?php echo esc_url( $shot_url ); ?>')">
						</div>

					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p style="grid-column:1/13;padding:40px 0;opacity:.5">
					<?php esc_html_e( 'No projects yet — add some from the Live Sites menu in the dashboard.', 'my-portfolio' ); ?>
				</p>
				<?php
			endif;
			?>
		</div>

	</div>
</section>
