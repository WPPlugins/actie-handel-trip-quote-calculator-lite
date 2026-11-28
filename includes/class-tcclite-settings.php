<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Central, safe access to all plugin settings.
 *
 * Everything lives in a single option ('tcclite_settings') so there are never
 * loose, inconsistent values lying around. Sensitive values (SMTP
 * password, Google Maps server key) can optionally be overridden as a
 * constant in wp-config.php; those constants then always take precedence.
 */
class TCCLite_Settings {

	const OPTION_KEY = 'tcclite_settings';

	public static function get_defaults() {
		return array(
			// Company / white-label
			'company_name'            => '',
			'company_logo_id'         => 0,

			// Home base (NEVER shown to the user)
			'home_base_address'       => '', // legacy: home base is now set per vehicle
			'home_base_lat'           => 51.8087,
			'home_base_lng'           => 5.2503,
			'home_base_place_id'      => '',

			// Calculation parameters (outbound) - default, overridden per vehicle in wp_tcclite_vehicles
			'default_km_price'        => 1.50,
			'default_hourly_price'    => 45.00,
			'default_startup_cost'    => 200.00,
			'default_waiting_price'   => 35.00,

			// Return trip for a single-journey booking
			'return_startup_cost'     => 50.00,
			'return_km_price'         => 1.50,
			'return_hourly_price'     => 35.00,

			// Travel time rounding
			'time_rounding'           => 'none', // none | 15 | 30 | 60

			// Return discount on a round trip: waive the second startup cost?
			'waive_return_startup'    => true,

			// Google Maps
			'google_maps_browser_key' => '', // public, domain-restricted key (Places/Maps JS)
			'google_maps_server_key'  => '', // server-side key (Distance Matrix), empty = use constant

			// Email
			'notification_email'      => get_option( 'admin_email' ),
			'email_sender_name'       => get_bloginfo( 'name' ),
			'email_sender_address'    => get_option( 'admin_email' ),
			'use_woocommerce_mailer'  => true,

			// Design
			'color_primary'           => '#0b3d62',
			'color_secondary'         => '#1f6fb2',
			'color_background'        => '#f5f7fa',
			'color_text'              => '#1c1c1c',
			'color_button'            => '#0b3d62',
			'color_accent'            => '#ffb703',

			// Spam protection
			'recaptcha_site_key'      => '',
			'recaptcha_secret_key'    => '',
			'honeypot_enabled'        => true,

			// Privacy
			'privacy_policy_url'      => get_privacy_policy_url(),

			// Display: currency and distance unit. Note: this only changes
			// how amounts/distances are DISPLAYED to the customer and
			// operator; the internal calculation basis always stays per
			// kilometer (rates are configured as a price per km).
			'currency_symbol'         => '€',
			'distance_unit'           => 'km', // km | mi
		);
	}

	public static function get_all() {
		$saved = get_option( self::OPTION_KEY, array() );
		return wp_parse_args( $saved, self::get_defaults() );
	}

	public static function get( $key, $fallback = null ) {
		$settings = self::get_all();
		return $settings[ $key ] ?? $fallback;
	}

	public static function update( array $new_values ) {
		$current = self::get_all();
		$merged  = array_merge( $current, $new_values );
		update_option( self::OPTION_KEY, $merged );
		return $merged;
	}

	/**
	 * Google Maps server-side key: a constant in wp-config.php takes
	 * precedence over the value in the database, so the key never has to
	 * be exposed via the admin UI if the host prefers not to.
	 */
	public static function get_google_server_key() {
		if ( defined( 'TCCLITE_GOOGLE_MAPS_SERVER_KEY' ) && TCCLITE_GOOGLE_MAPS_SERVER_KEY ) {
			return TCCLITE_GOOGLE_MAPS_SERVER_KEY;
		}
		return self::get( 'google_maps_server_key', '' );
	}

	public static function get_smtp_password() {
		if ( defined( 'TCCLITE_SMTP_PASSWORD' ) && TCCLITE_SMTP_PASSWORD ) {
			return TCCLITE_SMTP_PASSWORD;
		}
		return self::get( 'smtp_password', '' );
	}

	/**
	 * Mask an API key/password for display in the admin UI,
	 * for example: ••••••••••••ABCD
	 */
	public static function mask_secret( $value ) {
		$value = (string) $value;
		if ( strlen( $value ) <= 4 ) {
			return str_repeat( '•', max( 0, strlen( $value ) ) );
		}
		return str_repeat( '•', strlen( $value ) - 4 ) . substr( $value, -4 );
	}
}
