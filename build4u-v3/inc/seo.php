<?php
defined( 'ABSPATH' ) || exit;
function b4v3_seo_key() {
	if ( is_front_page() ) { return 'home'; }
	if ( is_page() ) {
		$template = get_page_template_slug(); $key = str_replace( array( 'templates/', '.php' ), '', (string) $template );
		if ( isset( b4v3_pages()[ $key ] ) ) { return $key; }
		$path = get_page_uri( get_queried_object_id() ); $path = is_string( $path ) ? trim( $path, '/' ) : '';
		if ( 0 === strpos( $path, 'services/' ) ) { $path = substr( $path, 9 ); }
		return isset( b4v3_pages()[ $path ] ) ? $path : 'default';
	}
	if ( is_404() ) { return '404'; } if ( is_search() ) { return 'search'; } if ( is_singular() ) { return 'single'; } return 'archive';
}
function b4v3_seo_defaults() {
	return array(
		'home' => array( 'Build4U | Websites, WhatsApp, SEO and Digital Marketing', 'Build4U brings websites, WhatsApp, search, social media and marketing together for growing businesses in India.' ),
		'services' => array( 'Website, WhatsApp, SEO and Marketing Services | Build4U', 'Explore Build4U website development, WhatsApp Business Platform, SEO, social media and marketing services.' ),
		'website4u' => array( 'Website Design and WordPress Development | Build4U', 'Custom WordPress websites, clear customer journeys, enquiry forms and focused digital integrations from Build4U.' ),
		'whatsapp4u' => array( 'WhatsApp Business Platform Services | Build4U', 'Plan WhatsApp Business Platform onboarding, customer journeys and team hand-offs with Build4U.' ),
		'seo4u' => array( 'Research-led SEO Services | Build4U', 'Build search visibility with research, useful content and technical foundations. No ranking guarantees.' ),
		'smo4u' => array( 'Social Media Optimisation | Build4U', 'Build a consistent social presence with profile direction, content pillars and a practical publishing rhythm.' ),
		'marketing4u' => array( 'Marketing and Email Campaigns | Build4U', 'Plan connected digital campaigns and thoughtful email journeys around your customers and business.' ),
		'solutions' => array( 'Connected Digital Solutions | Build4U', 'Connect the parts of your digital customer journey that matter, from discovery through to useful follow-up.' ),
		'case-studies' => array( 'Case Studies and Project Work | Build4U', 'Build4U shares project stories only when details are verified and publication is approved.' ),
		'pricing' => array( 'Pricing and Project Quotes | Build4U', 'Get a transparent, scope-based quote for Build4U website, search, social and marketing services.' ),
		'resources' => array( 'Digital Presence Checklist and Resources | Build4U', 'Use a practical digital presence checklist and useful questions to guide your next business decision.' ),
		'about' => array( 'About Build4U | Digital Studio in Kanpur', 'Build4U is owned by ASRSBot Technology and based in Kanpur, Uttar Pradesh.' ),
		'contact' => array( 'Contact Build4U | Start a Conversation', 'Contact Build4U by form, email, phone or WhatsApp to discuss a practical next step for your business.' ),
		'privacy-policy' => array( 'Privacy Policy | Build4U', 'Read how Build4U handles enquiry information, consent and CRM delivery.' ),
		'terms' => array( 'Terms and Conditions | Build4U', 'Review the terms that apply when you use the Build4U website or request services.' ),
	);
}
function b4v3_seo_plugin_active() { return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || class_exists( 'SEOPress\\SEOPress' ); }
function b4v3_filter_document_title( $title ) {
	if ( is_admin() || b4v3_seo_plugin_active() ) { return $title; }
	$id = get_queried_object_id(); $custom = $id ? get_post_meta( $id, '_b4v3_seo_title', true ) : ''; if ( $custom ) { return $custom; }
	$key = b4v3_seo_key(); $defaults = b4v3_seo_defaults(); return isset( $defaults[ $key ][0] ) ? $defaults[ $key ][0] : $title;
}
add_filter( 'pre_get_document_title', 'b4v3_filter_document_title', 20 );
function b4v3_meta_description() {
	$id = get_queried_object_id(); $custom = $id ? get_post_meta( $id, '_b4v3_meta_description', true ) : ''; if ( $custom ) { return $custom; }
	if ( $id && is_singular() ) { $excerpt = get_the_excerpt( $id ); if ( $excerpt ) { return wp_trim_words( wp_strip_all_tags( $excerpt ), 30, '' ); } }
	$key = b4v3_seo_key(); $defaults = b4v3_seo_defaults(); return isset( $defaults[ $key ][1] ) ? $defaults[ $key ][1] : 'Build4U helps businesses connect websites, customer conversations and digital marketing.';
}
function b4v3_output_meta() {
	if ( is_admin() || is_feed() || b4v3_seo_plugin_active() ) { return; }
	$title = wp_get_document_title(); $description = b4v3_meta_description(); $canonical = is_singular() ? get_permalink( get_queried_object_id() ) : ( is_front_page() ? home_url( '/' ) : '' ); if ( is_search() || is_404() ) { $canonical = ''; }
	?><meta name="theme-color" content="#171816"><meta name="description" content="<?php echo esc_attr( $description ); ?>"><meta property="og:type" content="<?php echo is_singular( 'post' ) ? 'article' : 'website'; ?>"><meta property="og:site_name" content="Build4U"><meta property="og:title" content="<?php echo esc_attr( $title ); ?>"><meta property="og:description" content="<?php echo esc_attr( $description ); ?>"><meta property="og:locale" content="en_IN"><meta name="twitter:card" content="summary"><meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>"><meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>"><?php if ( $canonical ) : ?><link rel="canonical" href="<?php echo esc_url( $canonical ); ?>"><?php endif;
	$organization = array( '@type' => 'ProfessionalService', '@id' => home_url( '/#organization' ), 'name' => 'Build4U', 'url' => home_url( '/' ), 'email' => 'support@build4u.in', 'telephone' => '+91 7007607191', 'description' => 'Website development, WhatsApp, search and digital marketing for businesses.', 'areaServed' => array( 'IN' ), 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => 'MIG-49, Barra-6', 'addressLocality' => 'Kanpur', 'addressRegion' => 'Uttar Pradesh', 'postalCode' => '208027', 'addressCountry' => 'IN' ) );
	$graph = array( $organization, array( '@type' => 'WebSite', '@id' => home_url( '/#website' ), 'url' => home_url( '/' ), 'name' => 'Build4U', 'publisher' => array( '@id' => home_url( '/#organization' ) ), 'inLanguage' => 'en-IN' ) );
	$service_names = array( 'website4u' => 'Website design and WordPress development', 'whatsapp4u' => 'WhatsApp Business Platform planning', 'seo4u' => 'Search engine optimisation', 'smo4u' => 'Social media optimisation', 'marketing4u' => 'Digital and email marketing' ); $key = b4v3_seo_key();
	if ( isset( $service_names[ $key ] ) ) { $graph[] = array( '@type' => 'Service', 'name' => 'Build4U ' . $service_names[ $key ], 'serviceType' => $service_names[ $key ], 'provider' => array( '@id' => home_url( '/#organization' ) ), 'areaServed' => 'IN', 'url' => is_singular() ? get_permalink( get_queried_object_id() ) : home_url( '/' ) ); }
	$schema = array( '@context' => 'https://schema.org', '@graph' => $graph ); ?><script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script><?php
}
add_action( 'wp_head', 'b4v3_output_meta', 2 );
function b4v3_add_seo_meta_box() { foreach ( array( 'page', 'post' ) as $screen ) { add_meta_box( 'b4v3-seo-fields', 'Build4U V3 Search Preview', 'b4v3_render_seo_meta_box', $screen, 'normal', 'high' ); } }
add_action( 'add_meta_boxes', 'b4v3_add_seo_meta_box' );
function b4v3_render_seo_meta_box( $post ) {
	wp_nonce_field( 'b4v3_save_seo_fields', 'b4v3_seo_nonce' ); $title = get_post_meta( $post->ID, '_b4v3_seo_title', true ); $description = get_post_meta( $post->ID, '_b4v3_meta_description', true );
	?><p><label for="b4v3-seo-title">SEO title</label><input id="b4v3-seo-title" name="b4v3_seo_title" type="text" value="<?php echo esc_attr( $title ); ?>" class="widefat" maxlength="70"></p><p><label for="b4v3-seo-description">Meta description</label><textarea id="b4v3-seo-description" name="b4v3_meta_description" class="widefat" rows="3" maxlength="180"><?php echo esc_textarea( $description ); ?></textarea></p><p>Leave a field blank to use the V3 page default or post excerpt.</p><?php
}
function b4v3_save_seo_fields( $post_id ) {
	if ( ! isset( $_POST['b4v3_seo_nonce'] ) || ! is_string( $_POST['b4v3_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b4v3_seo_nonce'] ) ), 'b4v3_save_seo_fields' ) ) { return; }
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$fields = array( 'b4v3_seo_title' => array( '_b4v3_seo_title', 'sanitize_text_field', 70 ), 'b4v3_meta_description' => array( '_b4v3_meta_description', 'sanitize_textarea_field', 180 ) );
	foreach ( $fields as $input => $meta ) { if ( ! isset( $_POST[ $input ] ) || ! is_string( $_POST[ $input ] ) ) { continue; } $value = call_user_func( $meta[1], wp_unslash( $_POST[ $input ] ) ); $value = function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $meta[2], 'UTF-8' ) : substr( $value, 0, $meta[2] ); if ( '' === $value ) { delete_post_meta( $post_id, $meta[0] ); } else { update_post_meta( $post_id, $meta[0], $value ); } }
}
add_action( 'save_post', 'b4v3_save_seo_fields' );
