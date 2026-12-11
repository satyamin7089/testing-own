<?php
/**
 * Structured data: Organization, LocalBusiness, WebSite, WebPage,
 * BreadcrumbList, Service, FAQPage and Article — one @graph per page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Which service a template represents, if any.
 *
 * @return string
 */
function b4u_current_service_key() {
	$key = b4u_template_key();
	$map = array(
		'service-website4u'   => 'website4u',
		'service-whatsapp4u'  => 'whatsapp4u',
		'service-seo4u'       => 'seo4u',
		'service-smo4u'       => 'smo4u',
		'service-marketing4u' => 'marketing4u',
	);
	return $map[ $key ] ?? '';
}

/**
 * FAQ context for the current surface.
 *
 * @return string
 */
function b4u_current_faq_context() {
	$service = b4u_current_service_key();
	if ( $service ) {
		return $service;
	}

	$key = b4u_template_key();
	$map = array(
		'services'         => 'services',
		'crm-integrations' => 'crm',
		'pricing'          => 'pricing',
		'about'            => 'about',
	);
	return $map[ $key ] ?? ( 'home' === $key ? 'home' : '' );
}

/**
 * Build and print the JSON-LD graph.
 */
function b4u_output_schema() {
	if ( is_admin() || is_feed() || b4u_seo_plugin_active() ) {
		return;
	}

	$home    = home_url( '/' );
	$contact = b4u_contact();
	$org_id  = $home . '#organization';
	$biz_id  = $home . '#localbusiness';
	$web_id  = $home . '#website';
	$seo     = b4u_current_seo();
	$url     = b4u_canonical_url();

	$graph = array();

	$graph[] = array(
		'@type'              => 'Organization',
		'@id'                => $org_id,
		'name'               => 'Build4U',
		'alternateName'      => 'Build4U.in',
		'url'                => $home,
		'logo'               => array(
			'@type' => 'ImageObject',
			'url'   => BUILD4U_URI . '/assets/img/logo.png',
			'width' => 600,
			'height' => 120,
		),
		'description'        => 'Build4U builds connected digital systems for Indian SMEs: website development, WhatsApp Business Platform, SEO, social media and email marketing, wired to one CRM lead pipeline.',
		'email'              => $contact['email'],
		'telephone'          => $contact['phone_raw'],
		'parentOrganization' => array(
			'@type' => 'Organization',
			'name'  => 'ASRSBot Technology',
		),
		'address'            => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $contact['street'],
			'addressLocality' => $contact['city'],
			'addressRegion'   => $contact['region'],
			'postalCode'      => $contact['postcode'],
			'addressCountry'  => $contact['country'],
		),
		'areaServed'         => array(
			'@type' => 'Country',
			'name'  => 'India',
		),
	);

	$graph[] = array(
		'@type'       => array( 'ProfessionalService', 'LocalBusiness' ),
		'@id'         => $biz_id,
		'name'        => 'Build4U — Digital Services',
		'image'       => BUILD4U_URI . '/assets/img/og-cover.jpg',
		'url'         => $home,
		'telephone'   => $contact['phone_raw'],
		'email'       => $contact['email'],
		'parentOrganization' => array( '@id' => $org_id ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $contact['street'],
			'addressLocality' => $contact['city'],
			'addressRegion'   => $contact['region'],
			'postalCode'      => $contact['postcode'],
			'addressCountry'  => $contact['country'],
		),
		'areaServed'  => array(
			array( '@type' => 'City', 'name' => 'Kanpur' ),
			array( '@type' => 'State', 'name' => 'Uttar Pradesh' ),
			array( '@type' => 'Country', 'name' => 'India' ),
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '10:00',
				'closes'    => '19:00',
			),
		),
		'hasOfferCatalog' => array(
			'@type' => 'OfferCatalog',
			'name'  => 'Build4U services',
			'itemListElement' => array_map(
				static function ( $service ) {
					return array(
						'@type' => 'Offer',
						'itemOffered' => array(
							'@type'       => 'Service',
							'name'        => $service['name'],
							'serviceType' => $service['discipline'],
						),
					);
				},
				array_values( b4u_services() )
			),
		),
	);

	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => $web_id,
		'url'       => $home,
		'name'      => 'Build4U',
		'publisher' => array( '@id' => $org_id ),
		'inLanguage' => 'en-IN',
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => $home . '?s={search_term_string}',
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	$graph[] = array(
		'@type'      => is_singular( 'post' ) ? 'Article' : ( is_page() || is_front_page() ? 'WebPage' : 'CollectionPage' ),
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => $seo['title'] ?? wp_get_document_title(),
		'description'=> $seo['description'] ?? get_bloginfo( 'description' ),
		'isPartOf'   => array( '@id' => $web_id ),
		'inLanguage' => 'en-IN',
	);

	if ( is_singular( 'post' ) ) {
		$graph[ count( $graph ) - 1 ]['headline']        = get_the_title();
		$graph[ count( $graph ) - 1 ]['datePublished']   = get_the_date( DATE_W3C );
		$graph[ count( $graph ) - 1 ]['dateModified']    = get_the_modified_date( DATE_W3C );
		$graph[ count( $graph ) - 1 ]['author']          = array( '@id' => $org_id );
		$graph[ count( $graph ) - 1 ]['publisher']       = array( '@id' => $org_id );
		$graph[ count( $graph ) - 1 ]['mainEntityOfPage']= array( '@id' => $url . '#webpage' );
		if ( has_post_thumbnail() ) {
			$graph[ count( $graph ) - 1 ]['image'] = get_the_post_thumbnail_url( null, 'b4u-wide' );
		}
	}

	$crumbs = b4u_breadcrumb_items();
	if ( count( $crumbs ) > 1 ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => array_map(
				static function ( $crumb, $index ) {
					$item = array(
						'@type'    => 'ListItem',
						'position' => $index + 1,
						'name'     => $crumb['label'],
					);
					if ( ! empty( $crumb['url'] ) ) {
						$item['item'] = $crumb['url'];
					}
					return $item;
				},
				$crumbs,
				array_keys( $crumbs )
			),
		);
	}

	$service_key = b4u_current_service_key();
	if ( $service_key ) {
		$service = b4u_service( $service_key );
		$graph[] = array(
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => $service['name'] . ' — ' . $service['discipline'],
			'serviceType' => $service['discipline'],
			'description' => $service['short'],
			'provider'    => array( '@id' => $biz_id ),
			'areaServed'  => array( '@type' => 'Country', 'name' => 'India' ),
			'url'         => $url,
			'audience'    => array(
				'@type'       => 'BusinessAudience',
				'name'        => 'Indian SMEs, MSMEs and professional firms',
			),
		);
	}

	$faq_context = b4u_current_faq_context();
	if ( $faq_context ) {
		$faqs = b4u_faqs( $faq_context );
		if ( $faqs ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'mainEntity' => array_map(
					static function ( $faq ) {
						return array(
							'@type'          => 'Question',
							'name'           => $faq['q'],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => wp_strip_all_tags( $faq['a'] ),
							),
						);
					},
					$faqs
				),
			);
		}
	}

	$graph = apply_filters( 'b4u_schema_graph', $graph );

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_head', 'b4u_output_schema', 6 );
