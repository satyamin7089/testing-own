<?php
/**
 * Titles, meta descriptions, Open Graph, Twitter cards and robots directives.
 * Everything yields to a dedicated SEO plugin if one is active.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin handling metadata?
 *
 * @return bool
 */
function b4u_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| class_exists( 'RankMath' );
}

/**
 * Default title and description per surface. Descriptions stay under 155
 * characters; titles are built to stay under 60 where the copy allows.
 *
 * @return array<string,array<string,string>>
 */
function b4u_seo_defaults() {
	return array(
		'home'               => array(
			'title'       => 'Build4U — Website, WhatsApp, SEO & CRM for Indian SMEs',
			'description' => 'One digital partner for your website, WhatsApp, SEO, social and email — all connected to one CRM lead pipeline. Kanpur-based, working across India.',
		),
		'services'           => array(
			'title'       => 'Digital Services in India | Build4U',
			'description' => 'Website development, WhatsApp Business Platform, SEO, social media and email marketing — five disciplines, one accountable team and one lead record.',
		),
		'service-website4u'  => array(
			'title'       => 'Website Development in India | Build4U',
			'description' => 'Fast, mobile-first business websites that earn trust and convert enquiries — with WhatsApp, CRM capture and clean SEO structure built in from day one.',
		),
		'service-whatsapp4u' => array(
			'title'       => 'WhatsApp Business API India | Build4U',
			'description' => 'Official WhatsApp Business Platform setup: verified number, approved templates, CRM-connected conversations and follow-ups that do not depend on memory.',
		),
		'service-seo4u'      => array(
			'title'       => 'SEO Services in India | Build4U',
			'description' => 'Research-led SEO: query mapping, technical fixes and planned content that compound over months. No “page one in 15 days” promises, only honest measurement.',
		),
		'service-smo4u'      => array(
			'title'       => 'Social Media Optimisation India | Build4U',
			'description' => 'Consistent social presence with planned content, human approval and assisted scheduling. No bots, no purchased followers, no fake engagement.',
		),
		'service-marketing4u'=> array(
			'title'       => 'Email Marketing for SMEs | Build4U',
			'description' => 'Consent-based lists, segmented newsletters and automated nurture sequences that sync back to your CRM so sales knows what happened before the call.',
		),
		'crm-integrations'   => array(
			'title'       => 'CRM Integration for Your Website | Build4U',
			'description' => 'Your website stays your website; the CRM works quietly behind it. Native forms post to a REST lead API with attribution, queue and retry on failure.',
		),
		'custom-development' => array(
			'title'       => 'Custom WordPress Development India | Build4U',
			'description' => 'No page builders, no plugin bloat, no WooCommerce for one payment button. Purpose-built modules, audited code and speed treated as a feature.',
		),
		'ecosystem'          => array(
			'title'       => 'The Build4U Service Ecosystem | Build4U',
			'description' => 'Website, WhatsApp, SEO, social, email and CRM as one connected service ecosystem — not one software product. See how each part feeds the same lead record.',
		),
		'technology'         => array(
			'title'       => 'Our Technology & Performance Budget | Build4U',
			'description' => 'Custom WordPress, first-party plugins, self-hosted fonts and a hard performance budget. No page builder, no jQuery, no third-party CDN requests.',
		),
		'work'               => array(
			'title'       => 'Case Studies & Reporting Standard | Build4U',
			'description' => 'How we report work: challenge, approach, evidence and client approval. No invented logos or metrics — only what a client has agreed to publish.',
		),
		'pricing'            => array(
			'title'       => 'Plans & Pricing Approach | Build4U',
			'description' => 'Starter, Growth and Scale, all custom-quoted. See what is one-time, what is recurring and which platform charges are billed separately by third parties.',
		),
		'about'              => array(
			'title'       => 'About Build4U | ASRSBot Technology, Kanpur',
			'description' => 'Build4U.in is owned and operated by ASRSBot Technology in Kanpur. A small, accountable team building connected digital systems for Indian SMEs.',
		),
		'contact'            => array(
			'title'       => 'Contact Build4U — Kanpur, India',
			'description' => 'Call +91 700 760 7191, WhatsApp us or send an enquiry. Free digital presence review, replies within one business day, no sales script.',
		),
		'blog'               => array(
			'title'       => 'Notes on Speed, Search & Follow-up | Build4U',
			'description' => 'Practical writing on WordPress performance, plugin risk, honest SEO timelines, WhatsApp automation and keeping leads from slipping away.',
		),
		'thank-you'          => array(
			'title'       => 'Thank you — we have your enquiry | Build4U',
			'description' => 'Your enquiry has reached us. Here is what happens next, and how to reach us directly if it is urgent.',
		),
	);
}

/**
 * Resolve metadata for the current request.
 *
 * @return array<string,string>
 */
function b4u_current_seo() {
	$defaults = b4u_seo_defaults();
	$key      = b4u_template_key();
	$data     = $defaults[ $key ] ?? array();

	if ( is_singular() && ! is_front_page() ) {
		$post_id  = get_queried_object_id();
		$override = get_post_meta( $post_id, '_b4u_meta_description', true );
		$title    = get_post_meta( $post_id, '_b4u_seo_title', true );

		if ( $title ) {
			$data['title'] = $title;
		}
		if ( $override ) {
			$data['description'] = $override;
		}

		if ( is_singular( 'post' ) ) {
			$data['title'] = get_the_title() . ' | Build4U';
			if ( empty( $data['description'] ) ) {
				$data['description'] = wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28, '…' );
			}
		} elseif ( empty( $data['title'] ) ) {
			$data['title'] = get_the_title() . ' | Build4U';
		}
	}

	if ( is_search() ) {
		/* translators: %s: search query. */
		$data['title']       = sprintf( __( 'Search results for “%s” | Build4U', 'build4u' ), get_search_query() );
		$data['description'] = __( 'Search the Build4U site for services, notes and guidance on websites, WhatsApp, SEO and CRM.', 'build4u' );
	}

	if ( is_404() ) {
		$data['title']       = __( 'Page not found | Build4U', 'build4u' );
		$data['description'] = __( 'That page has moved or never existed. Here are the routes people usually want.', 'build4u' );
	}

	if ( is_paged() ) {
		/* translators: %d: page number. */
		$data['title'] = $data['title'] . sprintf( __( ' — page %d', 'build4u' ), get_query_var( 'paged' ) );
	}

	return $data;
}

