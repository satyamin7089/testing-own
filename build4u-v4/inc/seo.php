<?php

defined( 'ABSPATH' ) || exit;

function b4v4_default_descriptions() {
	return array(
		'home'              => 'Build a brand-led WordPress website, connect enquiries to your CRM and grow with research-led SEO, social media and marketing automation from Build4U.',
		'about'             => 'Meet Build4U, a digital partner for custom website development, CRM integration, organic SEO, social media and practical automation for Indian businesses.',
		'services'          => 'Explore Build4U website development, WhatsApp Business Platform, research-led SEO, social media optimisation and marketing automation services.',
		'website4u'         => 'Custom WordPress website development with CRM-integrated forms, lean custom functionality and payment gateway options scoped to your business.',
		'whatsapp4u'        => 'Plan WhatsApp Business Platform setup, customer support workflows and compliant automation with Build4U for your business.',
		'seo4u'             => 'Build organic search visibility with keyword research, search-intent mapping, useful content and ongoing SEO analysis. No overnight ranking promises.',
		'smo4u'             => 'Build a more consistent social media presence with content planning, approval workflows, scheduling and platform-aware automation.',
		'marketing4u'       => 'Create permission-led email marketing and CRM-connected automation that helps your team follow up with the right context.',
		'solutions'         => 'Connect your website, CRM, payments and marketing workflows with practical digital solutions designed around your business.',
		'case-studies'      => 'See how Build4U scopes digital work, measures meaningful outcomes and publishes verified project stories with client approval.',
		'pricing'           => 'Get a transparent, scope-based quote for website development, CRM integration, SEO, social media and marketing automation.',
		'resources'         => 'Practical guides on custom WordPress development, CRM-connected websites, organic SEO, payment integration and social automation.',
		'contact'           => 'Talk to Build4U about a custom website, CRM integration, organic SEO or marketing automation. Share your goals and request a free consultation.',
		'privacy-policy'    => 'Read how Build4U handles enquiry information, consent, CRM delivery and website data.',
		'terms'             => 'Review the terms that apply when you use the Build4U website or request our digital services.',
	);
}

function b4v4_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'SEOPress\\SEOPress' );
}

function b4v4_seo_title( $title ) {
	if ( is_admin() || b4v4_seo_plugin_active() ) {
		return $title;
	}
	$post_id = get_queried_object_id();
	$custom  = $post_id ? get_post_meta( $post_id, '_b4v4_seo_title', true ) : '';
	if ( $custom ) {
		return $custom;
	}

	$defaults = array(
		'home'          => 'Build4U | Websites, CRM Integration and Digital Growth',
		'about'         => 'About Build4U | Digital Growth for Indian Businesses',
		'services'      => 'Website, SEO and Marketing Services | Build4U',
		'website4u'     => 'Custom WordPress Website Development | Build4U',
		'whatsapp4u'    => 'WhatsApp Business Platform Setup | Build4U',
		'seo4u'         => 'Research-led SEO Services in Kanpur and India | Build4U',
		'smo4u'         => 'Social Media Optimisation and Automation | Build4U',
		'marketing4u'   => 'Email Marketing and CRM Automation | Build4U',
		'solutions'     => 'CRM, Payment and Website Solutions | Build4U',
		'case-studies'  => 'Build4U Case Studies | Evidence-led Digital Work',
		'pricing'       => 'Digital Services Pricing and Quotes | Build4U',
		'resources'     => 'WordPress, CRM and SEO Resources | Build4U',
		'contact'       => 'Contact Build4U | Website and CRM Consultation',
		'privacy-policy'=> 'Privacy Policy | Build4U',
		'terms'         => 'Website Terms | Build4U',
	);
	$key = b4v4_current_template_key();

	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : $title;
}
add_filter( 'pre_get_document_title', 'b4v4_seo_title' );

function b4v4_current_meta_description() {
	$post_id = get_queried_object_id();
	$custom  = $post_id ? get_post_meta( $post_id, '_b4v4_meta_description', true ) : '';

	if ( $custom ) {
		return $custom;
	}

	if ( $post_id && is_singular() ) {
		$excerpt = get_the_excerpt( $post_id );
		if ( $excerpt ) {
			return wp_trim_words( wp_strip_all_tags( $excerpt ), 30, '' );
		}
	}

	$key = b4v4_current_template_key();
	$map = b4v4_default_descriptions();

	return isset( $map[ $key ] ) ? $map[ $key ] : 'Build4U connects thoughtful website development, CRM workflows and digital marketing for growing businesses.';
}

