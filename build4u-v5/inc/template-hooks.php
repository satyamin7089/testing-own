<?php
/**
 * Form handling, no-JS fallbacks and small template niceties.
 *
 * The REST lead endpoint lives in the companion plugin (build4u-core). This
 * file keeps a working non-JavaScript path so a submission never disappears.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitise the submitted lead payload.
 *
 * @return array<string,mixed>
 */
function b4u_collect_lead_payload() {
	$post = wp_unslash( $_POST );

	return array(
		'name'        => sanitize_text_field( $post['name'] ?? '' ),
		'company'     => sanitize_text_field( $post['company'] ?? '' ),
		'email'       => sanitize_email( $post['email'] ?? '' ),
		'phone'       => sanitize_text_field( $post['phone'] ?? '' ),
		'website'     => esc_url_raw( $post['website'] ?? '' ),
		'service'     => sanitize_text_field( $post['service'] ?? '' ),
		'message'     => sanitize_textarea_field( $post['message'] ?? '' ),
		'preference'  => sanitize_text_field( $post['preference'] ?? 'Email' ),
		'page_url'    => esc_url_raw( $post['page_url'] ?? '' ),
		'context'     => sanitize_key( $post['form_context'] ?? 'contact' ),
		'consent'     => ! empty( $post['consent'] ),
		'consent_at'  => current_time( 'mysql', true ),
		'source'      => 'website',
		'referrer'    => esc_url_raw( wp_get_referer() ?: '' ),
		'utm'         => array(
			'source'   => sanitize_text_field( $post['utm_source'] ?? '' ),
			'medium'   => sanitize_text_field( $post['utm_medium'] ?? '' ),
			'campaign' => sanitize_text_field( $post['utm_campaign'] ?? '' ),
			'term'     => sanitize_text_field( $post['utm_term'] ?? '' ),
			'content'  => sanitize_text_field( $post['utm_content'] ?? '' ),
		),
		'gclid'       => sanitize_text_field( $post['gclid'] ?? '' ),
		'submitted_at'=> current_time( 'mysql', true ),
	);
}

/**
 * Basic validation shared by the fallback and the REST endpoint.
 *
 * @param array $payload Lead payload.
 * @return array<int,string> Error messages.
 */
function b4u_validate_lead( $payload ) {
	$errors = array();

	if ( '' === $payload['name'] ) {
		$errors[] = __( 'Please tell us your name.', 'build4u' );
	}
	if ( ! is_email( $payload['email'] ) ) {
		$errors[] = __( 'Please provide a valid email address.', 'build4u' );
	}
	if ( strlen( preg_replace( '/\D/', '', $payload['phone'] ) ) < 8 ) {
		$errors[] = __( 'Please provide a phone number we can reach you on.', 'build4u' );
	}
	if ( empty( $payload['consent'] ) ) {
		$errors[] = __( 'Please accept the privacy terms so we can reply.', 'build4u' );
	}

	return $errors;
}

/**
 * Rate limit by IP for the non-JavaScript path.
 *
 * @return bool True when the request should be blocked.
 */
function b4u_rate_limited() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'b4u_rate_' . md5( $ip );
	$hits = (int) get_transient( $key );

	if ( $hits >= 5 ) {
		return true;
	}

	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );
	return false;
}

/**
 * Handle the non-JavaScript form post.
 */
