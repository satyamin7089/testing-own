<?php
/**
 * Template Name: Build4U: Services
 * Template Post Type: page
 *
 * Build4U page template for /services/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'services' );
get_header();
build4u_render_content( 'services' );
get_footer();
