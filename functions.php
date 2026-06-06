<?php
/**
 * Theme bootstrap and asset loading.
 *
 * @package Christian_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MY_PORTFOLIO_VERSION', '1.0.0' );
define( 'MY_PORTFOLIO_DIR', get_template_directory() );
define( 'MY_PORTFOLIO_URI', get_template_directory_uri() );

/**
 * Sets up theme defaults and registers support.
 */
function my_portfolio_setup() {
	load_theme_textdomain( 'my-portfolio', MY_PORTFOLIO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary (one-page anchors)', 'my-portfolio' ),
		)
	);
}
add_action( 'after_setup_theme', 'my_portfolio_setup' );

/**
 * Enqueue styles and scripts.
 */
function my_portfolio_assets() {

	// Google Fonts — Bricolage Grotesque (display), Archivo (body), Space Mono (mono/kicker)
	wp_enqueue_style(
		'my-portfolio-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700&family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,700;12..96,800&family=Space+Mono:wght@400;700&display=swap',
		array(),
		null
	);

	// Main stylesheet (Editorial Ink design)
	$css_path = MY_PORTFOLIO_DIR . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : MY_PORTFOLIO_VERSION;
	wp_enqueue_style(
		'my-portfolio-main',
		MY_PORTFOLIO_URI . '/assets/css/main.css',
		array( 'my-portfolio-fonts' ),
		$css_ver
	);

	// Portfolio interactions — vanilla JS (parallax, scroll-reveal, project list)
	$js_path = MY_PORTFOLIO_DIR . '/assets/js/portfolio.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : MY_PORTFOLIO_VERSION;
	wp_enqueue_script(
		'my-portfolio-main',
		MY_PORTFOLIO_URI . '/assets/js/portfolio.js',
		array(),
		$js_ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'my_portfolio_assets' );

/* ---------------------------------------------------------------
 * Custom Post Type: Live Sites (portfolio projects)
 * --------------------------------------------------------------- */
function my_portfolio_register_cpt() {
	register_post_type(
		'portfolio_project',
		array(
			'labels'       => array(
				'name'               => __( 'Live Sites',              'my-portfolio' ),
				'singular_name'      => __( 'Live Site',               'my-portfolio' ),
				'add_new'            => __( 'Add New Site',             'my-portfolio' ),
				'add_new_item'       => __( 'Add New Live Site',        'my-portfolio' ),
				'edit_item'          => __( 'Edit Live Site',           'my-portfolio' ),
				'new_item'           => __( 'New Live Site',            'my-portfolio' ),
				'view_item'          => __( 'View Live Site',           'my-portfolio' ),
				'search_items'       => __( 'Search Live Sites',        'my-portfolio' ),
				'not_found'          => __( 'No live sites found.',     'my-portfolio' ),
				'not_found_in_trash' => __( 'No live sites in Trash.',  'my-portfolio' ),
				'all_items'          => __( 'All Live Sites',           'my-portfolio' ),
				'menu_name'          => __( 'Live Sites',               'my-portfolio' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 5,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
			'rewrite'       => false,
			'show_in_rest'  => false,
		)
	);
}
add_action( 'init', 'my_portfolio_register_cpt' );

/* ---------------------------------------------------------------
 * Meta box: Project URL, Category, Built With
 * --------------------------------------------------------------- */
function my_portfolio_add_project_meta_box() {
	add_meta_box(
		'portfolio_project_details',
		__( 'Project Details', 'my-portfolio' ),
		'my_portfolio_project_meta_box_html',
		'portfolio_project',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'my_portfolio_add_project_meta_box' );

function my_portfolio_project_meta_box_html( $post ) {
	wp_nonce_field( 'my_portfolio_save_project_meta', 'my_portfolio_project_nonce' );

	$url      = get_post_meta( $post->ID, '_project_url',      true );
	$category = get_post_meta( $post->ID, '_project_category', true );
	$build    = get_post_meta( $post->ID, '_project_build',    true );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row">
				<label for="project_url"><?php esc_html_e( 'Live URL', 'my-portfolio' ); ?></label>
			</th>
			<td>
				<input type="url" id="project_url" name="project_url"
					value="<?php echo esc_attr( $url ); ?>"
					class="widefat" placeholder="https://example.com/" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="project_category"><?php esc_html_e( 'Category', 'my-portfolio' ); ?></label>
			</th>
			<td>
				<input type="text" id="project_category" name="project_category"
					value="<?php echo esc_attr( $category ); ?>"
					class="widefat" placeholder="e.g. Service Platform" />
			</td>
		</tr>
		<tr>
			<th scope="row">
				<label for="project_build"><?php esc_html_e( 'Built With', 'my-portfolio' ); ?></label>
			</th>
			<td>
				<input type="text" id="project_build" name="project_build"
					value="<?php echo esc_attr( $build ); ?>"
					class="widefat" placeholder="e.g. Custom Theme" />
			</td>
		</tr>
	</table>
	<p class="description" style="margin-top:12px">
		<?php esc_html_e( 'Set the Featured Image to a full-page screenshot — it becomes the hover preview on the portfolio. Use "Order" (Page Attributes) to control the display order.', 'my-portfolio' ); ?>
	</p>
	<?php
}

function my_portfolio_save_project_meta( $post_id ) {
	// Verify nonce.
	if (
		! isset( $_POST['my_portfolio_project_nonce'] ) ||
		! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['my_portfolio_project_nonce'] ) ),
			'my_portfolio_save_project_meta'
		)
	) {
		return;
	}

	// Skip autosaves and capability check.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['project_url'] ) ) {
		update_post_meta( $post_id, '_project_url', esc_url_raw( wp_unslash( $_POST['project_url'] ) ) );
	}
	if ( isset( $_POST['project_category'] ) ) {
		update_post_meta( $post_id, '_project_category', sanitize_text_field( wp_unslash( $_POST['project_category'] ) ) );
	}
	if ( isset( $_POST['project_build'] ) ) {
		update_post_meta( $post_id, '_project_build', sanitize_text_field( wp_unslash( $_POST['project_build'] ) ) );
	}
}
add_action( 'save_post_portfolio_project', 'my_portfolio_save_project_meta' );
