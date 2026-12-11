<?php
/**
 * First-run installer.
 *
 * Activating the theme is the whole installation: this file creates every page
 * the design expects, assigns the matching page template, wires the front page,
 * the posts page and the menus, and sets the privacy page. It is idempotent —
 * an existing page with the same path is reused and never overwritten, so
 * content somebody has already edited is safe.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages the theme ships with.
 *
 * `parent` is the key of the parent page; `path` is what b4u_page_map() uses.
 *
 * @return array<string,array{title:string,template:string,slug:string,parent:string,description:string}>
 */
function b4u_install_pages() {
	return array(
		'home'               => array(
			'title'       => __( 'Home', 'build4u' ),
			'template'    => 'templates/home.php',
			'slug'        => 'home',
			'parent'      => '',
			'description' => __( 'Build. Connect. Get Found. Engage. Grow.', 'build4u' ),
		),
		'services'           => array(
			'title'       => __( 'Services', 'build4u' ),
			'template'    => 'templates/services.php',
			'slug'        => 'services',
			'parent'      => '',
			'description' => __( 'Five disciplines, one team, one system.', 'build4u' ),
		),
		'website4u'          => array(
			'title'       => __( 'Website4U', 'build4u' ),
			'template'    => 'templates/service-website4u.php',
			'slug'        => 'website4u',
			'parent'      => 'services',
			'description' => __( 'Websites that load fast, convert, and stay fast.', 'build4u' ),
		),
		'whatsapp4u'         => array(
			'title'       => __( 'WhatsApp4U', 'build4u' ),
			'template'    => 'templates/service-whatsapp4u.php',
			'slug'        => 'whatsapp4u',
			'parent'      => 'services',
			'description' => __( 'A WhatsApp channel your team can actually run.', 'build4u' ),
		),
		'seo4u'              => array(
			'title'       => __( 'SEO4U', 'build4u' ),
			'template'    => 'templates/service-seo4u.php',
			'slug'        => 'seo4u',
			'parent'      => 'services',
			'description' => __( 'Search visibility you can audit, not guess at.', 'build4u' ),
		),
		'smo4u'              => array(
			'title'       => __( 'SMO4U', 'build4u' ),
			'template'    => 'templates/service-smo4u.php',
			'slug'        => 'smo4u',
			'parent'      => 'services',
			'description' => __( 'Social presence with a monthly approval loop.', 'build4u' ),
		),
		'marketing4u'        => array(
			'title'       => __( 'Marketing4U', 'build4u' ),
			'template'    => 'templates/service-marketing4u.php',
			'slug'        => 'marketing4u',
			'parent'      => 'services',
			'description' => __( 'Campaigns measured against enquiries, not impressions.', 'build4u' ),
		),
		'crm-integrations'   => array(
			'title'       => __( 'CRM & Integrations', 'build4u' ),
			'template'    => 'templates/crm-integrations.php',
			'slug'        => 'crm-integrations',
			'parent'      => '',
			'description' => __( 'Make the tools you already pay for talk to each other.', 'build4u' ),
		),
		'custom-development' => array(
			'title'       => __( 'Custom Development', 'build4u' ),
			'template'    => 'templates/custom-development.php',
			'slug'        => 'custom-development',
			'parent'      => '',
			'description' => __( 'No-plugin engineering for problems that need real code.', 'build4u' ),
		),
		'ecosystem'          => array(
			'title'       => __( 'Ecosystem', 'build4u' ),
			'template'    => 'templates/ecosystem.php',
			'slug'        => 'ecosystem',
			'parent'      => '',
			'description' => __( 'Website, search, social, WhatsApp and CRM as one loop.', 'build4u' ),
		),
		'technology'         => array(
			'title'       => __( 'Technology', 'build4u' ),
			'template'    => 'templates/technology.php',
			'slug'        => 'technology',
			'parent'      => '',
			'description' => __( 'The stack we run, and why we chose it.', 'build4u' ),
		),
		'work'               => array(
			'title'       => __( 'Work', 'build4u' ),
			'template'    => 'templates/work.php',
			'slug'        => 'work',
			'parent'      => '',
			'description' => __( 'Selected builds, integrations and campaigns.', 'build4u' ),
		),
		'pricing'            => array(
			'title'       => __( 'Pricing', 'build4u' ),
			'template'    => 'templates/pricing.php',
			'slug'        => 'pricing',
			'parent'      => '',
			'description' => __( 'Published starting points, written quotes.', 'build4u' ),
		),
		'about'              => array(
			'title'       => __( 'About Build4U', 'build4u' ),
			'template'    => 'templates/about.php',
			'slug'        => 'about',
			'parent'      => '',
			'description' => __( 'A small Kanpur team that keeps the whole stack in one place.', 'build4u' ),
		),
		'contact'            => array(
			'title'       => __( 'Contact', 'build4u' ),
			'template'    => 'templates/contact.php',
			'slug'        => 'contact',
			'parent'      => '',
			'description' => __( 'Talk to the people who will do the work.', 'build4u' ),
		),
		'blog'               => array(
			'title'       => __( 'Journal', 'build4u' ),
			'template'    => 'templates/blog.php',
			'slug'        => 'journal',
			'parent'      => '',
			'description' => __( 'Working notes on search, web performance and follow-up.', 'build4u' ),
		),
		'privacy-policy'     => array(
			'title'       => __( 'Privacy Policy', 'build4u' ),
			'template'    => 'templates/privacy-policy.php',
			'slug'        => 'privacy-policy',
			'parent'      => '',
			'description' => __( 'What we collect, why, and how to have it removed.', 'build4u' ),
		),
		'terms'              => array(
			'title'       => __( 'Terms', 'build4u' ),
			'template'    => 'templates/terms.php',
			'slug'        => 'terms',
			'parent'      => '',
			'description' => __( 'Scope, payment, ownership and exit terms in plain language.', 'build4u' ),
		),
		'thank-you'          => array(
			'title'       => __( 'Thank You', 'build4u' ),
			'template'    => 'templates/thank-you.php',
			'slug'        => 'thank-you',
			'parent'      => '',
			'description' => __( 'Your enquiry is with us.', 'build4u' ),
		),
	);
}

