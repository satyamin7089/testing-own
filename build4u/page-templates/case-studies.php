<?php
/**
 * Template Name: Build4U: Case Studies
 * Template Post Type: page
 *
 * Build4U page template for /case-studies/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'case-studies' );
get_header();
build4u_render_content( 'case-studies' );
get_footer();
