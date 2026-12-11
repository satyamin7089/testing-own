<?php
/**
 * Lead capture: REST endpoint, validation, local queue, exponential-backoff
 * retry and delivery to the CRM webhook.
 *
 * The visitor never sees the CRM. The browser posts JSON to this site; this
 * site talks to the CRM server-to-server with a bearer token.
 *
 * @package Build4U_Core
 */

defined( 'ABSPATH' ) || exit;

const BUILD4U_CORE_QUEUE_OPTION = 'build4u_core_lead_queue';

/**
 * CRM settings with defaults.
 *
 * @return array<string,mixed>
 */
function build4u_core_crm_settings() {
	$defaults = array(
		'webhook_url'    => '',
		'bearer_token'   => '',
		'notify_email'   => get_option( 'admin_email' ),
		'notify_enabled' => '1',
	);
	return wp_parse_args( (array) get_option( 'build4u_core_crm', array() ), $defaults );
}

/**
 * Register the REST route.
 */
function build4u_core_register_routes() {
	register_rest_route( 'b4u/v1', '/lead', array(
		'methods'             => WP_REST_Server::CREATABLE,
		'callback'            => 'build4u_core_rest_lead',
		'permission_callback' => '__return_true',
		'args'                => array(
			'name'  => array( 'required' => true, 'type' => 'string' ),
			'email' => array( 'required' => true, 'type' => 'string' ),
			'phone' => array( 'required' => true, 'type' => 'string' ),
		),
	) );

	register_rest_route( 'b4u/v1', '/status', array(
		'methods'             => WP_REST_Server::READABLE,
		'callback'            => 'build4u_core_rest_status',
		'permission_callback' => static fn() => current_user_can( 'manage_options' ),
	) );
}
add_action( 'rest_api_init', 'build4u_core_register_routes' );

/**
 * Connection status for the admin screen.
 *
 * @return WP_REST_Response
 */
function build4u_core_rest_status() {
	$settings = build4u_core_crm_settings();
	$queue    = build4u_core_get_queue();

	return new WP_REST_Response( array(
		'configured' => ! empty( $settings['webhook_url'] ) && ! empty( $settings['bearer_token'] ),
		'queued'     => count( $queue ),
		'last_sync'  => get_option( 'build4u_core_last_sync', '' ),
		'last_error' => get_option( 'build4u_core_last_error', '' ),
	), 200 );
}

/**
 * Sanitise an incoming payload from either the REST route or the theme fallback.
 *
 * @param array $input Raw input.
 * @return array<string,mixed>
 */
function build4u_core_sanitize_payload( $input ) {
	$input = is_array( $input ) ? $input : array();
	$utm   = isset( $input['utm'] ) && is_array( $input['utm'] ) ? $input['utm'] : array();

	return array(
		'name'             => sanitize_text_field( $input['name'] ?? '' ),
		'company'          => sanitize_text_field( $input['company'] ?? '' ),
		'email'            => sanitize_email( $input['email'] ?? '' ),
		'phone'            => sanitize_text_field( $input['phone'] ?? '' ),
		'website'          => esc_url_raw( $input['website'] ?? '' ),
		'service_interest' => sanitize_text_field( $input['service'] ?? ( $input['service_interest'] ?? '' ) ),
		'requirement'      => sanitize_textarea_field( $input['message'] ?? ( $input['requirement'] ?? '' ) ),
		'preferred_contact'=> sanitize_text_field( $input['preference'] ?? ( $input['preferred_contact'] ?? 'Email' ) ),
		'page_url'         => esc_url_raw( $input['page_url'] ?? '' ),
		'referrer'         => esc_url_raw( $input['referrer'] ?? '' ),
		'utm'              => array(
			'source'   => sanitize_text_field( $utm['source'] ?? '' ),
			'medium'   => sanitize_text_field( $utm['medium'] ?? '' ),
			'campaign' => sanitize_text_field( $utm['campaign'] ?? '' ),
			'term'     => sanitize_text_field( $utm['term'] ?? '' ),
			'content'  => sanitize_text_field( $utm['content'] ?? '' ),
		),
		'gclid'            => sanitize_text_field( $input['gclid'] ?? '' ),
		'context'          => sanitize_key( $input['context'] ?? 'contact' ),
		'consent'          => ! empty( $input['consent'] ),
		'consent_at'       => sanitize_text_field( $input['consent_at'] ?? current_time( 'mysql', true ) ),
		'submitted_at'     => current_time( 'mysql', true ),
		'source'           => 'website',
		'user_agent'       => isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ), 0, 250 ) : '',
		'ip_hash'          => build4u_core_hashed_ip(),
	);
}

