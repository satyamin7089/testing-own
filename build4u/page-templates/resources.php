<?php
/**
 * Template Name: Build4U: Resources
 * Template Post Type: page
 *
 * Build4U page template for /resources/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'resources' );
get_header();
build4u_render_content( 'resources' );
get_footer();
