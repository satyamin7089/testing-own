<?php
/**
 * Demo content importer.
 *
 * Creates the page set with the correct templates, a primary menu, the five
 * services, three plans, FAQ entries and three blog drafts. Existing content is
 * never overwritten — the importer skips any slug that already exists.
 *
 * @package Build4U_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pages to create: slug => [title, template, excerpt].
 *
 * @return array<string,array<string,string>>
 */
function build4u_core_demo_pages() {
	return array(
		''                   => array( 'title' => 'Home', 'template' => 'templates/home.php', 'excerpt' => 'One digital partner. Everything connected.' ),
		'services'           => array( 'title' => 'Services', 'template' => 'templates/services.php', 'excerpt' => 'Five disciplines, one accountable team.' ),
		'services/website4u' => array( 'title' => 'Website4U', 'template' => 'templates/service-website4u.php', 'excerpt' => 'Fast, mobile-first websites that earn enquiries.' ),
		'services/whatsapp4u' => array( 'title' => 'WhatsApp4U', 'template' => 'templates/service-whatsapp4u.php', 'excerpt' => 'WhatsApp Business Platform, connected to your CRM.' ),
		'services/seo4u'     => array( 'title' => 'SEO4U', 'template' => 'templates/service-seo4u.php', 'excerpt' => 'Research-led SEO with an honest timeline.' ),
		'services/smo4u'     => array( 'title' => 'SMO4U', 'template' => 'templates/service-smo4u.php', 'excerpt' => 'Consistent social presence without a content team.' ),
		'services/marketing4u' => array( 'title' => 'Marketing4U', 'template' => 'templates/service-marketing4u.php', 'excerpt' => 'Consent-based email and nurture sequences.' ),
		'crm-integrations'   => array( 'title' => 'CRM & Integrations', 'template' => 'templates/crm-integrations.php', 'excerpt' => 'Your website stays your website. The CRM works behind it.' ),
		'custom-development' => array( 'title' => 'Custom Development', 'template' => 'templates/custom-development.php', 'excerpt' => 'No page builder, no plugin bloat, no lock-in.' ),
		'ecosystem'          => array( 'title' => 'Ecosystem', 'template' => 'templates/ecosystem.php', 'excerpt' => 'One digital partner. Everything connected.' ),
		'technology'         => array( 'title' => 'Technology', 'template' => 'templates/technology.php', 'excerpt' => 'Boring stack, deliberate engineering, fast pages.' ),
		'work'               => array( 'title' => 'Work', 'template' => 'templates/work.php', 'excerpt' => 'Our standard for publishing case studies.' ),
		'pricing'            => array( 'title' => 'Pricing', 'template' => 'templates/pricing.php', 'excerpt' => 'Starter, Growth and Scale, all custom-quoted.' ),
		'about'              => array( 'title' => 'About', 'template' => 'templates/about.php', 'excerpt' => 'Build4U.in, owned and operated by ASRSBot Technology.' ),
		'contact'            => array( 'title' => 'Contact', 'template' => 'templates/contact.php', 'excerpt' => 'Tell us what is happening. We reply within one business day.' ),
		'blog'               => array( 'title' => 'Journal', 'template' => 'templates/blog.php', 'excerpt' => 'Notes on speed, search and follow-up.' ),
		'thank-you'          => array( 'title' => 'Thank you', 'template' => 'templates/thank-you.php', 'excerpt' => 'Your enquiry is with us.' ),
		'privacy-policy'     => array( 'title' => 'Privacy Policy', 'template' => 'templates/privacy-policy.php', 'excerpt' => 'What we collect and why.' ),
		'terms'              => array( 'title' => 'Terms', 'template' => 'templates/terms.php', 'excerpt' => 'Terms of use and delivery.' ),
	);
}

/**
 * Import demo content.
 *
 * @return array<string,int>
 */