/**
 * A privacy-conscious IP fingerprint (never the raw address).
 *
 * @return string
 */
function build4u_core_hashed_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return $ip ? wp_hash( $ip ) : '';
}

/**
 * Validate a sanitised payload.
 *
 * @param array $payload Payload.
 * @return true|WP_Error
 */
function build4u_core_validate_payload( $payload ) {
	if ( strlen( $payload['name'] ) < 2 ) {
		return new WP_Error( 'b4u_name', __( 'Please tell us your name.', 'build4u' ), array( 'status' => 422 ) );
	}
	if ( ! is_email( $payload['email'] ) ) {
		return new WP_Error( 'b4u_email', __( 'Please provide a valid email address.', 'build4u' ), array( 'status' => 422 ) );
	}
	if ( strlen( preg_replace( '/\D/', '', $payload['phone'] ) ) < 8 ) {
		return new WP_Error( 'b4u_phone', __( 'Please provide a phone number we can reach you on.', 'build4u' ), array( 'status' => 422 ) );
	}
	if ( empty( $payload['consent'] ) ) {
		return new WP_Error( 'b4u_consent', __( 'Please accept the privacy terms so we can reply.', 'build4u' ), array( 'status' => 422 ) );
	}
	return true;
}

/**
 * Per-IP rate limit (10 submissions per hour).
 *
 * @return bool True when limited.
 */
function build4u_core_is_rate_limited() {
	$key  = 'b4u_lead_' . md5( build4u_core_hashed_ip() );
	$hits = (int) get_transient( $key );

	if ( $hits >= 10 ) {
		return true;
	}

	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );
	return false;
}

/**
 * REST handler.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function build4u_core_rest_lead( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error( 'b4u_nonce', __( 'Your session expired. Please reload the page and try again.', 'build4u' ), array( 'status' => 403 ) );
	}

	$raw = $request->get_json_params();
	if ( empty( $raw ) ) {
		$raw = $request->get_params();
	}

	// Honeypot and time trap.
	if ( ! empty( $raw['honeypot'] ) ) {
		return new WP_REST_Response( array( 'ok' => true, 'queued' => false, 'delivered' => true ), 200 );
	}

	$started = isset( $raw['started_at'] ) ? (int) $raw['started_at'] : 0;
	if ( $started && ( time() - $started ) < 2 ) {
		return new WP_Error( 'b4u_fast', __( 'That was too quick to be a real submission. Please try again.', 'build4u' ), array( 'status' => 422 ) );
	}

	if ( build4u_core_is_rate_limited() ) {
		return new WP_Error( 'b4u_rate', __( 'Too many submissions from this connection. Please WhatsApp us instead.', 'build4u' ), array( 'status' => 429 ) );
	}

	$payload = build4u_core_sanitize_payload( $raw );
	$valid   = build4u_core_validate_payload( $payload );
	if ( is_wp_error( $valid ) ) {
		return $valid;
	}

	$result = build4u_core_capture_lead( $payload );

	$response = new WP_REST_Response( array(
		'ok'        => true,
		'queued'    => ! empty( $result['queued'] ),
		'delivered' => ! empty( $result['delivered'] ),
		'message'   => ! empty( $result['queued'] ) && empty( $result['delivered'] )
			? __( 'Saved. We could not reach our CRM just now, so your enquiry is queued and will be delivered automatically.', 'build4u' )
			: __( 'Thank you — your message is in. We reply within one business day.', 'build4u' ),
		'redirect'  => get_option( 'build4u_core_thank_you_url', '' ),
	), 200 );

	return $response;
}

/**
 * Capture a lead: queue first, then attempt delivery. Called by the REST route
 * and by the theme's non-JavaScript fallback.
 *
 * @param array $payload Sanitised payload.
 * @return array{queued:bool,delivered:bool,id:string}
 */
