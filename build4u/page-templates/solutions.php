<?php
/**
 * Template Name: Build4U: Solutions
 * Template Post Type: page
 *
 * Build4U page template for /solutions/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'solutions' );
get_header();
build4u_render_content( 'solutions' );
get_footer();
