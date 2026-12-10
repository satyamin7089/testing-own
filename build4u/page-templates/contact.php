<?php
/**
 * Template Name: Build4U: Contact
 * Template Post Type: page
 *
 * Build4U page template for /contact/. SEO fields are set in the page editor.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'contact' );
get_header();
build4u_render_content( 'contact' );
get_footer();
