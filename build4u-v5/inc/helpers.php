<?php
/**
 * Shared content model and presentational helpers.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Canonical page map. Keys are site paths, values are the installable slugs.
 *
 * @return array<string,string>
 */
function b4u_page_map() {
	return array(
		'home'               => '',
		'services'           => 'services',
		'website4u'          => 'services/website4u',
		'whatsapp4u'         => 'services/whatsapp4u',
		'seo4u'              => 'services/seo4u',
		'smo4u'              => 'services/smo4u',
		'marketing4u'        => 'services/marketing4u',
		'crm-integrations'   => 'crm-integrations',
		'custom-development' => 'custom-development',
		'ecosystem'          => 'ecosystem',
		'technology'         => 'technology',
		'work'               => 'work',
		'pricing'            => 'pricing',
		'about'              => 'about',
		'contact'            => 'contact',
		'blog'               => 'blog',
		'privacy-policy'     => 'privacy-policy',
		'terms'              => 'terms',
		'thank-you'          => 'thank-you',
	);
}

/**
 * URL for a key in the page map. Falls back to the conventional path so links
 * never render empty even before pages are created.
 *
 * @param string $key Page key.
 * @return string
 */
function b4u_page_url( $key ) {
	$map  = b4u_page_map();
	$path = $map[ $key ] ?? $key;
	$page = get_page_by_path( $path );

	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	if ( 'blog' === $key ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $posts_page ) {
			return get_permalink( $posts_page );
		}
	}

	return home_url( '/' . ltrim( $path, '/' ) . ( '' === $path ? '' : '/' ) );
}

/**
 * Current request URL, sanitised for use in a hidden form field.
 *
 * @return string
 */
function b4u_current_url() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
	$path = strtok( $path, '#' );
	return home_url( $path ? $path : '/' );
}

/**
 * Real, verified contact details. Single source of truth for the whole theme.
 *
 * @return array<string,string>
 */
function b4u_contact() {
	return array(
		'email'    => 'support@build4u.in',
		'phone'    => '+91 700 760 7191',
		'phone_raw'=> '+917007607191',
		'address'  => 'MIG-49, Barra-6, Kanpur (UP) 208027 — IN',
		'street'   => 'MIG-49, Barra-6',
		'city'     => 'Kanpur',
		'region'   => 'Uttar Pradesh',
		'postcode' => '208027',
		'country'  => 'IN',
		'owner'    => 'ASRSBot Technology',
	);
}

/**
 * Prefilled WhatsApp deep link.
 *
 * @return string
 */
function b4u_whatsapp_url() {
	return 'https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business.';
}


/**
 * The five services. Copy is authored for this theme; no invented proof.
 *
 * @return array<string,array<string,mixed>>
 */
