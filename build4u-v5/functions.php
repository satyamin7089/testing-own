<?php
/**
 * Build4U theme bootstrap.
 *
 * @package Build4U
 * @since 5.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'BUILD4U_VERSION', '5.2.0' );
define( 'BUILD4U_DIR', get_template_directory() );
define( 'BUILD4U_URI', get_template_directory_uri() );

require_once BUILD4U_DIR . '/inc/setup.php';
require_once BUILD4U_DIR . '/inc/assets.php';
require_once BUILD4U_DIR . '/inc/brand.php';
require_once BUILD4U_DIR . '/inc/helpers.php';
require_once BUILD4U_DIR . '/inc/content.php';
require_once BUILD4U_DIR . '/inc/nav.php';
require_once BUILD4U_DIR . '/inc/seo.php';
require_once BUILD4U_DIR . '/inc/schema.php';
require_once BUILD4U_DIR . '/inc/template-hooks.php';
require_once BUILD4U_DIR . '/inc/installer.php';

/**
 * Body classes that describe the current surface.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function b4u_body_classes( $classes ) {
	$classes[] = 'b4u-theme';

	if ( is_front_page() ) {
		$classes[] = 'is-home';
	}

	$key = b4u_template_key();
	if ( $key ) {
		$classes[] = 'b4u-template-' . sanitize_html_class( $key );
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) || ! is_singular( 'post' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'b4u_body_classes' );

/**
 * Reading-time helper used by blog cards and single posts.
 *
 * @param int|null $post_id Post ID.
 * @return int Minutes, minimum 1.
 */
function b4u_reading_time( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id ?: get_the_ID() );
	$words   = str_word_count( wp_strip_all_tags( (string) $content ) );
	return max( 1, (int) ceil( $words / 220 ) );
}
