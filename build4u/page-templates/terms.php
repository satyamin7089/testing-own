<?php
/**
 * Template Name: Build4U: Terms
 * Template Post Type: page
 *
 * Build4U page template for /terms/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'terms' );
get_header();
build4u_render_content( 'terms' );
get_footer();