function b4u_services() {
	return array(
		'website4u'   => array(
			'slug'         => 'website4u',
			'name'         => 'Website4U',
			'discipline'   => 'Website development',
			'icon'         => 'layout',
			'benefit'      => 'Sites that convert enquiries, not just look good.',
			'short'        => 'Fast, mobile-first websites that explain what you do, earn trust and make contacting you the easiest thing on the page.',
			'preview'      => 'A website is the only channel you fully own. We build it around the questions your buyers actually ask, keep it fast on a 4G phone in Kanpur, and wire every enquiry straight into your CRM.',
			'capabilities' => array( 'Conversion-led page architecture', 'Mobile-first, sub-2s load', 'CRM and WhatsApp built in' ),
			'popular'      => false,
		),
		'whatsapp4u'  => array(
			'slug'         => 'whatsapp4u',
			'name'         => 'WhatsApp4U',
			'discipline'   => 'WhatsApp Business Platform',
			'icon'         => 'message',
			'benefit'      => 'Enquiries answered where customers already are.',
			'short'        => 'Official WhatsApp Business Platform setup with CRM-connected conversation history, approved templates and follow-ups that do not depend on memory.',
			'preview'      => 'WhatsApp is where most Indian buyers actually reply. We set up the official Business Platform properly — verified number, approved templates, shared inbox and automation — with every conversation attached to the lead record.',
			'capabilities' => array( 'Official API + number verification', 'Template messages and flows', 'Conversation history in the CRM' ),
			'popular'      => true,
		),
		'seo4u'       => array(
			'slug'         => 'seo4u',
			'name'         => 'SEO4U',
			'discipline'   => 'Search engine optimisation',
			'icon'         => 'search',
			'benefit'      => 'Research-led visibility that compounds.',
			'short'        => 'Query research, technical foundations and planned content that earn rankings over months — never a “page one in 15 days” promise.',
			'preview'      => 'We map the exact searches your buyers use, fix what blocks indexing, then publish in a cadence you can sustain. Results are measured monthly in impressions, rankings and enquiries.',
			'capabilities' => array( 'Query and intent mapping', 'Technical and schema fixes', 'Monthly measurement' ),
			'popular'      => false,
		),
		'smo4u'       => array(
			'slug'         => 'smo4u',
			'name'         => 'SMO4U',
			'discipline'   => 'Social media optimisation',
			'icon'         => 'share',
			'benefit'      => 'Consistent presence without daily effort.',
			'short'        => 'Profiles, planned content and assisted scheduling so posting does not stop the week you get busy. No bots, no fake engagement.',
			'preview'      => 'We set the profile system, content plan and approval flow, then schedule posts through our own queue. Automation is assisted publishing and reporting — never purchased followers or automated engagement.',
			'capabilities' => array( 'Profile and content system', 'Assisted scheduling', 'Engagement reporting' ),
			'popular'      => false,
		),
		'marketing4u' => array(
			'slug'         => 'marketing4u',
			'name'         => 'Marketing4U',
			'discipline'   => 'Email marketing',
			'icon'         => 'mail',
			'benefit'      => 'Nurture that keeps working after hours.',
			'short'        => 'Consent-based lists, segmented newsletters and automated follow-up sequences that sync back to the lead record in your CRM.',
			'preview'      => 'Collected with consent, segmented by intent, sent on a schedule you approve. Every open, click and reply lands on the CRM record so sales knows what happened before the first call.',
			'capabilities' => array( 'Consent-based list building', 'Nurture sequences', 'CRM-synced reporting' ),
			'popular'      => false,
		),
	);
}

/**
 * One service by key.
 *
 * @param string $key Service key.
 * @return array<string,mixed>
 */
function b4u_service( $key ) {
	$services = b4u_services();
	return $services[ $key ] ?? array();
}

/**
 * URL for a service key.
 *
 * @param string $key Service key.
 * @return string
 */
function b4u_service_url( $key ) {
	return b4u_page_url( $key );
}

/**
 * Resolve the current request to a template key.
 *
 * The key drives two things: which page CSS layer loads, and which entry in the
 * page map breadcrumbs and internal links point at. Front page templates
 * assigned through the page editor win, because a page can be renamed.
 *
 * @return string
 */
function b4u_template_key() {
	if ( is_404() ) {
		return '404';
	}
	if ( is_search() ) {
		return 'search';
	}
	if ( is_singular( 'post' ) ) {
		return 'single';
	}
	// A front page without an assigned template is always the homepage layer,
	// whatever the page slug happens to be.
	if ( is_front_page() && ! is_page_template() ) {
		return 'home';
	}
	if ( is_home() ) {
		return 'blog';
	}
	if ( is_archive() && ! is_post_type_archive( 'page' ) ) {
		return 'archive';
	}

	if ( is_singular() ) {
		$slug = get_page_template_slug( get_queried_object_id() );
		if ( $slug ) {
			$key = basename( (string) $slug, '.php' );
			if ( $key ) {
				return $key;
			}
		}
	}

	if ( is_page() ) {
		$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
		return $slug ? $slug : 'default';
	}

	return 'default';
}

/**
 * Inline SVG symbol sprite — one request-free sprite, printed once.
 */