function b4v4_output_seo_metadata() {
	if ( is_admin() || is_feed() || b4v4_seo_plugin_active() ) {
		return;
	}

	$title = wp_get_document_title();
	$description = b4v4_current_meta_description();
	$canonical = is_singular() ? get_permalink( get_queried_object_id() ) : ( is_front_page() ? home_url( '/' ) : '' );
	if ( is_search() || is_404() ) {
		$canonical = '';
	}
	$og_type = is_singular( 'post' ) ? 'article' : 'website';
	?>
	<meta name="theme-color" content="#070b14">
	<meta name="description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>">
	<meta property="og:site_name" content="Build4U">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>">
	<meta property="og:locale" content="en_IN">
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>">
	<?php if ( $canonical ) : ?><link rel="canonical" href="<?php echo esc_url( $canonical ); ?>"><?php endif; ?>
	<?php
}
add_action( 'wp_head', 'b4v4_output_seo_metadata', 2 );

function b4v4_output_schema() {
	if ( is_admin() || is_feed() || b4v4_seo_plugin_active() ) {
		return;
	}

	$organization = array(
		'@type'       => 'ProfessionalService',
		'@id'         => home_url( '/#organization' ),
		'name'        => 'Build4U',
		'url'         => home_url( '/' ),
		'email'       => 'support@build4u.in',
		'telephone'   => '+91 7007607191',
		'description' => 'Website development, CRM integration and research-led digital growth services for businesses.',
		'areaServed'  => array( 'IN' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'MIG-49, Barra-6',
			'addressLocality' => 'Kanpur',
			'addressRegion'   => 'Uttar Pradesh',
			'postalCode'      => '208027',
			'addressCountry'  => 'IN',
		),
	);
	$website = array(
		'@type'      => 'WebSite',
		'@id'        => home_url( '/#website' ),
		'url'        => home_url( '/' ),
		'name'       => 'Build4U',
		'publisher'  => array( '@id' => home_url( '/#organization' ) ),
		'inLanguage' => 'en-IN',
	);
	$graph = array( $organization, $website );
	$service_types = array(
		'website4u'    => array( 'Website development', 'Custom WordPress website development, CRM-connected forms and practical website integrations.' ),
		'whatsapp4u'   => array( 'WhatsApp Business Platform', 'WhatsApp Business Platform planning and customer communication workflows.' ),
		'seo4u'        => array( 'Search engine optimisation', 'Research-led organic search strategy, technical foundations and useful content.' ),
		'smo4u'        => array( 'Social media optimisation', 'Social media content planning, scheduling and platform-aware workflow automation.' ),
		'marketing4u'  => array( 'Marketing automation', 'Permission-led email communication and CRM-connected marketing automation.' ),
	);
	$key = b4v4_current_template_key();

	if ( isset( $service_types[ $key ] ) ) {
		$graph[] = array(
			'@type'       => 'Service',
			'name'        => 'Build4U ' . $service_types[ $key ][0],
			'serviceType' => $service_types[ $key ][0],
			'description' => $service_types[ $key ][1],
			'provider'    => array( '@id' => home_url( '/#organization' ) ),
			'areaServed'  => 'IN',
			'url'         => is_singular() ? get_permalink( get_queried_object_id() ) : home_url( '/' ),
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php
}
add_action( 'wp_head', 'b4v4_output_schema', 3 );

function b4v4_add_seo_meta_box() {
	foreach ( array( 'page', 'post' ) as $screen ) {
		add_meta_box( 'b4v4-seo-fields', 'Build4U V4 Search Preview', 'b4v4_render_seo_meta_box', $screen, 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes', 'b4v4_add_seo_meta_box' );

function b4v4_render_seo_meta_box( $post ) {
	wp_nonce_field( 'b4v4_save_seo_fields', 'b4v4_seo_nonce' );
	$seo_title = get_post_meta( $post->ID, '_b4v4_seo_title', true );
	$description = get_post_meta( $post->ID, '_b4v4_meta_description', true );
	?>
	<p><label for="b4v4-seo-title">SEO title</label><input id="b4v4-seo-title" type="text" name="b4v4_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="widefat" maxlength="70"></p>
	<p><label for="b4v4-meta-description">Meta description</label><textarea id="b4v4-meta-description" name="b4v4_meta_description" class="widefat" rows="3" maxlength="180"><?php echo esc_textarea( $description ); ?></textarea></p>
	<p>Leave either field empty to use the page’s theme default or excerpt.</p>
	<?php
}

function b4v4_save_seo_fields( $post_id ) {
	if ( ! isset( $_POST['b4v4_seo_nonce'] ) || ! is_string( $_POST['b4v4_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b4v4_seo_nonce'] ) ), 'b4v4_save_seo_fields' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'b4v4_seo_title'        => array( '_b4v4_seo_title', 'sanitize_text_field' ),
		'b4v4_meta_description' => array( '_b4v4_meta_description', 'sanitize_textarea_field' ),
	);
	foreach ( $fields as $input => $meta ) {
		if ( ! isset( $_POST[ $input ] ) || ! is_string( $_POST[ $input ] ) ) {
			continue;
		}
		$value = call_user_func( $meta[1], wp_unslash( $_POST[ $input ] ) );
		if ( '' === $value ) {
			delete_post_meta( $post_id, $meta[0] );
		} else {
			update_post_meta( $post_id, $meta[0], $value );
		}
	}
}
add_action( 'save_post', 'b4v4_save_seo_fields' );
