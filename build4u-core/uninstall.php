<?php
/**
 * Remove plugin data on uninstall.
 *
 * Lead queue and settings are deleted; content (services, plans, posts) is kept
 * because it belongs to the site, not the plugin.
 *
 * @package Build4U_Core
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'build4u_core_crm' );
delete_option( 'build4u_core_field_map' );
delete_option( 'build4u_core_field_map_text' );
delete_option( 'build4u_core_lead_queue' );
delete_option( 'build4u_core_last_sync' );
delete_option( 'build4u_core_last_error' );
delete_option( 'build4u_core_thank_you_url' );

wp_clear_scheduled_hook( 'build4u_core_retry_queue' );