/**
 * Create one page, or return the existing one with the same path.
 *
 * @param string               $key  Page key.
 * @param array<string,string> $page Page definition.
 * @param int                  $parent Parent ID.
 * @return int Page ID, or 0 on failure.
 */
function b4u_install_page( $key, $page, $parent = 0 ) {
	$existing = get_page_by_path( $page['slug'], OBJECT, 'page' );

	if ( $existing instanceof WP_Post ) {
		$id = (int) $existing->ID;
		// Re-apply the template if somebody cleared it, but never touch content.
		if ( ! get_post_meta( $id, '_wp_page_template', true ) ) {
			update_post_meta( $id, '_wp_page_template', $page['template'] );
		}
		return $id;
	}

	$id = wp_insert_post(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $page['title'],
			'post_name'      => $page['slug'],
			'post_excerpt'   => $page['description'],
			'post_content'   => '',
			'post_parent'    => $parent,
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		),
		true
	);

	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	update_post_meta( $id, '_wp_page_template', $page['template'] );
	return (int) $id;
}

/**
 * Build the primary menu when the site has none.
 *
 * @param array<string,int> $ids Page IDs keyed by installer key.
 * @return void
 */
function b4u_install_menu( $ids ) {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );

	if ( ! empty( $locations['primary'] ) && wp_get_nav_menu_object( (int) $locations['primary'] ) ) {
		return;
	}

	$menu_name = __( 'Primary navigation', 'build4u' );
	$menu      = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $menu_id ) ) {
			return;
		}
	} else {
		$menu_id = (int) $menu->term_id;
	}

	if ( ! is_nav_menu( $menu_id ) || wp_get_nav_menu_items( $menu_id ) ) {
		$locations['primary'] = (int) $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
		return;
	}

	$order = array( 'home', 'services', 'crm-integrations', 'ecosystem', 'technology', 'work', 'about', 'contact' );

	foreach ( $order as $index => $key ) {
		if ( empty( $ids[ $key ] ) ) {
			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => 'home' === $key ? __( 'Home', 'build4u' ) : get_the_title( $ids[ $key ] ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => (int) $ids[ $key ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $index + 1,
			)
		);
	}

	$locations['primary'] = (int) $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Run the installer. Hooked to after_switch_theme and to an admin action so it
 * can be re-run without deactivating the theme.
 *
 * @return void
 */
function b4u_run_installer() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$pages = b4u_install_pages();
	$ids   = array();

	// Parents first, then their children.
	foreach ( $pages as $key => $page ) {
		if ( '' !== $page['parent'] ) {
			continue;
		}
		$ids[ $key ] = b4u_install_page( $key, $page, 0 );
	}

	foreach ( $pages as $key => $page ) {
		if ( '' === $page['parent'] ) {
			continue;
		}
		$parent      = $ids[ $page['parent'] ] ?? 0;
		$ids[ $key ] = b4u_install_page( $key, $page, $parent );
	}

	// Front page and posts page.
	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $ids['home'] );
	}

	if ( ! empty( $ids['blog'] ) ) {
		update_option( 'page_for_posts', (int) $ids['blog'] );
	}

	if ( ! empty( $ids['privacy-policy'] ) ) {
		update_option( 'wp_page_for_privacy_policy', (int) $ids['privacy-policy'] );
	}

	b4u_install_menu( $ids );

	// Permalinks that match the page map, then a one-time rewrite flush.
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	set_transient( 'b4u_installed_pages', count( $ids ), 300 );
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'b4u_run_installer' );

/**
 * Manual re-run from the admin bar, for a site installed before this file
 * existed or after somebody deleted a page.
 *
 * @return void
 */
function b4u_installer_admin_action() {
	if ( ! isset( $_GET['b4u_install'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	check_admin_referer( 'b4u_install' );
	b4u_run_installer();
	wp_safe_redirect( admin_url( 'themes.php?b4u_installed=1' ) );
	exit;
}
add_action( 'admin_init', 'b4u_installer_admin_action' );

/**
 * Notice after a successful run.
 *
 * @return void
 */
function b4u_installer_notice() {
	if ( ! isset( $_GET['b4u_installed'] ) ) {
		return;
	}
	$count = (int) get_transient( 'b4u_installed_pages' );

	echo '<div class="notice notice-success is-dismissible"><p>';
	printf(
		/* translators: %d: number of pages. */
		esc_html__( 'Build4U is ready — %d pages exist, templates are assigned and the front page is set.', 'build4u' ),
		absint( $count )
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'b4u_installer_notice' );

/**
 * Link on the theme card so the installer can be re-run from Appearance → Themes.
 *
 * @param array<int,string> $actions Existing action links.
 * @return array<int,string>
 */
function b4u_installer_theme_action( $actions ) {
	$url = wp_nonce_url( admin_url( 'admin.php?b4u_install=1' ), 'b4u_install' );
	$actions[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Install demo pages', 'build4u' ) . '</a>';
	return $actions;
}
add_filter( 'theme_action_links_' . get_template(), 'b4u_installer_theme_action' );