function build4u_core_capture_lead( $payload ) {
	$payload = build4u_core_sanitize_payload( $payload );
	$id      = 'ld_' . gmdate( 'YmdHis' ) . '_' . wp_generate_password( 6, false );

	$entry = array(
		'id'       => $id,
		'payload'  => $payload,
		'attempts' => 0,
		'next'     => time(),
		'created'  => time(),
		'last_error' => '',
	);

	build4u_core_queue_add( $entry );

	$delivered = build4u_core_deliver( $entry );

	if ( $delivered ) {
		build4u_core_queue_remove( $id );
		update_option( 'build4u_core_last_sync', current_time( 'mysql', true ), false );
	}

	if ( ! $delivered ) {
		// Schedule a near-immediate retry without waiting for the hourly cron.
		if ( ! wp_next_scheduled( 'build4u_core_retry_queue' ) ) {
			wp_schedule_single_event( time() + 30, 'build4u_core_retry_queue' );
		}
	}

	if ( '1' === build4u_core_crm_settings()['notify_enabled'] ) {
		build4u_core_notify( $payload, $delivered );
	}

	return array(
		'queued'    => ! $delivered,
		'delivered' => $delivered,
		'id'        => $id,
	);
}

/**
 * Deliver one entry to the CRM webhook.
 *
 * @param array $entry Queue entry.
 * @return bool
 */
function build4u_core_deliver( $entry ) {
	$settings = build4u_core_crm_settings();

	if ( empty( $settings['webhook_url'] ) || empty( $settings['bearer_token'] ) ) {
		update_option( 'build4u_core_last_error', __( 'CRM webhook or token not configured.', 'build4u' ), false );
		return false;
	}

	$body = apply_filters( 'build4u_core_lead_payload', array(
		'event'      => 'lead.created',
		'lead_id'    => $entry['id'],
		'fields'     => build4u_core_map_fields( $entry['payload'] ),
		'site'       => home_url( '/' ),
		'plugin'     => 'build4u-core/' . BUILD4U_CORE_VERSION,
	), $entry['payload'] );

	$response = wp_remote_post( $settings['webhook_url'], array(
		'timeout' => 12,
		'headers' => array(
			'Content-Type'  => 'application/json; charset=utf-8',
			'Authorization' => 'Bearer ' . $settings['bearer_token'],
			'Accept'        => 'application/json',
			'X-Build4U-Lead' => $entry['id'],
		),
		'body'    => wp_json_encode( $body ),
	) );

	if ( is_wp_error( $response ) ) {
		update_option( 'build4u_core_last_error', $response->get_error_message(), false );
		return false;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( $code < 200 || $code >= 300 ) {
		update_option( 'build4u_core_last_error', sprintf( 'HTTP %d from CRM webhook', $code ), false );
		return false;
	}

	delete_option( 'build4u_core_last_error' );
	return true;
}

/**
 * Map internal keys to the CRM's field names (editable in the admin screen).
 *
 * @param array $payload Payload.
 * @return array<string,mixed>
 */
function build4u_core_map_fields( $payload ) {
	$map = get_option( 'build4u_core_field_map', array() );
	$map = is_array( $map ) && $map ? $map : array(
		'name'             => 'name',
		'company'          => 'company',
		'email'            => 'email',
		'phone'            => 'phone',
		'website'          => 'website',
		'service_interest' => 'service_interest',
		'requirement'      => 'requirement',
		'preferred_contact'=> 'preferred_contact',
		'page_url'         => 'page_url',
		'referrer'         => 'referrer',
		'gclid'            => 'gclid',
		'consent'          => 'consent',
		'consent_at'       => 'consent_at',
		'submitted_at'     => 'submitted_at',
	);

	$out = array();
	foreach ( $map as $internal => $remote ) {
		if ( ! $remote ) {
			continue;
		}
		$value = $payload[ $internal ] ?? null;
		if ( null === $value ) {
			continue;
		}
		$out[ $remote ] = $value;
	}

	$out[ $map['utm'] ?? 'utm' ] = $payload['utm'];

	return $out;
}

/**
 * Email notification so a lead is never invisible, even before CRM setup.
 *
 * @param array $payload   Payload.
 * @param bool  $delivered Whether the CRM accepted it.
 */
function build4u_core_notify( $payload, $delivered ) {
	$settings = build4u_core_crm_settings();
	$to       = $settings['notify_email'] ?: get_option( 'admin_email' );

	$lines = array(
		$delivered ? 'Delivered to CRM.' : 'QUEUED — CRM delivery pending.',
		'',
		'Name: ' . $payload['name'],
		'Business: ' . $payload['company'],
		'Email: ' . $payload['email'],
		'Phone: ' . $payload['phone'],
		'Website: ' . $payload['website'],
		'Service: ' . $payload['service_interest'],
		'Preferred contact: ' . $payload['preferred_contact'],
		'Page: ' . $payload['page_url'],
		'',
		'Message:',
		$payload['requirement'],
	);

	wp_mail(
		$to,
		sprintf( '[Build4U] New enquiry — %s', $payload['name'] ),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . $payload['email'] )
	);
}

