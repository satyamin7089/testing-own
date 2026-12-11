<?php
/**
 * Admin: CRM connection, queue visibility, field mapping and manual replay.
 *
 * @package Build4U_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the menu and settings.
 */
function build4u_core_admin_menu() {
	add_menu_page(
		__( 'Build4U Lead Sync', 'build4u' ),
		__( 'Build4U Core', 'build4u' ),
		'manage_options',
		'build4u-core',
		'build4u_core_render_admin',
		'dashicons-networking',
		58
	);

	register_setting( 'build4u_core_crm_group', 'build4u_core_crm', array(
		'type'              => 'array',
		'sanitize_callback' => 'build4u_core_sanitize_crm_settings',
		'default'           => array(),
	) );

	register_setting( 'build4u_core_crm_group', 'build4u_core_field_map_text', array(
		'type'              => 'string',
		'sanitize_callback' => 'build4u_core_sanitize_field_map',
		'default'           => '',
	) );

	register_setting( 'build4u_core_crm_group', 'build4u_core_thank_you_url', array(
		'type'              => 'string',
		'sanitize_callback' => 'esc_url_raw',
		'default'           => '',
	) );
}
add_action( 'admin_menu', 'build4u_core_admin_menu' );

/**
 * Sanitise CRM settings.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function build4u_core_sanitize_crm_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	return array(
		'webhook_url'    => esc_url_raw( $input['webhook_url'] ?? '' ),
		'bearer_token'   => sanitize_text_field( $input['bearer_token'] ?? '' ),
		'notify_email'   => sanitize_email( $input['notify_email'] ?? get_option( 'admin_email' ) ),
		'notify_enabled' => empty( $input['notify_enabled'] ) ? '0' : '1',
	);
}

/**
 * Parse "internal=remote" lines into a field map.
 *
 * @param string $input Textarea value.
 * @return string Unchanged text (stored for round-tripping).
 */
function build4u_core_sanitize_field_map( $input ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $input );
	$map   = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line || str_starts_with( $line, '#' ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '=', $line, 2 ) );
		if ( count( $parts ) !== 2 || '' === $parts[0] ) {
			continue;
		}
		$map[ sanitize_key( $parts[0] ) ] = sanitize_text_field( $parts[1] );
	}

	update_option( 'build4u_core_field_map', $map, false );

	return wp_strip_all_tags( (string) $input );
}

/**
 * Render the admin screen.
 */