function b4u_sprite() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	$icons = array(
		'arrow-right'  => '<path d="M4 12h15m0 0-5.5-5.5M19 12l-5.5 5.5"/>',
		'arrow-up-right' => '<path d="M7 17 17 7M9 7h8v8"/>',
		'chevron-down' => '<path d="m6 9.5 6 6 6-6"/>',
		'chevron-right'=> '<path d="m9.5 6 6 6-6 6"/>',
		'chevron-left' => '<path d="m14.5 6-6 6 6 6"/>',
		'check'        => '<path d="m4.5 12.5 5 5 10-11"/>',
		'close'        => '<path d="M6 6l12 12M18 6 6 18"/>',
		'menu'         => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'plus'         => '<path d="M12 5v14M5 12h14"/>',
		'minus'        => '<path d="M5 12h14"/>',
		'phone'        => '<path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A17.5 17.5 0 0 1 4.5 5.7 2 2 0 0 1 6.5 3.5Z"/>',
		'mail'         => '<path d="M3.5 6.5h17v11h-17z"/><path d="m3.5 7.5 8.5 6 8.5-6"/>',
		'message'      => '<path d="M20 12a7.5 7.5 0 0 1-7.5 7.5H9L4.5 22v-4.6A7.5 7.5 0 0 1 12 4.5 7.5 7.5 0 0 1 20 12Z"/>',
		'pin'          => '<path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'layout'       => '<path d="M3.5 5.5h17v13h-17z"/><path d="M3.5 9.5h17M9.5 9.5v9"/>',
		'search'       => '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/>',
		'share'        => '<circle cx="6" cy="12" r="2.6"/><circle cx="17.5" cy="6" r="2.6"/><circle cx="17.5" cy="18" r="2.6"/><path d="m8.4 10.8 6.8-3.4M8.4 13.2l6.8 3.4"/>',
		'chart'        => '<path d="M4 20V4m0 16h16"/><path d="M8 16v-4M12.5 16V8M17 16v-6"/>',
		'shield'       => '<path d="M12 3.5 5 6v6c0 4 3 7 7 8.5 4-1.5 7-4.5 7-8.5V6Z"/><path d="m9 12 2 2 4-4"/>',
		'gauge'        => '<path d="M4 18a9 9 0 1 1 16 0"/><path d="m12 14 4-4"/><circle cx="12" cy="14.5" r="1.5"/>',
		'layers'       => '<path d="m12 3.5 8.5 4.5-8.5 4.5L3.5 8Z"/><path d="m4 12.5 8 4.2 8-4.2M4 16.6l8 4.2 8-4.2"/>',
		'code'         => '<path d="m8.5 8.5-4 3.5 4 3.5M15.5 8.5l4 3.5-4 3.5M13.5 5l-3 14"/>',
		'users'        => '<circle cx="9" cy="9" r="3.2"/><path d="M3.5 19.5a5.5 5.5 0 0 1 11 0M16 6.4a3.2 3.2 0 0 1 0 6.2M17.5 14.6a5.5 5.5 0 0 1 3 4.9"/>',
		'calendar'     => '<path d="M4 6.5h16v14H4z"/><path d="M4 10.5h16M8.5 3.5v4M15.5 3.5v4"/>',
		'clock'        => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'cart'         => '<path d="M3.5 4.5h2.2l2.4 11h9.6l2.3-8H7"/><circle cx="9.5" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/>',
		'card'         => '<path d="M3.5 6.5h17v11h-17z"/><path d="M3.5 10.5h17M7 14.5h4"/>',
		'puzzle'       => '<path d="M10 4.5h4v2a2 2 0 1 0 4 0v-2h2.5v5h-2a2 2 0 1 0 0 4h2v5H15v-2a2 2 0 1 0-4 0v2H6.5v-5h2a2 2 0 1 0 0-4h-2v-5H10Z"/>',
		'bolt'         => '<path d="M13.5 3 6 13.5h5L10.5 21 18 10.5h-5Z"/>',
		'sparkles'     => '<path d="m12 4 1.8 4.7L18.5 10l-4.7 1.8L12 16.5l-1.8-4.7L5.5 10l4.7-1.3Z"/><path d="M18 15.5 19 18l2.5 1-2.5 1-1 2.5-1-2.5L14.5 19l2.5-1Z"/>',
		'database'     => '<ellipse cx="12" cy="6" rx="7.5" ry="2.8"/><path d="M4.5 6v12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8V6"/><path d="M4.5 12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8"/>',
		'filter'       => '<path d="M4 5.5h16l-6 7v6l-4 2v-8Z"/>',
		'download'     => '<path d="M12 4v10m0 0 4-4m-4 4-4-4M4.5 18.5h15"/>',
		'external'     => '<path d="M14 4.5h5.5V10M19 5l-7 7"/><path d="M18 14v4.5a1 1 0 0 1-1 1H5.5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1H10"/>',
		'info'         => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5M12 8h.01"/>',
		'quote'        => '<path d="M9 6.5C6 8 4.5 10.5 4.5 14v3.5H10V12H7c0-2 1-3.5 3-4.5ZM19.5 6.5c-3 1.5-4.5 4-4.5 7.5v3.5H21V12h-3c0-2 1-3.5 3-4.5Z"/>',
		'lock'         => '<rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
		'refresh'      => '<path d="M20 12a8 8 0 1 1-2.4-5.7"/><path d="M20 4.5V10h-5.3"/>',
		'grid'         => '<path d="M4 4h6.5v6.5H4zM13.5 4H20v6.5h-6.5zM4 13.5h6.5V20H4zM13.5 13.5H20V20h-6.5z"/>',
		'globe'        => '<circle cx="12" cy="12" r="8.5"/><path d="M3.5 12h17M12 3.5c2.5 2.5 3.7 5.5 3.7 8.5S14.5 18 12 20.5C9.5 18 8.3 15 8.3 12S9.5 6 12 3.5Z"/>',
	);

	echo '<svg class="b4u-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">';
	foreach ( $icons as $name => $path ) {
		printf(
			'<symbol id="i-%1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">%2$s</symbol>',
			esc_attr( $name ),
			$path // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- authored static SVG paths.
		);
	}
	echo '</svg>';
}

