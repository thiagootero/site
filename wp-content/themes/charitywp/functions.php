<?php
/**
 * thim functions and definitions
 *
 * @package thim
 */

define( 'THIM_DIR', trailingslashit( get_template_directory() ) );
define( 'THIM_URI', trailingslashit( get_template_directory_uri() ) );
define( 'THIM_THEME_VERSION', '3.4.8' );

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) ) {
	$content_width = 640; /* pixels */
}

if ( ! function_exists( 'thim_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function thim_setup() {

		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on thim, use a find and replace
		 * to change 'charitywp' to the name of your theme in all the template files
		 */
		load_theme_textdomain( 'charitywp', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'woocommerce' );

		add_theme_support( 'wc-product-gallery-lightbox' );

		add_theme_support( 'thim-core' );

		add_theme_support( 'charity-wp-demo-data' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
		 */
		add_theme_support( 'post-thumbnails' );
		// This theme uses wp_nav_menu() in one location.

		register_nav_menus( array(
			'primary' => esc_html__( 'Primary Menu', 'charitywp' ),
		) );

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		/*
		 * Enable support for Post Formats.
		 * See http://codex.wordpress.org/Post_Formats
		 */
		add_theme_support( 'post-formats', array(
			'aside',
			'image',
			'video',
			'quote',
			'link',
			'gallery',
			'audio'
		) );

		add_theme_support( "title-tag" );

		// Set up the WordPress core custom background feature.
		add_theme_support( 'custom-background', apply_filters( 'thim_custom_background_args', array(
			'default-color' => 'ffffff',
			'default-image' => '',
		) ) );

		// Support Gutenberg
		add_theme_support( 'wp-block-styles' );

		add_theme_support( 'editor-styles' );

		add_editor_style( 'style-editor.css' );

		add_theme_support( 'align-wide' );

		add_theme_support( 'responsive-embeds' );

		add_theme_support( 'editor-color-palette', array(
			array(
				'name'  => esc_html__( 'Primary Color', 'charitywp' ),
				'slug'  => 'primary',
				'color' => get_theme_mod( 'thim_body_primary_color', '#f8b864' ),
			),
			array(
				'name'  => esc_html__( 'Title Color', 'charitywp' ),
				'slug'  => 'title',
				'color' => get_theme_mod( 'thim_font_title_color', '#333333' ),
			),
			array(
				'name'  => esc_html__( 'Sub Title Color', 'charitywp' ),
				'slug'  => 'sub-title',
				'color' => '#666666',
			),
			array(
				'name'  => esc_html__( 'Border Color', 'charitywp' ),
				'slug'  => 'border-input',
				'color' => '#dddddd',
			),
		) );

		// Add custom editor font sizes.
		add_theme_support(
			'editor-font-sizes',
			array(
				array(
					'name'      => __( 'Small', 'charitywp' ),
					'shortName' => __( 'S', 'charitywp' ),
					'size'      => 13,
					'slug'      => 'small',
				),
				array(
					'name'      => __( 'Normal', 'charitywp' ),
					'shortName' => __( 'M', 'charitywp' ),
					'size'      => 15,
					'slug'      => 'normal',
				),
				array(
					'name'      => __( 'Large', 'charitywp' ),
					'shortName' => __( 'L', 'charitywp' ),
					'size'      => 28,
					'slug'      => 'large',
				),
				array(
					'name'      => __( 'Huge', 'charitywp' ),
					'shortName' => __( 'XL', 'charitywp' ),
					'size'      => 36,
					'slug'      => 'huge',
				),
			)
		);
	}

endif; // thim_setup
add_action( 'after_setup_theme', 'thim_setup' );

/**
 * Register widget area.
 *
 * @link http://codex.wordpress.org/Function_Reference/register_sidebar
 */

function thim_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'charitywp' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Display in sidebar left or right', 'charitywp' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title"><span>',
		'after_title'   => '</span></h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Toolbar', 'charitywp' ),
		'id'            => 'toolbar',
		'description'   => esc_html__( 'Display in Toolbar', 'charitywp' ),
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Header Sidebar', 'charitywp' ),
		'id'            => 'top_sidebar',
		'description'   => esc_html__( 'Display on header', 'charitywp' ),
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Menu Sidebar', 'charitywp' ),
		'id'            => 'menu_sidebar',
		'description'   => esc_html__( 'Display on Menu', 'charitywp' ),
		'before_widget' => '<div class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3>',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer', 'charitywp' ),
		'id'            => 'footer',
		'description'   => esc_html__( 'Display in footer of site.', 'charitywp' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Bottom', 'charitywp' ),
		'id'            => 'footer-bottom',
		'description'   => esc_html__( 'Fixed in bottom of footer', 'charitywp' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	/**
	 * Not remove
	 * Function create sidebar on wp-admin.
	 */
	$sidebars = apply_filters( 'thim_core_list_sidebar', array() );
	if ( count( $sidebars ) > 0 ) {
		foreach ( $sidebars as $sidebar ) {
			$new_sidebar = array(
				'name'          => $sidebar['name'],
				'id'            => $sidebar['id'],
				'description'   => '',
				'before_widget' => '<aside id="%1$s" class="widget %2$s">',
				'after_widget'  => '</aside>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			);

			register_sidebar( $new_sidebar );
		}
	}

}

add_action( 'widgets_init', 'thim_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function thim_scripts() {

	wp_enqueue_style( 'thim-style', get_stylesheet_uri(),array(),THIM_THEME_VERSION );
	wp_enqueue_style( 'font-awesome-5-all', THIM_URI . 'assets/css/all.min.css', array(), THIM_THEME_VERSION );
		wp_enqueue_style( 'font-awesome-4-shim', THIM_URI . 'assets/css/v4-shims.min.css', array(), THIM_THEME_VERSION );
	wp_enqueue_style( 'line-awesome', THIM_URI . 'assets/css/line-awesome.min.css', array(), THIM_THEME_VERSION );

	if ( is_rtl()) {
		wp_enqueue_style( 'thim-css-style-rtl', THIM_URI . 'rtl.css', array() );
		wp_enqueue_script( 'thim-rtl', THIM_URI . 'assets/js/thim-rtl.js', array(
			'jquery',
			'siteorigin-panels-front-styles',
			'donate-frontend-script',
			'thim-main'
		), THIM_THEME_VERSION, true );
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	if ( thim_plugin_active( 'siteorigin-panels' ) ) {
		wp_enqueue_script( 'thim-main', THIM_URI . 'assets/js/main.min.js', array(
			'jquery',
			'siteorigin-panels-front-styles'
		), THIM_THEME_VERSION, true );
	} elseif ( thim_plugin_active( 'elementor' ) ) {
		wp_enqueue_script( 'thim-main', THIM_URI . 'assets/js/main.min.js', array(
			'jquery'
		), THIM_THEME_VERSION, true );
	}else{
		wp_enqueue_script( 'thim-isotope', THIM_URI . 'assets/js/libs/autoload/isotope.min.js', array(
			'jquery'
		), THIM_THEME_VERSION, true );
		wp_enqueue_script( 'thim-default', THIM_URI . 'assets/js/default.js', array(
			'jquery'
		), THIM_THEME_VERSION, true );
	}

	if ( class_exists( 'ThimPress_Donate' ) ) {
		wp_dequeue_style( 'donate-magnific' );
	}

	if ( class_exists( 'TP_Event' ) ) {
		wp_dequeue_style( 'thim-event-countdown-css' );
		wp_dequeue_style( 'thim-event-owl-carousel-css' );
		wp_dequeue_script( 'thim-event-owl-carousel-js' );
		wp_dequeue_style( 'tp-event-site-css-events.css' );
		wp_dequeue_script( 'thim-event-countdown-plugin-js' );
	}

	if ( class_exists( 'WPEMS' ) ) {
		wp_dequeue_style( 'wpems-countdown-css' );
		wp_dequeue_style( 'wpems-owl-carousel-css' );
		wp_dequeue_script( 'wpems-owl-carousel-js' );
		wp_dequeue_style( 'wpems-fronted-css' );
		wp_dequeue_script( 'thim-event-countdown-plugin-js' );
	}

	if ( class_exists( 'TP_Event' ) ) {
		wp_localize_script( 'thim-main', 'TP_Event', tp_event_l18n() );
	}
	if ( get_post_type() != 'tp_event' && ! is_single() ) {
		wp_dequeue_script( 'wpems-magnific-popup-js' );
		wp_dequeue_style( 'wpems-magnific-popup-css' );
	}
	$thim_font_title = get_theme_mod( 'font_title', [] );
    $thim_font_title_font_family = isset( $thim_font_title['font-family'] ) ? $thim_font_title['font-family'] : 'Roboto Slab';
	$thim_font_title_color = isset( $thim_font_title['color'] ) ? $thim_font_title['color'] : '#000';
	$var_css = '
			:root {
				--thim-body-primary-color: ' . get_theme_mod( 'body_primary_color', '#f8b864' ) . ';
				--thim-body-secondary-color: ' . get_theme_mod( 'body_secondary_color', '#6442ff' ) . ';
				--thim-body-third-color: ' . get_theme_mod( 'body_third_color', '#0f7dcc' ) . ';
				--thim-footer-color: ' . get_theme_mod( 'footer_text_color', '#676767' ) . ';
				--header-menu-text-color: ' . get_theme_mod( 'header_menu_text_color', '#fff' ) . ';
				--header-sticky-text-color: ' . get_theme_mod( 'header_sticky_text_color', '#fff' ) . ';
				--thim-font-title-font-family: '. $thim_font_title_font_family .';
				--thim-font-title-color: '. $thim_font_title_color .';
				--menu-sidebar-width: ' . get_theme_mod( 'menu_sidebar_width', '165px' ) . ';
				--to-top-icon-color: ' . get_theme_mod( 'to_top_icon_color', '#fff' ) . ';
				--to-top-text-color: ' . get_theme_mod( 'to_top_text_color', '#fff' ) . ';
  			}
		';

		wp_add_inline_style(
			'thim-style', preg_replace(
				array( '/\s*(\w)\s*{\s*/', '/\s*(\S*:)(\s*)([^;]*)(\s|\n)*;(\n|\s)*/', '/\n/', '/\s*}\s*/' ),
				array( '$1{ ', '$1$3;', "", '} ' ),
				$var_css
			)
		);

 }

add_action( 'wp_enqueue_scripts', 'thim_scripts' );

function thim_custom_admin_scripts() {
	wp_enqueue_script( 'thim-admin-custom-script', THIM_URI . 'assets/js/admin-custom-script.js', array( 'jquery' ), THIM_THEME_VERSION, true );
	wp_enqueue_style( 'thim-custom-admin', THIM_URI . 'assets/css/custom-admin.css', array() );
}

add_action( 'admin_enqueue_scripts', 'thim_custom_admin_scripts' );

// Require installer
require THIM_DIR . 'inc/admin/installer/installer.php';


// Require library
require THIM_DIR . 'inc/libs/theme-wrapper.php';
require THIM_DIR . 'inc/libs/Tax-meta-class/Tax-meta-class.php';
require THIM_DIR . 'inc/libs/custom-export.php';

// Require plugins
if ( is_admin() && current_user_can( 'manage_options' ) ) {
	require THIM_DIR . 'inc/data/plugins-require.php';
}

// require
require THIM_DIR . 'inc/custom-functions.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Customizer additions.
 */
require THIM_DIR . 'inc/header/logo.php';

require THIM_DIR . 'portfolio/functions.php';

require THIM_DIR . 'inc/libs/down_image_size.php';

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/woocommerce/woocommerce.php';
}

if ( class_exists( 'TP_Event' ) ) {
	require get_template_directory() . '/tp-event/functions.php';
}

if ( class_exists( 'FundPress' ) ) {
	require get_template_directory() . '/fundpress/custom-function.php';

}

function thim_add_excerpts_to_pages() {
	add_post_type_support( 'page', 'excerpt' );
}

add_action( 'init', 'thim_add_excerpts_to_pages' );

add_filter( 'siteorigin_panels_row_style_fields', 'thim_row_style_fields' );
function thim_row_style_fields( $fields ) {

	$fields['overlay'] = array(
		'name'        => esc_html__( 'Overlay', 'charitywp' ),
		'type'        => 'select',
		'group'       => 'design',
		'description' => esc_html__( 'If enabled, the background image will have a Overlay effect.', 'charitywp' ),
		'priority'    => 11,
		'options'     => array(
			''                   => esc_html__( 'No', 'charitywp' ),
			'thim-overlay-color' => esc_html__( 'Simple Color', 'charitywp' )
		)
	);


	return $fields;
}

function thim_row_style_attributes( $attributes, $args ) {

	if ( ! empty( $args['parallax'] ) ) {
		array_push( $attributes['class'], 'thim-parallax' );
	}

	if ( ! empty( $args['row_stretch'] ) && $args['row_stretch'] == 'full-stretched' ) {
		array_push( $attributes['class'], 'thim-fix-stretched' );
	}

	if ( ! empty( $args['overlay'] ) ) {
		array_push( $attributes['class'], $args['overlay'] );
	}

	return $attributes;
}

add_filter( 'siteorigin_panels_row_style_attributes', 'thim_row_style_attributes', 10, 2 );

if ( thim_plugin_active( 'thim-core' ) ) {

	require THIM_DIR . 'inc/shortcodes/shortcodes.php';

	require THIM_DIR . 'inc/customizer.php';

	require THIM_DIR . 'inc/tax-meta.php';

	require THIM_DIR . 'inc/thimcore-functions.php';
}
add_filter( 'thim_register_multiple_variants', 'thim_register_multiple_variants' );

if ( ! function_exists( 'thim_register_multiple_variants' ) ) {
	function thim_register_multiple_variants() {
		// multiple variants want to add
		if ( ! empty( get_theme_mod( 'thim_multiple_variants_fonts', true ) ) ) {
			return get_theme_mod( 'thim_multiple_variants_fonts' );
		} else {
			return;
		}
	}
}
