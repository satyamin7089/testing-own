<?php
/**
 * 404 template: the Build4U 404 page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( '404' );
get_header();
build4u_render_content( '404' );
get_footer();