/**
 * Inline icon from the sprite.
 *
 * @param string $name  Icon name.
 * @param string $class Extra classes.
 * @param string $label Accessible label; empty = decorative.
 * @return string
 */
function b4u_icon( $name, $class = '', $label = '' ) {
	$classes = trim( 'icon ' . $class );
	$aria    = $label ? 'role="img" aria-label="' . esc_attr( $label ) . '"' : 'aria-hidden="true" focusable="false"';
	return sprintf(
		'<svg class="%1$s" %2$s><use href="#i-%3$s"></use></svg>',
		esc_attr( $classes ),
		$aria,
		esc_attr( $name )
	);
}

/**
 * Button/link. Primary and secondary pairs share height by design.
 *
 * @param string $label   Label.
 * @param string $url     Destination.
 * @param string $variant primary|secondary|ghost|light.
 * @param array  $args    icon, external, class, attrs, download.
 * @return string
 */
function b4u_button( $label, $url, $variant = 'primary', $args = array() ) {
	$args = wp_parse_args( $args, array(
		'icon'     => '',
		'external' => false,
		'class'    => '',
		'attrs'    => '',
		'id'       => '',
	) );

	$classes = trim( 'btn btn--' . $variant . ' ' . $args['class'] );
	$rel     = $args['external'] ? ' target="_blank" rel="noopener noreferrer"' : '';
	$id      = $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : '';

	return sprintf(
		'<a class="%1$s" href="%2$s"%3$s%4$s%5$s>%6$s%7$s</a>',
		esc_attr( $classes ),
		esc_url( $url ),
		$rel,
		$id,
		$args['attrs'] ? ' ' . $args['attrs'] : '', // phpcs:ignore WordPress.Security.EscapeOutputOutputNotEscaped -- authored attribute strings.
		'<span class="btn__label">' . esc_html( $label ) . '</span>',
		$args['icon'] ? b4u_icon( $args['icon'], 'btn__icon' ) : ''
	);
}