function b4u_handle_lead_fallback() {
	$redirect = b4u_page_url( 'thank-you' );

	if ( ! isset( $_POST['b4u_lead_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b4u_lead_nonce'] ) ), 'b4u_lead_fallback' ) ) {
		wp_safe_redirect( add_query_arg( 'status', 'error', $redirect ) );
		exit;
	}

	$payload = b4u_collect_lead_payload();

	// Honeypot: bots fill the hidden field.
	if ( ! empty( $_POST['company_url'] ) ) {
		wp_safe_redirect( $redirect );
		exit;
	}

	// Time trap: humans take longer than two seconds.
	$started = isset( $_POST['form_started_at'] ) ? (int) $_POST['form_started_at'] : 0;
	if ( $started && ( time() - $started ) < 2 ) {
		wp_safe_redirect( add_query_arg( 'status', 'error', $redirect ) );
		exit;
	}

	if ( b4u_rate_limited() ) {
		wp_safe_redirect( add_query_arg( 'status', 'rate', $redirect ) );
		exit;
	}

	$errors = b4u_validate_lead( $payload );
	if ( $errors ) {
		wp_safe_redirect( add_query_arg( 'status', 'invalid', $redirect ) );
		exit;
	}

	// The plugin owns delivery and queueing when present.
	if ( function_exists( 'b4u_core_capture_lead' ) ) {
		$result = b4u_core_capture_lead( $payload );
		$status = ( ! empty( $result['queued'] ) && empty( $result['delivered'] ) ) ? 'queued' : 'sent';
		wp_safe_redirect( add_query_arg( 'status', $status, $redirect ) );
		exit;
	}

	// Fallback: store locally and email the team so nothing is lost.
	$stored   = get_option( 'b4u_lead_fallback_queue', array() );
	$stored[] = $payload;
	update_option( 'b4u_lead_fallback_queue', array_slice( $stored, -200 ), false );

	$body = sprintf(
		"New enquiry from %s\n\nName: %s\nBusiness: %s\nEmail: %s\nPhone: %s\nWebsite: %s\nService: %s\nPreferred contact: %s\nPage: %s\n\nMessage:\n%s\n",
		home_url( '/' ),
		$payload['name'],
		$payload['company'],
		$payload['email'],
		$payload['phone'],
		$payload['website'],
		$payload['service'],
		$payload['preference'],
		$payload['page_url'],
		$payload['message']
	);

	wp_mail(
		'support@build4u.in',
		sprintf( '[Build4U] New enquiry — %s', $payload['name'] ),
		$body,
		array( 'Reply-To: ' . $payload['email'] )
	);

	wp_safe_redirect( add_query_arg( 'status', 'sent', $redirect ) );
	exit;
}
add_action( 'admin_post_b4u_lead_fallback', 'b4u_handle_lead_fallback' );
add_action( 'admin_post_nopriv_b4u_lead_fallback', 'b4u_handle_lead_fallback' );

/**
 * Empty searches go home instead of rendering a useless results page.
 */
function b4u_redirect_empty_search() {
	if ( is_search() && ! get_search_query() ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'b4u_redirect_empty_search' );

/**
 * Add a body class when the companion plugin is missing so the admin notice
 * and any fallback styling can respond.
 */
function b4u_plugin_notice() {
	if ( b4u_core_active() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
		esc_html__( 'Build4U:', 'build4u' ),
		esc_html__( 'Install and activate the Build4U Core plugin to enable the CRM lead API, queue and retry, custom post types and demo content. Forms still work without it via email fallback.', 'build4u' )
	);
}
add_action( 'admin_notices', 'b4u_plugin_notice' );

/**
 * Excerpts for pages in search results read better without the block markup.
 *
 * @param string $excerpt Excerpt.
 * @return string
 */
function b4u_clean_excerpt( $excerpt ) {
	return wp_strip_all_tags( $excerpt );
}
add_filter( 'get_the_excerpt', 'b4u_clean_excerpt', 5 );

/**
 * Give the lead form's fallback redirect a readable status.
 *
 * @return string
 */
function b4u_thank_you_status() {
	$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'sent';
	$map    = array(
		'sent'    => array( 'ok', __( 'Your enquiry is with us.', 'build4u' ) ),
		'queued'  => array( 'ok', __( 'Your enquiry is saved and will be delivered automatically.', 'build4u' ) ),
		'invalid' => array( 'error', __( 'Some details were missing or invalid. Please try again.', 'build4u' ) ),
		'rate'    => array( 'error', __( 'That is a lot of submissions in one hour. Please WhatsApp us instead.', 'build4u' ) ),
		'error'   => array( 'error', __( 'We could not process that submission. Please try again or WhatsApp us.', 'build4u' ) ),
	);
	return $map[ $status ] ?? $map['sent'];
}
