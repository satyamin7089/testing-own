<?php
/**
 * Theme supports, menus, image sizes and widget areas.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function b4u_setup() {
	load_theme_textdomain( 'build4u', BUILD4U_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 64,
		'width'       => 260,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/base.css', 'assets/css/components.css' ) );

	register_nav_menus( array(
		'primary'         => __( 'Primary navigation', 'build4u' ),
		'footer-services' => __( 'Footer — services', 'build4u' ),
		'footer-company'  => __( 'Footer — company', 'build4u' ),
		'footer-legal'    => __( 'Footer — legal', 'build4u' ),
	) );

	add_image_size( 'b4u-card', 720, 480, true );
	add_image_size( 'b4u-wide', 1600, 900, true );
	add_image_size( 'b4u-square', 800, 800, true );
}
add_action( 'after_setup_theme', 'b4u_setup' );

/**
 * Content width for embeds and oEmbeds.
 */
function b4u_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'b4u_content_width', 0 );

/**
 * Widget areas (blog sidebar + footer slot).
 */
function b4u_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog sidebar', 'build4u' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Shown beside blog posts and the blog index.', 'build4u' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget__title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'b4u_widgets_init' );

/**
 * Excerpt tuning.
 */
add_filter( 'excerpt_length', static fn() => 28, 999 );
add_filter( 'excerpt_more', static fn() => '&hellip;' );

/**
 * Add a pingback header only when needed.
 */
function b4u_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'b4u_pingback_header' );

/**
 * Keep the theme honest: no oEmbed provider scripts are injected unless a post
 * actually embeds one. WordPress core handles that; we simply never enqueue
 * third-party CSS, fonts or icon packs.
 */

/**
 * Register block pattern categories for the section library in /patterns.
 */
function b4u_register_pattern_categories() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}
	register_block_pattern_category( 'build4u', array( 'label' => __( 'Build4U sections', 'build4u' ) ) );
	register_block_pattern_category( 'build4u-pages', array( 'label' => __( 'Build4U page starters', 'build4u' ) ) );
}
add_action( 'init', 'b4u_register_pattern_categories' );