/**
 * Lead form markup. Posts to the REST endpoint with a graceful fallback.
 *
 * @param array $args Form arguments.
 */
function b4u_lead_form( $args = array() ) {
	$args = wp_parse_args( $args, array(
		'context'  => 'contact',
		'title'    => 'Start the conversation',
		'lead'     => 'Tell us what is happening. We reply within one business day.',
		'compact'  => false,
		'service'  => '',
	) );

	$services = b4u_services();
	?>
	<form class="lead-form<?php echo $args['compact'] ? ' lead-form--compact' : ''; ?>"
		action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
		method="post"
		data-lead-form
		data-context="<?php echo esc_attr( $args['context'] ); ?>"
		novalidate>
		<input type="hidden" name="action" value="b4u_lead_fallback">
		<input type="hidden" name="form_context" value="<?php echo esc_attr( $args['context'] ); ?>">
		<input type="hidden" name="page_url" value="<?php echo esc_url( b4u_current_url() ); ?>">
		<?php wp_nonce_field( 'b4u_lead_fallback', 'b4u_lead_nonce' ); ?>
		<div class="lead-form__hp" aria-hidden="true">
			<label for="b4u-company-url-<?php echo esc_attr( $args['context'] ); ?>">Company website</label>
			<input type="text" id="b4u-company-url-<?php echo esc_attr( $args['context'] ); ?>" name="company_url" tabindex="-1" autocomplete="off">
		</div>
		<input type="hidden" name="form_started_at" value="<?php echo esc_attr( (string) time() ); ?>" data-form-started>

		<?php if ( $args['title'] ) : ?>
			<div class="lead-form__head">
				<h2 class="lead-form__title"><?php echo esc_html( $args['title'] ); ?></h2>
				<p class="lead-form__lead"><?php echo esc_html( $args['lead'] ); ?></p>
			</div>
		<?php endif; ?>

		<div class="lead-form__grid">
			<div class="field">
				<label for="b4u-name-<?php echo esc_attr( $args['context'] ); ?>">Your name <span aria-hidden="true">*</span></label>
				<input type="text" id="b4u-name-<?php echo esc_attr( $args['context'] ); ?>" name="name" autocomplete="name" required aria-describedby="b4u-name-error-<?php echo esc_attr( $args['context'] ); ?>">
				<p class="field__error" id="b4u-name-error-<?php echo esc_attr( $args['context'] ); ?>" data-error-for="name" hidden></p>
			</div>
			<div class="field">
				<label for="b4u-company-<?php echo esc_attr( $args['context'] ); ?>">Business name</label>
				<input type="text" id="b4u-company-<?php echo esc_attr( $args['context'] ); ?>" name="company" autocomplete="organization">
			</div>
			<div class="field">
				<label for="b4u-email-<?php echo esc_attr( $args['context'] ); ?>">Email <span aria-hidden="true">*</span></label>
				<input type="email" id="b4u-email-<?php echo esc_attr( $args['context'] ); ?>" name="email" autocomplete="email" required aria-describedby="b4u-email-error-<?php echo esc_attr( $args['context'] ); ?>">
				<p class="field__error" id="b4u-email-error-<?php echo esc_attr( $args['context'] ); ?>" data-error-for="email" hidden></p>
			</div>
			<div class="field">
				<label for="b4u-phone-<?php echo esc_attr( $args['context'] ); ?>">Phone / WhatsApp <span aria-hidden="true">*</span></label>
				<input type="tel" id="b4u-phone-<?php echo esc_attr( $args['context'] ); ?>" name="phone" inputmode="tel" autocomplete="tel" required aria-describedby="b4u-phone-error-<?php echo esc_attr( $args['context'] ); ?>">
				<p class="field__error" id="b4u-phone-error-<?php echo esc_attr( $args['context'] ); ?>" data-error-for="phone" hidden></p>
			</div>
			<div class="field">
				<label for="b4u-website-<?php echo esc_attr( $args['context'] ); ?>">Current website</label>
				<input type="url" id="b4u-website-<?php echo esc_attr( $args['context'] ); ?>" name="website" autocomplete="url" placeholder="https://">
			</div>
			<div class="field">
				<label for="b4u-service-<?php echo esc_attr( $args['context'] ); ?>">What do you need?</label>
				<select id="b4u-service-<?php echo esc_attr( $args['context'] ); ?>" name="service">
					<option value="">Not sure yet</option>
					<?php foreach ( $services as $key => $service ) : ?>
						<option value="<?php echo esc_attr( $service['name'] ); ?>"<?php selected( $args['service'], $service['name'] ); ?>><?php echo esc_html( $service['name'] . ' — ' . $service['discipline'] ); ?></option>
					<?php endforeach; ?>
					<option value="CRM integration">CRM integration</option>
					<option value="Custom development">Custom development</option>
				</select>
			</div>
			<div class="field field--full">
				<label for="b4u-message-<?php echo esc_attr( $args['context'] ); ?>">What is happening right now?</label>
				<textarea id="b4u-message-<?php echo esc_attr( $args['context'] ); ?>" name="message" rows="4" placeholder="A sentence or two is plenty — slow site, leads not followed up, no visibility on search…"></textarea>
			</div>
			<fieldset class="field field--full field--choice">
				<legend>Preferred reply</legend>
				<div class="choice-row">
					<label class="choice"><input type="radio" name="preference" value="Email" checked> <span>Email</span></label>
					<label class="choice"><input type="radio" name="preference" value="Call"> <span>Phone call</span></label>
					<label class="choice"><input type="radio" name="preference" value="WhatsApp"> <span>WhatsApp</span></label>
				</div>
			</fieldset>
			<div class="field field--full field--consent">
				<label class="choice choice--consent">
					<input type="checkbox" name="consent" value="1" required aria-describedby="b4u-consent-error-<?php echo esc_attr( $args['context'] ); ?>">
					<span>I agree to be contacted about my enquiry and accept the <a href="<?php echo esc_url( b4u_page_url( 'privacy-policy' ) ); ?>">privacy policy</a>.</span>
				</label>
				<p class="field__error" id="b4u-consent-error-<?php echo esc_attr( $args['context'] ); ?>" data-error-for="consent" hidden></p>
			</div>
		</div>

		<div class="lead-form__footer">
			<button class="btn btn--primary btn--lg" type="submit" data-submit>
				<span class="btn__label"><?php esc_html_e( 'Send enquiry', 'build4u' ); ?></span>
				<?php echo b4u_icon( 'arrow-right', 'btn__icon' ); ?>
				<span class="btn__spinner" aria-hidden="true"></span>
			</button>
			<p class="lead-form__alt">Prefer WhatsApp? <a href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">Message us directly</a>.</p>
		</div>

		<div class="form-status" data-form-status role="status" aria-live="polite"></div>
	</form>
	<?php
}


/**
 * Breadcrumb trail as data, used by the schema graph.
 *
 * @return array<int,array{label:string,url:string}>
 */
function b4u_breadcrumb_items() {
	$items = array(
		array(
			'label' => __( 'Home', 'build4u' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return $items;
	}

	if ( is_singular() ) {
		$ancestors = array_reverse( get_post_ancestors( get_queried_object_id() ) );
		foreach ( $ancestors as $ancestor ) {
			$items[] = array(
				'label' => get_the_title( $ancestor ),
				'url'   => (string) get_permalink( $ancestor ),
			);
		}
		$items[] = array(
			'label' => get_the_title(),
			'url'   => (string) get_permalink(),
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
	}

	return $items;
}