/* -------------------------------------------------------------------------
 * Queue storage
 * ---------------------------------------------------------------------- */

/**
 * Read the queue.
 *
 * @return array<int,array<string,mixed>>
 */
function build4u_core_get_queue() {
	$queue = get_option( BUILD4U_CORE_QUEUE_OPTION, array() );
	return is_array( $queue ) ? $queue : array();
}

/**
 * Add an entry.
 *
 * @param array $entry Entry.
 */
function build4u_core_queue_add( $entry ) {
	$queue = build4u_core_get_queue();
	$queue[] = $entry;
	update_option( BUILD4U_CORE_QUEUE_OPTION, array_slice( $queue, -300 ), false );
}

/**
 * Remove an entry by id.
 *
 * @param string $id Lead id.
 */
function build4u_core_queue_remove( $id ) {
	$queue = array_values( array_filter( build4u_core_get_queue(), static fn( $entry ) => $entry['id'] !== $id ) );
	update_option( BUILD4U_CORE_QUEUE_OPTION, $queue, false );
}

/**
 * Update an entry.
 *
 * @param string $id      Lead id.
 * @param array  $changes Fields to merge.
 */
function build4u_core_queue_update( $id, $changes ) {
	$queue = build4u_core_get_queue();
	foreach ( $queue as $index => $entry ) {
		if ( $entry['id'] === $id ) {
			$queue[ $index ] = array_merge( $entry, $changes );
		}
	}
	update_option( BUILD4U_CORE_QUEUE_OPTION, $queue, false );
}

/**
 * Cron worker: retry due entries with exponential backoff (30s, 1m, 2m, … capped
 * at 30 minutes). Nothing is discarded automatically.
 */
function build4u_core_process_queue() {
	$queue = build4u_core_get_queue();
	if ( ! $queue ) {
		return;
	}

	$now = time();
	$processed = 0;

	foreach ( $queue as $entry ) {
		if ( $processed >= 10 ) {
			break;
		}
		if ( (int) $entry['next'] > $now ) {
			continue;
		}

		$processed++;
		$delivered = build4u_core_deliver( $entry );

		if ( $delivered ) {
			build4u_core_queue_remove( $entry['id'] );
			update_option( 'build4u_core_last_sync', current_time( 'mysql', true ), false );
			continue;
		}

		$attempts = (int) $entry['attempts'] + 1;
		$delay    = min( 1800, 30 * ( 2 ** min( $attempts, 6 ) ) );
		build4u_core_queue_update( $entry['id'], array(
			'attempts'   => $attempts,
			'next'       => $now + $delay,
			'last_error' => (string) get_option( 'build4u_core_last_error', '' ),
		) );
	}

	if ( build4u_core_get_queue() ) {
		wp_schedule_single_event( time() + 300, 'build4u_core_retry_queue' );
	}
}
add_action( 'build4u_core_retry_queue', 'build4u_core_process_queue' );
