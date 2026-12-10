<?php

defined( 'ABSPATH' ) || exit;

function b4v4_template_labels() {
	return array(
		'templates/home.php'            => 'Build4U V4: Home',
		'templates/about.php'           => 'Build4U V4: About',
		'templates/services.php'        => 'Build4U V4: Services',
		'templates/website4u.php'       => 'Build4U V4: Website4U',
		'templates/whatsapp4u.php'      => 'Build4U V4: WhatsApp4U',
		'templates/seo4u.php'           => 'Build4U V4: SEO4U',
		'templates/smo4u.php'           => 'Build4U V4: SMO4U',
		'templates/marketing4u.php'     => 'Build4U V4: Marketing4U',
		'templates/solutions.php'       => 'Build4U V4: Solutions',
		'templates/case-studies.php'    => 'Build4U V4: Case Studies',
		'templates/pricing.php'         => 'Build4U V4: Pricing',
		'templates/resources.php'       => 'Build4U V4: Resources',
		'templates/contact.php'         => 'Build4U V4: Contact',
		'templates/privacy-policy.php'  => 'Build4U V4: Privacy Policy',
		'templates/terms.php'           => 'Build4U V4: Terms',
	);
}

function b4v4_register_page_templates( $templates ) {
	foreach ( b4v4_template_labels() as $file => $label ) {
		$templates[ $file ] = $label;
	}

	return $templates;
}
add_filter( 'theme_page_templates', 'b4v4_register_page_templates' );

function b4v4_setup() {
	load_theme_textdomain( 'build4u-v4', BUILD4U_V4_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'build4u-v4' ),
		)
	);
}
add_action( 'after_setup_theme', 'b4v4_setup' );

