<?php
/**
 * Template Name: Build4U: Pricing
 * Template Post Type: page
 *
 * Build4U page template for /pricing/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'pricing' );
get_header();
build4u_render_content( 'pricing' );
get_footer();
