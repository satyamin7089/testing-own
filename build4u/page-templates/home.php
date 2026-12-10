<?php
/**
 * Template Name: Build4U: Home
 * Template Post Type: page
 *
 * Build4U page template for /. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'home' );
get_header();
build4u_render_content( 'home' );
get_footer();