function build4u_core_render_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = build4u_core_crm_settings();
	$queue    = build4u_core_get_queue();
	$last     = get_option( 'build4u_core_last_sync', '' );
	$error    = get_option( 'build4u_core_last_error', '' );
	$map      = get_option( 'build4u_core_field_map', array() );
	$map_text = get_option( 'build4u_core_field_map_text', '' );

	if ( ! $map_text ) {
		$defaults = array(
			'name'              => 'name',
			'company'           => 'company',
			'email'             => 'email',
			'phone'             => 'phone',
			'website'           => 'website',
			'service_interest'  => 'service_interest',
			'requirement'       => 'requirement',
			'preferred_contact' => 'preferred_contact',
			'page_url'          => 'page_url',
			'referrer'          => 'referrer',
			'gclid'             => 'gclid',
			'consent'           => 'consent',
			'consent_at'        => 'consent_at',
			'submitted_at'      => 'submitted_at',
			'utm'              => 'utm',
		);
		$lines = array();
		foreach ( $defaults as $internal => $remote ) {
			$lines[] = $internal . '=' . $remote;
		}
		$map_text = implode( "\n", $lines );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Build4U Lead Sync', 'build4u' ); ?></h1>
		<p><?php esc_html_e( 'Leads are posted from your website to this site, then forwarded server-to-server to your CRM. Nothing here is ever visible to website visitors.', 'build4u' ); ?></p>

		<div class="notice notice-info inline" style="margin:16px 0;">
			<p>
				<strong><?php esc_html_e( 'Connection:', 'build4u' ); ?></strong>
				<?php
				if ( $settings['webhook_url'] && $settings['bearer_token'] ) {
					echo '<span style="color:#047857;">' . esc_html__( 'Configured', 'build4u' ) . '</span>';
				} else {
					echo '<span style="color:#b42318;">' . esc_html__( 'Not configured — leads are queued and emailed', 'build4u' ) . '</span>';
				}
				?>
				&nbsp;·&nbsp;<strong><?php esc_html_e( 'Queued:', 'build4u' ); ?></strong> <?php echo esc_html( (string) count( $queue ) ); ?>
				&nbsp;·&nbsp;<strong><?php esc_html_e( 'Last successful sync:', 'build4u' ); ?></strong>
				<?php echo $last ? esc_html( $last ) : esc_html__( 'never', 'build4u' ); ?>
			</p>
			<?php if ( $error ) : ?>
				<p style="color:#b42318;"><strong><?php esc_html_e( 'Last error:', 'build4u' ); ?></strong> <?php echo esc_html( $error ); ?></p>
			<?php endif; ?>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'build4u_core_crm_group' ); ?>
			<h2><?php esc_html_e( 'CRM webhook', 'build4u' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="b4u-webhook"><?php esc_html_e( 'Webhook URL', 'build4u' ); ?></label></th>
					<td>
						<input type="url" class="regular-text" id="b4u-webhook" name="build4u_core_crm[webhook_url]" value="<?php echo esc_attr( $settings['webhook_url'] ); ?>" placeholder="https://crm.example.com/api/v1/leads">
						<p class="description"><?php esc_html_e( 'Receives POST JSON with an Authorization: Bearer header. Must return 2xx to be marked delivered.', 'build4u' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u-token"><?php esc_html_e( 'Bearer token', 'build4u' ); ?></label></th>
					<td>
						<input type="password" class="regular-text" id="b4u-token" name="build4u_core_crm[bearer_token]" value="<?php echo esc_attr( $settings['bearer_token'] ); ?>" autocomplete="off">
						<p class="description"><?php esc_html_e( 'Stored in the WordPress options table. Use a token scoped to lead creation only.', 'build4u' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u-notify"><?php esc_html_e( 'Notify email', 'build4u' ); ?></label></th>
					<td>
						<input type="email" class="regular-text" id="b4u-notify" name="build4u_core_crm[notify_email]" value="<?php echo esc_attr( $settings['notify_email'] ); ?>">
						<label style="display:block;margin-top:8px;">
							<input type="checkbox" name="build4u_core_crm[notify_enabled]" value="1" <?php checked( $settings['notify_enabled'], '1' ); ?>>
							<?php esc_html_e( 'Email a copy of every enquiry (recommended until the CRM is verified)', 'build4u' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="b4u-thankyou"><?php esc_html_e( 'Thank-you URL', 'build4u' ); ?></label></th>
					<td>
						<input type="url" class="regular-text" id="b4u-thankyou" name="build4u_core_thank_you_url" value="<?php echo esc_attr( get_option( 'build4u_core_thank_you_url', '' ) ); ?>" placeholder="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>">
						<p class="description"><?php esc_html_e( 'Optional. Leave blank to keep the success message inline on the form.', 'build4u' ); ?></p>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Field mapping', 'build4u' ); ?></h2>
			<p class="description"><?php esc_html_e( 'One pair per line: internal_key=remote_key. Remove a line to stop sending that field. Valid internal keys: name, company, email, phone, website, service_interest, requirement, preferred_contact, page_url, referrer, gclid, consent, consent_at, submitted_at, utm.', 'build4u' ); ?></p>
			<textarea name="build4u_core_field_map_text" rows="16" class="large-text code"><?php echo esc_textarea( $map_text ); ?></textarea>

			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Queued leads', 'build4u' ); ?></h2>
		<?php if ( ! $queue ) : ?>
			<p><?php esc_html_e( 'The queue is empty — every lead has been delivered.', 'build4u' ); ?></p>
		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Lead', 'build4u' ); ?></th>
						<th><?php esc_html_e( 'Contact', 'build4u' ); ?></th>
						<th><?php esc_html_e( 'Attempts', 'build4u' ); ?></th>
						<th><?php esc_html_e( 'Next retry', 'build4u' ); ?></th>
						<th><?php esc_html_e( 'Last error', 'build4u' ); ?></th>
						<th><?php esc_html_e( 'Action', 'build4u' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( array_slice( array_reverse( $queue ), 0, 50 ) as $entry ) : ?>
						<tr>
							<td><code><?php echo esc_html( $entry['id'] ); ?></code></td>
							<td>
								<?php echo esc_html( $entry['payload']['name'] ); ?><br>
								<small><?php echo esc_html( $entry['payload']['email'] ); ?></small>
							</td>
							<td><?php echo esc_html( (string) $entry['attempts'] ); ?></td>
							<td><?php echo esc_html( gmdate( 'Y-m-d H:i', (int) $entry['next'] ) ); ?> UTC</td>
							<td><small><?php echo esc_html( (string) ( $entry['last_error'] ?? '' ) ); ?></small></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( build4u_core_replay_url( $entry['id'] ) ); ?>">
									<?php esc_html_e( 'Replay now', 'build4u' ); ?>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Demo content', 'build4u' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="build4u_core_seed_demo">
			<?php wp_nonce_field( 'build4u_core_seed_demo' ); ?>
			<p class="description"><?php esc_html_e( 'Creates the 15 pages with the right templates, the menu, five services, three plans, FAQ sets and three blog drafts. Existing pages are never overwritten.', 'build4u' ); ?></p>
			<?php submit_button( __( 'Import demo content', 'build4u' ), 'secondary', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * Replay URL for a queued lead.
 *
 * @param string $id Lead id.
 * @return string
 */
function build4u_core_replay_url( $id ) {
	return wp_nonce_url(
		add_query_arg( array( 'action' => 'build4u_core_replay', 'lead' => rawurlencode( $id ) ), admin_url( 'admin-post.php' ) ),
		'build4u_core_replay_' . $id
	);
}

/**
 * Handle a manual replay.
 */
function build4u_core_handle_replay() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'build4u' ) );
	}

	$id = isset( $_GET['lead'] ) ? sanitize_text_field( wp_unslash( $_GET['lead'] ) ) : '';
	check_admin_referer( 'build4u_core_replay_' . $id );

	foreach ( build4u_core_get_queue() as $entry ) {
		if ( $entry['id'] === $id ) {
			if ( build4u_core_deliver( $entry ) ) {
				build4u_core_queue_remove( $id );
				update_option( 'build4u_core_last_sync', current_time( 'mysql', true ), false );
			}
			break;
		}
	}

	wp_safe_redirect( add_query_arg( array( 'page' => 'build4u-core', 'replayed' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_build4u_core_replay', 'build4u_core_handle_replay' );
