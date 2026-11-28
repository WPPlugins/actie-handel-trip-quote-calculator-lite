<?php
/**
 * Plugin Name:       Actie-Handel Trip Quote Calculator Lite
 * Description:       Free, shortcode-based trip price calculator for taxi and coach/bus companies, with Google Maps route calculation and quote requests by email.
 * Version:           1.5.2
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            Robert Broos
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       actie-handel-trip-quote-calculator-lite
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Direct access not allowed.
}

// IMPORTANT: this version number is appended as ?ver=... to all CSS/JS
// files. Bump it on every update that changes frontend-loaded files,
// otherwise browsers/CDNs/cache plugins will keep serving the old,
// cached files under the same URL.
define( 'TCCLITE_VERSION', '1.5.2' );
define( 'TCCLITE_PLUGIN_FILE', __FILE__ );
define( 'TCCLITE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TCCLITE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TCCLITE_DB_VERSION', '1.3.0' );

/**
 * Secrets such as the server-side Google Maps key can optionally be set as
 * a constant in wp-config.php, so they never need to live in the
 * database/UI. Example in wp-config.php:
 *
 *     define( 'TCCLITE_GOOGLE_MAPS_SERVER_KEY', 'xxxxxxxx' );
 *
 * If the constant does not exist, the plugin falls back to the value from
 * the settings page (stored in wp_options).
 */

// --- Includes -------------------------------------------------------------

require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-activator.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-settings.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-i18n.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-format.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-vehicle.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-request.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-google-maps.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-calculator.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-email.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-rest-api.php';
require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-roles.php';
require_once TCCLITE_PLUGIN_DIR . 'admin/class-tcclite-admin.php';
require_once TCCLITE_PLUGIN_DIR . 'public/class-tcclite-public.php';

// --- Activation / deactivation ---------------------------------------------

register_activation_hook( __FILE__, array( 'TCCLite_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'TCCLite_Activator', 'deactivate' ) );

/**
 * Boot everything.
 */
function tcclite_run_plugin() {
	new TCCLite_Admin();
	new TCCLite_Public();
	new TCCLite_REST_API();
}
add_action( 'plugins_loaded', 'tcclite_run_plugin' );

/**
 * On every admin visit, checks whether the database structure is still
 * up to date (e.g. after a plugin update that added a new column) and
 * upgrades it automatically if needed.
 */
add_action( 'init', array( 'TCCLite_Activator', 'maybe_upgrade' ) );

/**
 * Suggested privacy policy text for Settings > Privacy.
 */
function tcclite_add_privacy_policy_content() {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}
	$content = '<h2>' . esc_html__( 'Actie-Handel Trip Quote Calculator Lite', 'actie-handel-trip-quote-calculator-lite' ) . '</h2>'
		. '<p>' . esc_html__( 'When a visitor submits a quote request, the plugin stores the name, company, email address, phone number, trip details and remarks in the site database so the site owner can reply. Addresses typed into the calculator are sent to Google (Maps JavaScript/Places API in the browser and Directions API from the server) to suggest addresses and calculate the route. If reCAPTCHA is enabled, Google reCAPTCHA also receives the visitor\'s IP address and browser data to detect spam.', 'actie-handel-trip-quote-calculator-lite' ) . '</p>';
	wp_add_privacy_policy_content( 'Actie-Handel Trip Quote Calculator Lite', wp_kses_post( wpautop( $content, false ) ) );
}
add_action( 'admin_init', 'tcclite_add_privacy_policy_content' );
