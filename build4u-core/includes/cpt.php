<?php
/**
 * Content model: services, plans, case studies, testimonials and FAQs.
 *
 * These are optional for rendering — the theme ships with its own copy — but
 * they let a non-developer edit structured content without touching templates.
 *
 * @package Build4U_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register post types and taxonomies.
 */
function build4u_core_register_cpts() {
	$types = array(
		'service' => array(
			'singular' => __( 'Service', 'build4u' ),
			'plural'   => __( 'Services', 'build4u' ),
			'slug'     => 'services',
			'icon'     => 'dashicons-screenoptions',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
		),
		'case_study' => array(
			'singular' => __( 'Case study', 'build4u' ),
			'plural'   => __( 'Case studies', 'build4u' ),
			'slug'     => 'work',
			'icon'     => 'dashicons-portfolio',
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		),
		'testimonial' => array(
			'singular' => __( 'Testimonial', 'build4u' ),
			'plural'   => __( 'Testimonials', 'build4u' ),
			'slug'     => 'testimonials',
			'icon'     => 'dashicons-format-quote',
			'supports' => array( 'title', 'editor', 'custom-fields' ),
		),
		'faq' => array(
			'singular' => __( 'FAQ', 'build4u' ),
			'plural'   => __( 'FAQs', 'build4u' ),
			'slug'     => 'faqs',
			'icon'     => 'dashicons-editor-help',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
		'plan' => array(
			'singular' => __( 'Plan', 'build4u' ),
			'plural'   => __( 'Plans', 'build4u' ),
			'slug'     => 'plans',
			'icon'     => 'dashicons-tag',
			'supports' => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
		),
	);

	foreach ( $types as $key => $type ) {
		register_post_type( $key, array(
			'labels' => array(
				'name'          => $type['plural'],
				'singular_name' => $type['singular'],
				'add_new_item'  => sprintf( /* translators: %s: post type singular. */ __( 'Add %s', 'build4u' ), $type['singular'] ),
				'edit_item'     => sprintf( /* translators: %s: post type singular. */ __( 'Edit %s', 'build4u' ), $type['singular'] ),
				'search_items'  => sprintf( /* translators: %s: post type plural. */ __( 'Search %s', 'build4u' ), $type['plural'] ),
			),
			'public'             => true,
			'has_archive'        => ( 'faq' !== $key ),
			'rewrite'            => array( 'slug' => $type['slug'], 'with_front' => false ),
			'menu_icon'          => $type['icon'],
			'supports'           => $type['supports'],
			'show_in_rest'       => true,
			'taxonomies'         => ( 'service' === $key ) ? array( 'service_group' ) : array(),
			'menu_position'      => 26,
		) );
	}

	register_taxonomy( 'service_group', array( 'service' ), array(
		'labels' => array(
			'name'          => __( 'Service groups', 'build4u' ),
			'singular_name' => __( 'Service group', 'build4u' ),
		),
		'public'            => true,
		'hierarchical'      => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'service-group' ),
	) );
}
add_action( 'init', 'build4u_core_register_cpts' );

/**
 * Admin columns for the lead-adjacent types.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function build4u_core_cpt_columns( $columns ) {
	$columns['b4u_slug'] = __( 'Slug', 'build4u' );
	return $columns;
}
add_filter( 'manage_service_posts_columns', 'build4u_core_cpt_columns' );
add_filter( 'manage_plan_posts_columns', 'build4u_core_cpt_columns' );

/**
 * Render the slug column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function build4u_core_cpt_column_content( $column, $post_id ) {
	if ( 'b4u_slug' === $column ) {
		echo '<code>' . esc_html( get_post_field( 'post_name', $post_id ) ) . '</code>';
	}
}
add_action( 'manage_service_posts_custom_column', 'build4u_core_cpt_column_content', 10, 2 );
add_action( 'manage_plan_posts_custom_column', 'build4u_core_cpt_column_content', 10, 2 );