function build4u_core_import_demo() {
	$created = array( 'pages' => 0, 'posts' => 0, 'terms' => 0 );
	$parents = array();

	foreach ( build4u_core_demo_pages() as $slug => $page ) {
		$path    = '' === $slug ? 'home' : $slug;
		$existing = get_page_by_path( $path );

		if ( $existing instanceof WP_Post ) {
			$parents[ $slug ] = $existing->ID;
			continue;
		}

		$parent_id = 0;
		if ( str_contains( $slug, '/' ) ) {
			$parent_slug = strstr( $slug, '/', true );
			if ( isset( $parents[ $parent_slug ] ) ) {
				$parent_id = $parents[ $parent_slug ];
			}
		}

		$page_id = wp_insert_post( array(
			'post_title'    => $page['title'],
			'post_name'     => basename( $slug ),
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_parent'   => $parent_id,
			'post_excerpt'  => $page['excerpt'],
			'post_content'  => '',
			'page_template' => $page['template'],
		) );

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}

		update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		$parents[ $slug ] = $page_id;
		$created['pages']++;

		if ( '' === $slug ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_id );
		}
		if ( 'blog' === $slug ) {
			update_option( 'page_for_posts', $page_id );
		}
	}

	// Blog drafts.
	$drafts = array(
		array(
			'title'   => 'Why is my WordPress site slow? A diagnostic order that saves money',
			'excerpt' => 'Before you change hosting, check what is actually loading. A 30-minute diagnostic that usually finds the cause.',
			'content' => "<!-- wp:paragraph --><p><em>Draft outline — expand to 800–1200 words before publishing.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">The five usual causes</h2><!-- /wp:heading --><!-- wp:list --><ul class=\"wp-block-list\"><li>Too many plugins, each loading on every page.</li><li>Uncompressed images at full resolution.</li><li>A page builder adding CSS and JS you never use.</li><li>No caching at the server level.</li><li>Third-party scripts blocking the main thread.</li></ul><!-- /wp:list --><!-- wp:paragraph --><p>Link this article up to Website4U and across to the plugin-count article.</p><!-- /wp:paragraph -->",
		),
		array(
			'title'   => 'Connect website forms to your CRM automatically (without embedding a vendor form)',
			'excerpt' => 'Why embedded CRM forms lose conversions, and what a native form posting to a REST endpoint does differently.',
			'content' => "<!-- wp:paragraph --><p><em>Draft outline — expand to 800–1200 words before publishing.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">The problem with the embed</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Design breaks at the exact moment of conversion, and the third-party script is a performance cost on every page.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">The native alternative</h2><!-- /wp:heading --><!-- wp:list --><ul class=\"wp-block-list\"><li>Form styled by your theme.</li><li>POST to a token-authenticated REST endpoint.</li><li>Queue and retry so an outage loses nothing.</li><li>Attribution: page, referrer, UTM, device.</li></ul><!-- /wp:list --><!-- wp:paragraph --><p>Link to CRM &amp; Integrations and to the Website4U page.</p><!-- /wp:paragraph -->",
		),
		array(
			'title'   => 'Why SEO takes months: an honest timeline for Indian SMEs',
			'excerpt' => 'Month one, months three to six, and why compounding beats spikes. No 15-day promises.',
			'content' => "<!-- wp:paragraph --><p><em>Draft outline — expand to 800–1200 words before publishing.</em></p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Month one</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Research, technical diagnosis and a prioritised plan. Little visible change, and that is normal.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Months three to six</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Lower-competition queries start to move as pages are indexed and links accumulate.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class=\"wp-block-heading\">Months six to twelve</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Compounding. Consistency matters more than any single post.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>Link to SEO4U and to the pricing page.</p><!-- /wp:paragraph -->",
		),
	);

	foreach ( $drafts as $draft ) {
		if ( get_page_by_path( sanitize_title( $draft['title'] ), OBJECT, 'post' ) ) {
			continue;
		}
		$post_id = wp_insert_post( array(
			'post_title'   => $draft['title'],
			'post_excerpt' => $draft['excerpt'],
			'post_content' => $draft['content'],
			'post_status'  => 'draft',
			'post_type'    => 'post',
		) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			$created['posts']++;
		}
	}

	// Primary menu.
	$menu_name = 'Build4U Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $menu_id ) ) {
			$order = array( 'home', 'services', 'crm-integrations', 'ecosystem', 'technology', 'work', 'about', 'contact' );
			foreach ( $order as $position => $slug ) {
				$page_id = $parents[ '' === $slug ? '' : $slug ] ?? 0;
				if ( ! $page_id ) {
					continue;
				}
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-object-id' => $page_id,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position + 1,
					'menu-item-parent-id' => 'services' === $slug ? 0 : 0,
				) );
			}
			$locations            = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	// Service records.
	foreach ( array( 'website4u' => 'Website4U', 'whatsapp4u' => 'WhatsApp4U', 'seo4u' => 'SEO4U', 'smo4u' => 'SMO4U', 'marketing4u' => 'Marketing4U' ) as $slug => $name ) {
		if ( get_page_by_path( $slug, OBJECT, 'service' ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_title'  => $name,
			'post_name'   => $slug,
			'post_type'   => 'service',
			'post_status' => 'publish',
		) );
		$created['terms']++;
	}

	// Plans.
	foreach ( array( 'starter' => 'Starter', 'growth' => 'Growth', 'scale' => 'Scale' ) as $slug => $name ) {
		if ( get_page_by_path( $slug, OBJECT, 'plan' ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_title'  => $name,
			'post_name'   => $slug,
			'post_type'   => 'plan',
			'post_status' => 'publish',
			'post_excerpt' => 'Custom quote',
		) );
		$created['terms']++;
	}

	// FAQs (one record per context, editable).
	$faq_contexts = array( 'Home', 'Services', 'Website4U', 'WhatsApp4U', 'SEO4U', 'SMO4U', 'Marketing4U', 'CRM', 'Pricing', 'About' );
	foreach ( $faq_contexts as $context ) {
		$slug = sanitize_title( 'faq-' . $context );
		if ( get_page_by_path( $slug, OBJECT, 'faq' ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_title'  => $context . ' — FAQ set',
			'post_name'   => $slug,
			'post_type'   => 'faq',
			'post_status' => 'publish',
		) );
		$created['terms']++;
	}

	update_option( 'build4u_core_thank_you_url', $parents['thank-you'] ? get_permalink( $parents['thank-you'] ) : '' );

	return $created;
}

/**
 * Admin-post handler for the import button.
 */
function build4u_core_handle_seed() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'build4u' ) );
	}
	check_admin_referer( 'build4u_core_seed_demo' );

	$result = build4u_core_import_demo();

	wp_safe_redirect( add_query_arg( array(
		'page'   => 'build4u-core',
		'seeded' => $result['pages'] . '-' . $result['posts'],
	), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_build4u_core_seed_demo', 'build4u_core_handle_seed' );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'build4u seed', function () {
		$result = build4u_core_import_demo();
		WP_CLI::success( sprintf( 'Pages: %d, posts: %d, records: %d', $result['pages'], $result['posts'], $result['terms'] ) );
	} );
}
