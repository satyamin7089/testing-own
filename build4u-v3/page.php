<?php
defined( 'ABSPATH' ) || exit;
$key = get_page_template_slug();
$key = str_replace( array( 'templates/', '.php' ), '', $key );
$valid = array_keys( b4v3_pages() );
if ( ! in_array( $key, $valid, true ) ) {
	$slug = get_page_uri( get_queried_object_id() );
	$slug = is_string( $slug ) ? trim( $slug, '/' ) : '';
	if ( 0 === strpos( $slug, 'services/' ) ) { $slug = substr( $slug, strlen( 'services/' ) ); }
	$key = $slug;
	if ( ! in_array( $key, $valid, true ) ) { $key = 'resources'; }
}
b4v3_render_page( $key );