function b4v4_asset_version( $path ) {
	$file = BUILD4U_V4_DIR . '/' . ltrim( $path, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : BUILD4U_V4_VERSION;
}

function b4v4_current_template_key() {
	if ( is_front_page() ) {
		return 'home';
	}

	if ( is_page() ) {
		$template_keys = array(
			'templates/home.php'           => 'home',
			'templates/about.php'          => 'about',
			'templates/services.php'       => 'services',
			'templates/website4u.php'      => 'website4u',
			'templates/whatsapp4u.php'     => 'whatsapp4u',
			'templates/seo4u.php'          => 'seo4u',
			'templates/smo4u.php'          => 'smo4u',
			'templates/marketing4u.php'    => 'marketing4u',
			'templates/solutions.php'      => 'solutions',
			'templates/case-studies.php'   => 'case-studies',
			'templates/pricing.php'        => 'pricing',
			'templates/resources.php'      => 'resources',
			'templates/contact.php'        => 'contact',
			'templates/privacy-policy.php' => 'privacy-policy',
			'templates/terms.php'          => 'terms',
		);
		$template = get_page_template_slug();

		if ( isset( $template_keys[ $template ] ) ) {
			return $template_keys[ $template ];
		}

		return 'default';
	}

	if ( is_404() ) {
		return '404';
	}

	if ( is_search() ) {
		return 'search';
	}

	if ( is_singular() ) {
		return 'single';
	}

	if ( is_archive() ) {
		return 'archive';
	}

	return 'default';
}

function b4v4_enqueue_assets() {
	$font_url = 'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&family=Sora:wght@500;600;700;800&display=swap';
	$key      = b4v4_current_template_key();
	$css_path = 'assets/css/pages/' . $key . '.css';
	$js_path  = 'assets/js/pages/' . $key . '.js';

	wp_enqueue_style( 'build4u-v4-fonts', $font_url, array(), null );
	wp_enqueue_style( 'build4u-v4-global', BUILD4U_V4_URI . '/assets/css/global.css', array( 'build4u-v4-fonts' ), b4v4_asset_version( 'assets/css/global.css' ) );
	wp_enqueue_script( 'build4u-v4-global', BUILD4U_V4_URI . '/assets/js/global.js', array(), b4v4_asset_version( 'assets/js/global.js' ), true );
	$experience_dependencies = array( 'build4u-v4-global' );

	if ( file_exists( BUILD4U_V4_DIR . '/' . $css_path ) ) {
		$page_style_handle = 'build4u-v4-page-' . $key;
		wp_enqueue_style( $page_style_handle, BUILD4U_V4_URI . '/' . $css_path, array( 'build4u-v4-global' ), b4v4_asset_version( $css_path ) );
		$experience_dependencies[] = $page_style_handle;
	}

	wp_enqueue_style( 'build4u-v4-experience', BUILD4U_V4_URI . '/assets/css/experience.css', $experience_dependencies, b4v4_asset_version( 'assets/css/experience.css' ) );

	if ( file_exists( BUILD4U_V4_DIR . '/' . $js_path ) ) {
		wp_enqueue_script( 'build4u-v4-page-' . $key, BUILD4U_V4_URI . '/' . $js_path, array( 'build4u-v4-global' ), b4v4_asset_version( $js_path ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'b4v4_enqueue_assets' );

function b4v4_add_body_classes( $classes ) {
	$classes[] = 'b4v4';
	$classes[] = 'b4v4-page-' . sanitize_html_class( b4v4_current_template_key() );

	return $classes;
}
add_filter( 'body_class', 'b4v4_add_body_classes' );

function b4v4_seed_page_map() {
	return array(
		array( 'slug' => 'home', 'title' => 'Home', 'template' => 'templates/home.php' ),
		array( 'slug' => 'services', 'title' => 'Services', 'template' => 'templates/services.php' ),
		array( 'slug' => 'services/website4u', 'title' => 'Website4U', 'template' => 'templates/website4u.php', 'parent' => 'services' ),
		array( 'slug' => 'services/whatsapp4u', 'title' => 'WhatsApp4U', 'template' => 'templates/whatsapp4u.php', 'parent' => 'services' ),
		array( 'slug' => 'services/seo4u', 'title' => 'SEO4U', 'template' => 'templates/seo4u.php', 'parent' => 'services' ),
		array( 'slug' => 'services/smo4u', 'title' => 'SMO4U', 'template' => 'templates/smo4u.php', 'parent' => 'services' ),
		array( 'slug' => 'services/marketing4u', 'title' => 'Marketing4U', 'template' => 'templates/marketing4u.php', 'parent' => 'services' ),
		array( 'slug' => 'solutions', 'title' => 'Solutions', 'template' => 'templates/solutions.php' ),
		array( 'slug' => 'case-studies', 'title' => 'Case Studies', 'template' => 'templates/case-studies.php' ),
		array( 'slug' => 'pricing', 'title' => 'Pricing', 'template' => 'templates/pricing.php' ),
		array( 'slug' => 'resources', 'title' => 'Resources', 'template' => 'templates/resources.php' ),
		array( 'slug' => 'about', 'title' => 'About', 'template' => 'templates/about.php' ),
		array( 'slug' => 'contact', 'title' => 'Contact', 'template' => 'templates/contact.php' ),
		array( 'slug' => 'privacy-policy', 'title' => 'Privacy Policy', 'template' => 'templates/privacy-policy.php' ),
		array( 'slug' => 'terms', 'title' => 'Terms', 'template' => 'templates/terms.php' ),
	);
}

function b4v4_create_default_menu( $page_ids ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );

	if ( ! empty( $locations['primary'] ) ) {
		return;
	}

	$menu = wp_get_nav_menu_object( 'Build4U V4 Primary' );
	$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( 'Build4U V4 Primary' );

	if ( is_wp_error( $menu_id ) ) {
		return;
	}

	if ( ! wp_get_nav_menu_items( $menu_id ) ) {
		$top_level = array(
			'home'         => 'Home',
			'services'     => 'Services',
			'solutions'    => 'Solutions',
			'case-studies' => 'Case Studies',
			'pricing'      => 'Pricing',
			'resources'    => 'Resources',
			'about'        => 'About',
			'contact'      => 'Contact',
		);
		$menu_item_ids = array();
		$position      = 1;

		foreach ( $top_level as $slug => $label ) {
			if ( empty( $page_ids[ $slug ] ) ) {
				continue;
			}

			$menu_item_ids[ $slug ] = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position++,
				)
			);
		}

		$service_slugs = array( 'services/website4u', 'services/whatsapp4u', 'services/seo4u', 'services/smo4u', 'services/marketing4u' );
		foreach ( $service_slugs as $slug ) {
			if ( empty( $page_ids[ $slug ] ) || empty( $menu_item_ids['services'] ) ) {
				continue;
			}

			$service_page = get_post( $page_ids[ $slug ] );
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $service_page ? $service_page->post_title : ucfirst( basename( $slug ) ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page_ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $menu_item_ids['services'],
					'menu-item-position'  => $position++,
				)
			);
		}
	}

	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

function b4v4_install_default_pages() {
	$page_ids = array();

	foreach ( b4v4_seed_page_map() as $page ) {
		$parent_id = ! empty( $page['parent'] ) && ! empty( $page_ids[ $page['parent'] ] ) ? $page_ids[ $page['parent'] ] : 0;
		$existing  = get_page_by_path( $page['slug'], OBJECT, 'page' );
		$page_id   = $existing ? (int) $existing->ID : 0;

		if ( ! $page_id ) {
			$path_parts = explode( '/', $page['slug'] );
			$created    = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $page['title'],
					'post_name'   => end( $path_parts ),
					'post_parent' => $parent_id,
				),
				true
			);
			$page_id = is_wp_error( $created ) ? 0 : (int) $created;
		}

		if ( $page_id ) {
			$page_ids[ $page['slug'] ] = $page_id;
			$current_template = get_post_meta( $page_id, '_wp_page_template', true );
			if ( ! $current_template || ! file_exists( BUILD4U_V4_DIR . '/' . $current_template ) ) {
				update_post_meta( $page_id, '_wp_page_template', $page['template'] );
			}
		}
	}

	if ( ! get_option( 'page_on_front' ) && ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	b4v4_create_default_menu( $page_ids );

	if ( false === get_option( 'b4v4_crm_settings', false ) ) {
		add_option( 'b4v4_crm_settings', array( 'webhook_url' => '', 'bearer_token' => '' ), '', false );
	}
}
add_action( 'after_switch_theme', 'b4v4_install_default_pages' );