/**
 * Document title.
 *
 * @param string $title Existing title.
 * @return string
 */
function b4u_document_title( $title ) {
	if ( b4u_seo_plugin_active() ) {
		return $title;
	}
	$seo = b4u_current_seo();
	return $seo['title'] ?? $title;
}
add_filter( 'pre_get_document_title', 'b4u_document_title' );

/**
 * Output meta description, canonical, Open Graph and Twitter cards.
 */
function b4u_output_meta() {
	if ( is_admin() || is_feed() || b4u_seo_plugin_active() ) {
		return;
	}

	$seo   = b4u_current_seo();
	$desc  = $seo['description'] ?? get_bloginfo( 'description' );
	$title = $seo['title'] ?? wp_get_document_title();
	$url   = b4u_canonical_url();
	$image = BUILD4U_URI . '/assets/img/og-cover.png';

	printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );

	if ( is_search() || is_404() || 'thank-you' === b4u_template_key() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	} else {
		echo '<meta name="robots" content="index, follow, max-image-preview:large">' . "\n";
	}

	echo '<meta property="og:type" content="' . ( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'b4u-wide' );
	}
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) . ' — ' . get_bloginfo( 'description' ) ) );

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $image ) );
}
add_action( 'wp_head', 'b4u_output_meta', 5 );

/**
 * Canonical URL for the current view.
 *
 * @return string
 */
function b4u_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return get_permalink();
	}
	if ( is_search() ) {
		return get_search_link();
	}
	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		return $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
	}
	if ( is_404() ) {
		return home_url( '/' );
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	$base  = get_pagenum_link( 1 );
	return $paged > 1 ? trailingslashit( $base ) . 'page/' . $paged . '/' : $base;
}

/**
 * robots.txt additions (only when WordPress is not serving a physical file).
 *
 * @param string $output Robots output.
 * @param bool   $public Whether the site is public.
 * @return string
 */
function b4u_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$output .= "\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
	return $output;
}
add_filter( 'robots_txt', 'b4u_robots_txt', 10, 2 );

/**
 * Legacy URL map: every address used by an earlier Build4U site resolves with a
 * single 301 hop. Keys are request paths without the leading slash.
 *
 * @return array<string,string>
 */
function b4u_legacy_redirects() {
	return array(
		'digital-marketing'        => 'services',
		'digital-marketing/'       => 'services',
		'seo'                      => 'services/seo4u',
		'seo-services'             => 'services/seo4u',
		'website-design'           => 'services/website4u',
		'web-design'               => 'services/website4u',
		'website-development'      => 'services/website4u',
		'whatsapp'                 => 'services/whatsapp4u',
		'whatsapp-marketing'       => 'services/whatsapp4u',
		'social-media'             => 'services/smo4u',
		'social-media-marketing'   => 'services/smo4u',
		'smo'                      => 'services/smo4u',
		'email-marketing'          => 'services/marketing4u',
		'bulk-email'               => 'services/marketing4u',
		'crm'                      => 'crm-integrations',
		'custom-development'       => 'custom-development',
		'portfolio'                => 'work',
		'case-studies'             => 'work',
		'privacy'                  => 'privacy-policy',
		'terms-and-conditions'     => 'terms',
		'thankyou'                 => 'thank-you',
		'thank_you'                => 'thank-you',
	);
}

/**
 * Resolve a legacy path to its current URL.
 */
function b4u_handle_legacy_redirects() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path    = trim( (string) wp_parse_url( $request, PHP_URL_PATH ), '/' );

	if ( '' === $path ) {
		return;
	}

	$map = b4u_legacy_redirects();
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( b4u_page_url( $map[ $path ] ), 301 );
		exit;
	}

	// A path with a trailing slash is handled above; also catch the plain form.
	$trimmed = rtrim( $path, '/' );
	if ( $trimmed !== $path && isset( $map[ $trimmed ] ) ) {
		wp_safe_redirect( b4u_page_url( $map[ $trimmed ] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'b4u_handle_legacy_redirects', 1 );

/**
 * Keep utility pages out of the core sitemap so the indexed set matches the
 * pages that are meant to rank.
 *
 * @param array $args      Sitemap query args.
 * @param string $post_type Post type being rendered.
 * @return array
 */
function b4u_sitemap_exclusions( $args, $post_type ) {
	if ( 'page' !== $post_type ) {
		return $args;
	}

	$exclude = array();
	foreach ( array( 'thank-you', 'privacy-policy', 'terms' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post ) {
			$exclude[] = $page->ID;
		}
	}

	if ( $exclude ) {
		$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $exclude );
	}

	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'b4u_sitemap_exclusions', 10, 2 );

/**
 * Media attachments are not useful in a sitemap for this site; pages that
 * should rank are the ones listed in the page map.
 *
 * @param array $post_types Post types included in the sitemap.
 * @return array
 */
function b4u_sitemap_post_types( $post_types ) {
	unset( $post_types['attachment'] );
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'b4u_sitemap_post_types' );
