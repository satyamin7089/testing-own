<?php

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_b4v4_submit_lead', 'b4v4_handle_lead_submission' );
add_action( 'admin_post_b4v4_submit_lead', 'b4v4_handle_lead_submission' );

function b4v4_lead_redirect( $status, $fallback = '' ) {
	$target = isset( $_POST['redirect_to'] ) && is_string( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	if ( ! $target ) {
		$target = $fallback ? $fallback : home_url( '/contact/' );
	}
	$target = wp_validate_redirect( $target, home_url( '/contact/' ) );
	$target = remove_query_arg( 'lead_status', $target );
	wp_safe_redirect( add_query_arg( 'lead_status', $status, $target ) );
	exit;
}

function b4v4_form_value( $key ) {
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
}

function b4v4_limit_lead_value( $value, $limit ) {
	return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $limit, 'UTF-8' ) : substr( $value, 0, $limit );
}

function b4v4_lead_rate_limited() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'b4v4_rate_' . hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) );
	$count = (int) get_transient( $key );

	if ( $count >= 5 ) {
		return true;
	}

	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );
	return false;
}

function b4v4_send_lead_to_crm( $lead ) {
	$settings = get_option( 'b4v4_crm_settings', array() );
	$endpoint = isset( $settings['webhook_url'] ) ? esc_url_raw( $settings['webhook_url'] ) : '';
	$token = isset( $settings['bearer_token'] ) ? (string) $settings['bearer_token'] : '';

	if ( ! $endpoint ) {
		return false;
	}

	$payload = array(
		'event'        => 'lead.created',
		'source'       => 'Build4U WordPress website',
		'submitted_at' => gmdate( 'c' ),
		'lead'         => $lead,
	);
	$body = wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	$headers = array(
		'Content-Type'       => 'application/json; charset=utf-8',
		'Accept'             => 'application/json',
	);
	if ( $token ) {
		$headers['Authorization'] = 'Bearer ' . $token;
		$headers['X-Build4U-Signature'] = hash_hmac( 'sha256', $body, $token );
	}

	$response = wp_remote_post(
		$endpoint,
		array(
			'timeout'             => 12,
			'redirection'         => 0,
			'blocking'            => true,
			'sslverify'           => true,
			'limit_response_size' => 1024,
			'headers'             => $headers,
			'body'                => $body,
		)
	);

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$status = (int) wp_remote_retrieve_response_code( $response );
	return $status >= 200 && $status < 300;
}

function b4v4_email_lead_fallback( $lead ) {
	$recipient = sanitize_email( get_option( 'admin_email' ) );
	if ( ! $recipient ) {
		return false;
	}

	$subject = 'New Build4U website enquiry';
	$lines = array(
		'Name: ' . $lead['name'],
		'Business: ' . $lead['business'],
		'Email: ' . $lead['email'],
		'Phone: ' . $lead['phone'],
		'Service: ' . $lead['service'],
		'Form context: ' . $lead['form_context'],
		'Preferred reply: ' . $lead['preference'],
		'Source page: ' . $lead['page'],
		'Enquiry: ' . $lead['message'],
	);

	return wp_mail( $recipient, $subject, implode( "\n", $lines ), array( 'Reply-To: ' . $lead['email'] ) );
}

function b4v4_handle_lead_submission() {
	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		b4v4_lead_redirect( 'error' );
	}

	$nonce = isset( $_POST['b4v4_nonce'] ) && is_string( $_POST['b4v4_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['b4v4_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'b4v4_submit_lead' ) ) {
		b4v4_lead_redirect( 'error' );
	}

	$trap = b4v4_form_value( 'company_url' );
	if ( $trap ) {
		b4v4_lead_redirect( 'success' );
	}

	$started_value = isset( $_POST['form_started_at'] ) && is_scalar( $_POST['form_started_at'] ) ? wp_unslash( $_POST['form_started_at'] ) : 0;
	$started = absint( $started_value );
	if ( ! $started || time() - $started < 2 || time() - $started > DAY_IN_SECONDS || b4v4_lead_rate_limited() ) {
		b4v4_lead_redirect( 'error' );
	}

	$name = b4v4_limit_lead_value( b4v4_form_value( 'name' ), 120 );
	$business = b4v4_limit_lead_value( b4v4_form_value( 'business' ), 160 );
	$email = b4v4_limit_lead_value( sanitize_email( b4v4_form_value( 'email' ) ), 190 );
	$phone = b4v4_limit_lead_value( preg_replace( '/[^0-9+().\-\s]/', '', b4v4_form_value( 'phone' ) ), 40 );
	$service = b4v4_limit_lead_value( b4v4_form_value( 'service' ), 120 );
	$preference = b4v4_form_value( 'preference' );
	$form_context = b4v4_limit_lead_value( b4v4_form_value( 'source' ), 120 );
	$message_value = isset( $_POST['message'] ) && is_string( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$message = b4v4_limit_lead_value( $message_value, 2000 );
	$consent = isset( $_POST['consent'] ) && is_string( $_POST['consent'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['consent'] ) );
	$allowed_services = array( 'Not sure yet', 'CRM and website integration', 'Payment gateway integration' );
	foreach ( b4v4_services() as $available_service ) {
		$allowed_services[] = $available_service['name'];
	}
	if ( ! in_array( $service, $allowed_services, true ) ) {
		$service = 'Not sure yet';
	}
	if ( ! in_array( $preference, array( 'Email', 'Phone call', 'WhatsApp' ), true ) ) {
		$preference = 'Email';
	}

	if ( '' === $name || ! $email || ! is_email( $email ) || ! $consent ) {
		b4v4_lead_redirect( 'error' );
	}

	$target = isset( $_POST['redirect_to'] ) && is_string( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : home_url( '/contact/' );
	$target = wp_validate_redirect( $target, home_url( '/contact/' ) );
	$lead = array(
		'name'        => $name,
		'business'    => $business,
		'email'       => $email,
		'phone'       => $phone,
		'service'     => $service,
		'form_context' => $form_context,
		'preference'  => $preference,
		'message'     => $message,
		'page'        => esc_url_raw( $target ),
		'consent'     => true,
		'consent_at'  => gmdate( 'c' ),
	);

	$delivered = b4v4_send_lead_to_crm( $lead );
	if ( ! $delivered ) {
		$delivered = b4v4_email_lead_fallback( $lead );
	}

	if ( ! $delivered ) {
		b4v4_lead_redirect( 'error' );
	}

	b4v4_lead_redirect( 'success' );
}
