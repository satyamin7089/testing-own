<?php
/**
 * Plugin Name:       Build4U Core
 * Plugin URI:        https://build4u.in/
 * Description:       Companion plugin for the Build4U theme: content model (services, plans, case studies, testimonials, FAQs), the REST lead API with queue-and-retry delivery to your CRM, the admin sync screen and demo content import. No third-party dependencies.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.2
 * Author:            ASRSBot Technology
 * Author URI:        https://build4u.in/about/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build4u
 * Domain Path:       /languages
 *
 * @package Build4U_Core
 */

defined( 'ABSPATH' ) || exit;

define( 'BUILD4U_CORE_VERSION', '1.0.0' );
define( 'BUILD4U_CORE_FILE', __FILE__ );
define( 'BUILD4U_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BUILD4U_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BUILD4U_CORE_DIR . 'includes/cpt.php';
require_once BUILD4U_CORE_DIR . 'includes/lead-api.php';
require_once BUILD4U_CORE_DIR . 'includes/admin.php';
require_once BUILD4U_CORE_DIR . 'includes/demo-content.php';

/**
 * Activation: sensible defaults + scheduled retry worker.
 */
function build4u_core_activate() {
	if ( ! is_array( get_option( 'build4u_core_crm' ) ) ) {
		update_option( 'build4u_core_crm', array(
			'webhook_url'    => '',
			'bearer_token'   => '',
			'notify_email'   => get_option( 'admin_email' ),
			'notify_enabled' => '1',
		) );
	}

	if ( ! wp_next_scheduled( 'build4u_core_retry_queue' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'build4u_core_retry_queue' );
	}

	build4u_core_register_cpts();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'build4u_core_activate' );

/**
 * Deactivation: clear scheduled work.
 */
function build4u_core_deactivate() {
	$timestamp = wp_next_scheduled( 'build4u_core_retry_queue' );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, 'build4u_core_retry_queue' );
	}
}
register_deactivation_hook( __FILE__, 'build4u_core_deactivate' );

/**
 * Load translations.
 */
function build4u_core_load_textdomain() {
	load_plugin_textdomain( 'build4u', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'build4u_core_load_textdomain' );

/**
 * Admin pointer to the sync screen.
 *
 * @param array $links Plugin action links.
 * @return array
 */
function build4u_core_action_links( $links ) {
	$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=build4u-core' ) ) . '">' . esc_html__( 'Lead sync', 'build4u' ) . '</a>';
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'build4u_core_action_links' );
