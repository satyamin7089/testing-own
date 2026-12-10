<?php
/**
 * Template Name: Build4U: About
 * Template Post Type: page
 *
 * Build4U page template for /about/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'about' );
get_header();
build4u_render_content( 'about' );
get_footer();
