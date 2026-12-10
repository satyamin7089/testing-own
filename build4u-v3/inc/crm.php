<?php
defined( 'ABSPATH' ) || exit;
function b4v3_crm_register_settings() {
	if ( false === get_option( 'b4v3_crm_settings', false ) ) { add_option( 'b4v3_crm_settings', array( 'webhook_url' => '', 'bearer_token' => '' ), '', false ); }
	register_setting( 'b4v3_crm_group', 'b4v3_crm_settings', 'b4v3_sanitize_crm_settings' );
}
add_action( 'admin_init', 'b4v3_crm_register_settings' );
function b4v3_crm_menu() { add_theme_page( 'Build4U V3 CRM connection', 'Build4U V3 CRM', 'manage_options', 'build4u-v3-crm', 'b4v3_crm_settings_page' ); }
add_action( 'admin_menu', 'b4v3_crm_menu' );
function b4v3_sanitize_crm_settings( $input ) {
	$current = get_option( 'b4v3_crm_settings', array() ); $current = is_array( $current ) ? $current : array(); $input = is_array( $input ) ? $input : array();
	$url_input = isset( $input['webhook_url'] ) && is_string( $input['webhook_url'] ) ? trim( $input['webhook_url'] ) : ''; $url = esc_url_raw( $url_input );
	if ( $url ) {
		$parts = wp_parse_url( $url ); $scheme = is_array( $parts ) && isset( $parts['scheme'] ) ? strtolower( $parts['scheme'] ) : '';
		if ( 'https' !== $scheme || ! wp_http_validate_url( $url ) ) { add_settings_error( 'b4v3_crm_settings', 'b4v3_https_required', 'Enter a valid public HTTPS webhook URL.', 'error' ); $url = isset( $current['webhook_url'] ) ? $current['webhook_url'] : ''; }
	}
	$token = isset( $input['bearer_token'] ) && is_string( $input['bearer_token'] ) ? trim( sanitize_text_field( $input['bearer_token'] ) ) : '';
	$remove = isset( $input['remove_token'] ) && is_string( $input['remove_token'] ) && '1' === $input['remove_token'];
	return array( 'webhook_url' => $url, 'bearer_token' => $remove ? '' : ( $token ? $token : ( isset( $current['bearer_token'] ) ? $current['bearer_token'] : '' ) ) );
}
function b4v3_crm_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	$settings = get_option( 'b4v3_crm_settings', array() ); $endpoint = isset( $settings['webhook_url'] ) ? $settings['webhook_url'] : ''; ?>
	<div class="wrap"><h1>Build4U V3 CRM connection</h1><p>Website enquiries are submitted to WordPress first. When configured, V3 sends consented lead details server-to-server to your CRM. If delivery is not configured or fails, the website emails the WordPress administrator address.</p><?php settings_errors( 'b4v3_crm_settings' ); ?><form method="post" action="options.php"><?php settings_fields( 'b4v3_crm_group' ); ?><table class="form-table" role="presentation"><tr><th scope="row"><label for="b4v3-webhook">CRM webhook URL</label></th><td><input class="regular-text code" id="b4v3-webhook" name="b4v3_crm_settings[webhook_url]" type="url" value="<?php echo esc_attr( $endpoint ); ?>" placeholder="https://crm.example.com/api/leads"><p class="description">HTTPS endpoint accepting a JSON POST and returning a 2xx response when safely accepted.</p></td></tr><tr><th scope="row"><label for="b4v3-token">Bearer token</label></th><td><input class="regular-text" id="b4v3-token" name="b4v3_crm_settings[bearer_token]" type="password" value="" autocomplete="new-password" placeholder="<?php echo ! empty( $settings['bearer_token'] ) ? esc_attr( 'Saved — leave blank to keep' ) : esc_attr( 'Optional shared secret' ); ?>"><p class="description">Optional. Stored on the server, sent as an Authorization header, and used to sign the payload with X-Build4U-Signature when provided.</p><label><input type="checkbox" name="b4v3_crm_settings[remove_token]" value="1"> Remove the saved token</label></td></tr></table><?php submit_button( 'Save CRM connection' ); ?></form><hr><p><strong>Status:</strong> <?php echo $endpoint ? 'Webhook configured; email is used as fallback if delivery fails.' : 'No webhook configured; enquiries use the WordPress administrator email.'; ?></p><p>The event is <code>lead.created</code>. Payload includes the supplied contact fields, selected service, message, source page, consent and timestamp. Test with a staging endpoint and share only fields your CRM needs.</p></div><?php
}
function b4v3_send_lead_to_crm( $lead ) {
	$settings = get_option( 'b4v3_crm_settings', array() ); $endpoint = isset( $settings['webhook_url'] ) ? esc_url_raw( $settings['webhook_url'] ) : ''; $token = isset( $settings['bearer_token'] ) ? (string) $settings['bearer_token'] : '';
	if ( ! $endpoint ) { return false; }
	$payload = array( 'event' => 'lead.created', 'source' => 'Build4U WordPress website', 'submitted_at' => gmdate( 'c' ), 'lead' => $lead );
	$body = wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); $headers = array( 'Content-Type' => 'application/json; charset=utf-8', 'Accept' => 'application/json' );
	if ( $token ) { $headers['Authorization'] = 'Bearer ' . $token; $headers['X-Build4U-Signature'] = hash_hmac( 'sha256', $body, $token ); }
	$response = wp_remote_post( $endpoint, array( 'timeout' => 12, 'redirection' => 0, 'blocking' => true, 'sslverify' => true, 'limit_response_size' => 1024, 'headers' => $headers, 'body' => $body ) );
	if ( is_wp_error( $response ) ) { return false; } $status = (int) wp_remote_retrieve_response_code( $response ); return $status >= 200 && $status < 300;
}
