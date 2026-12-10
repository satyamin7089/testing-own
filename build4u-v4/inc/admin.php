<?php

defined( 'ABSPATH' ) || exit;

function b4v4_admin_setup() {
	if ( false === get_option( 'b4v4_crm_settings', false ) ) {
		add_option( 'b4v4_crm_settings', array( 'webhook_url' => '', 'bearer_token' => '' ), '', false );
	}
	register_setting( 'b4v4_crm_settings_group', 'b4v4_crm_settings', 'b4v4_sanitize_crm_settings' );
}
add_action( 'admin_init', 'b4v4_admin_setup' );

function b4v4_register_admin_page() {
	add_theme_page( 'Build4U V4 CRM connection', 'Build4U V4 CRM', 'manage_options', 'build4u-v4-crm', 'b4v4_render_crm_settings_page' );
}
add_action( 'admin_menu', 'b4v4_register_admin_page' );

function b4v4_sanitize_crm_settings( $input ) {
	$current = get_option( 'b4v4_crm_settings', array() );
	$current = is_array( $current ) ? $current : array();
	$input   = is_array( $input ) ? $input : array();
	$url_value = isset( $input['webhook_url'] ) && is_string( $input['webhook_url'] ) ? trim( $input['webhook_url'] ) : '';
	$url = esc_url_raw( $url_value );

	if ( $url ) {
		$parts = wp_parse_url( $url );
		$parts = is_array( $parts ) ? $parts : array();
		$scheme = isset( $parts['scheme'] ) ? strtolower( $parts['scheme'] ) : '';
		$host = isset( $parts['host'] ) ? strtolower( $parts['host'] ) : '';
		$local_http = defined( 'WP_DEBUG' ) && WP_DEBUG && 'http' === $scheme && in_array( $host, array( 'localhost', '127.0.0.1', '::1' ), true );
		if ( 'https' !== $scheme && ! $local_http ) {
			add_settings_error( 'b4v4_crm_settings', 'b4v4_https_required', 'Use an HTTPS webhook URL. HTTP is allowed only for localhost during development.', 'error' );
			$url = isset( $current['webhook_url'] ) ? $current['webhook_url'] : '';
		}
		if ( ! wp_http_validate_url( $url ) ) {
			add_settings_error( 'b4v4_crm_settings', 'b4v4_url_invalid', 'Enter a valid public webhook URL.', 'error' );
			$url = isset( $current['webhook_url'] ) ? $current['webhook_url'] : '';
		}
	}

	$token_value = isset( $input['bearer_token'] ) && is_string( $input['bearer_token'] ) ? $input['bearer_token'] : '';
	$token = trim( sanitize_text_field( $token_value ) );
	$remove_token = isset( $input['remove_token'] ) && is_string( $input['remove_token'] ) && '1' === sanitize_text_field( $input['remove_token'] );
	return array(
		'webhook_url' => $url,
		'bearer_token' => $remove_token ? '' : ( $token ? $token : ( isset( $current['bearer_token'] ) ? $current['bearer_token'] : '' ) ),
	);
}

function b4v4_render_crm_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = get_option( 'b4v4_crm_settings', array() );
	$endpoint = isset( $settings['webhook_url'] ) ? $settings['webhook_url'] : '';
	?>
	<div class="wrap">
		<h1>Build4U V4 CRM connection</h1>
		<p>Website forms are rendered by this theme and submitted to WordPress first. When an endpoint is configured, the site sends each consented enquiry to your CRM server-to-server. The CRM form page is never shown to the visitor.</p>
		<?php settings_errors( 'b4v4_crm_settings' ); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'b4v4_crm_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4v4-webhook-url">CRM webhook URL</label></th>
					<td><input id="b4v4-webhook-url" name="b4v4_crm_settings[webhook_url]" type="url" class="regular-text code" value="<?php echo esc_attr( $endpoint ); ?>" placeholder="https://crm.example.com/api/leads" autocomplete="url"><p class="description">Use an HTTPS endpoint that accepts a JSON POST and responds with a 2xx status after the lead is safely accepted.</p></td>
				</tr>
				<tr>
					<th scope="row"><label for="b4v4-bearer-token">Bearer token</label></th>
					<td><input id="b4v4-bearer-token" name="b4v4_crm_settings[bearer_token]" type="password" class="regular-text" value="" autocomplete="new-password" placeholder="<?php echo ! empty( $settings['bearer_token'] ) ? esc_attr( 'Saved — leave blank to keep' ) : esc_attr( 'Optional shared secret' ); ?>"><p class="description">Optional. Stored server-side and sent as an Authorization header. When set, it is also used to sign the request body in <code>X-Build4U-Signature</code>.</p><label><input name="b4v4_crm_settings[remove_token]" type="checkbox" value="1"> Remove the saved token</label></td>
				</tr>
			</table>
			<?php submit_button( 'Save CRM connection' ); ?>
		</form>
		<hr>
		<h2>Delivery behaviour</h2>
		<p>The connector sends the event <code>lead.created</code> with name, business, email, phone, service, form context, preferred reply, message, source page, consent and submission time. If the CRM endpoint is not configured or does not respond successfully, the theme sends a fallback notification to the WordPress admin email.</p>
		<p>Use a dedicated endpoint with authentication, validate the request at the receiving end and avoid forwarding fields your CRM does not need. Test delivery in a staging site before launch. The theme does not require a form or CRM plugin.</p>
		<?php if ( $endpoint ) : ?><p><strong>Status:</strong> Endpoint configured. A successful response is required for CRM delivery.</p><?php else : ?><p><strong>Status:</strong> No CRM endpoint configured yet. Enquiries use the WordPress admin email fallback until you connect one.</p><?php endif; ?>
	</div>
	<?php
}
