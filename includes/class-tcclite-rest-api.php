<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Public REST API for the calculator widget.
 * Namespace: tcclite/v1.
 *
 * Lite is shortcode-only: there is no external API key support, only the
 * plugin's own widget JS calling these endpoints with a valid WP nonce.
 *
 * Security:
 * - Rate limiting per IP address (transients).
 * - Access via a valid WP nonce (for the plugin's own widget on the same
 *   site) only.
 * - /calculate computes and caches the result server-side (calc_id), so
 *   /request never has to trust a client-supplied price.
 */
class TCCLite_REST_API {

	const NAMESPACE_V1      = 'tcclite/v1';
	const RATE_LIMIT_WINDOW = 60;
	const RATE_LIMIT_MAX    = 20;

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public function register_routes() {
		register_rest_route(
			self::NAMESPACE_V1,
			'/vehicles',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_vehicles' ),
				'permission_callback' => array( $this, 'check_access' ),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/calculate',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'calculate' ),
				'permission_callback' => array( $this, 'check_access' ),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/request',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'submit_request' ),
				'permission_callback' => array( $this, 'check_access' ),
			)
		);
	}

	/**
	 * Access control for /vehicles, /calculate and /request: a valid
	 * WordPress nonce from the plugin's own widget on this site.
	 */
	public function check_access( WP_REST_Request $request ) {
		if ( ! $this->check_rate_limit( $request ) ) {
			return new WP_Error( 'tcclite_rate_limited', __( 'Too many requests, please try again later.', 'actie-handel-trip-quote-calculator-lite' ), array( 'status' => 429 ) );
		}

		$nonce = $request->get_header( 'X-WP-Nonce' );
		if ( $nonce && wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return true;
		}

		return new WP_Error( 'tcclite_unauthorized', __( 'Unauthorized.', 'actie-handel-trip-quote-calculator-lite' ), array( 'status' => 401 ) );
	}

	private function check_rate_limit( WP_REST_Request $request ) {
		$ip  = $this->get_client_ip();
		$key = 'tcclite_rl_' . md5( $ip );

		$count = (int) get_transient( $key );
		if ( $count >= self::RATE_LIMIT_MAX ) {
			return false;
		}
		set_transient( $key, $count + 1, self::RATE_LIMIT_WINDOW );
		return true;
	}

	private function get_client_ip() {
		$keys = array( 'HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR' );
		foreach ( $keys as $k ) {
			if ( ! empty( $_SERVER[ $k ] ) ) { // phpcs:ignore
				$ip    = sanitize_text_field( wp_unslash( $_SERVER[ $k ] ) ); // phpcs:ignore
				$parts = explode( ',', $ip );
				$ip    = trim( $parts[0] );
				if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
					return $ip;
				}
			}
		}
		return 'unknown';
	}

	public function get_vehicles( WP_REST_Request $request ) {
		$min_capacity = $request->get_param( 'min_capacity' );
		$vehicles     = TCCLite_Vehicle::get_active( $min_capacity ? (int) $min_capacity : null );

		$out = array();
		foreach ( $vehicles as $v ) {
			$out[] = array(
				'id'       => (int) $v['id'],
				'name'     => $v['name'],
				'capacity' => (int) $v['capacity'],
				'badge'    => (string) ( $v['badge_text'] ?? '' ),
			);
		}

		return rest_ensure_response(
			array(
				'success'  => true,
				'vehicles' => $out,
			)
		);
	}

	public function calculate( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = array();
		}

		$vehicles_raw = $params['vehicles'] ?? array();
		$vehicles     = array();
		if ( is_array( $vehicles_raw ) ) {
			foreach ( $vehicles_raw as $entry ) {
				if ( isset( $entry['id'], $entry['count'] ) ) {
					$vehicles[ (int) $entry['id'] ] = (int) $entry['count'];
				}
			}
		}

		$args = array(
			'start_location'  => sanitize_text_field( $params['startLocation'] ?? '' ),
			'stop_location'   => sanitize_text_field( $params['stopLocation'] ?? '' ),
			'destination'     => sanitize_text_field( $params['destination'] ?? '' ),
			'trip_type'       => sanitize_text_field( $params['tripType'] ?? 'single' ),
			'departure_date'  => sanitize_text_field( $params['departureDate'] ?? '' ),
			'departure_time'  => sanitize_text_field( $params['departureTime'] ?? '' ),
			'return_date'     => sanitize_text_field( $params['returnDate'] ?? '' ),
			'return_time'     => sanitize_text_field( $params['returnTime'] ?? '' ),
			'waiting_minutes' => (int) ( $params['waitingMinutes'] ?? 0 ),
			'vehicles'        => $vehicles,
		);

		$result = TCCLite_Calculator::calculate( $args );

		if ( is_wp_error( $result ) ) {
			return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 400 ) );
		}

		$calc_id = wp_generate_password( 24, false, false );
		set_transient( 'tcclite_calc_' . $calc_id, $result, HOUR_IN_SECONDS );

		return rest_ensure_response(
			array(
				'success'            => true,
				'totalPrice'         => $result['total_price'],
				'currency'           => $result['currency'],
				'distanceKm'         => $result['route_km'],
				'durationMinutes'    => $result['route_minutes'],
				'autoWaitingMinutes' => $result['auto_waiting_minutes'],
				'calcId'             => $calc_id,
			)
		);
	}

	public function submit_request( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = array();
		}

		// Honeypot: this field should always be empty; bots often fill it in.
		if ( TCCLite_Settings::get( 'honeypot_enabled', true ) && ! empty( $params['website'] ) ) {
			return rest_ensure_response(
				array(
					'success'   => true,
					'requestId' => 0,
				)
			); // pretend success silently
		}

		$recaptcha_secret = TCCLite_Settings::get( 'recaptcha_secret_key', '' );
		if ( ! empty( $recaptcha_secret ) && ! empty( TCCLite_Settings::get( 'recaptcha_site_key', '' ) ) ) {
			$token = sanitize_text_field( $params['recaptchaToken'] ?? '' );
			if ( ! $this->verify_recaptcha( $token, $recaptcha_secret ) ) {
				return new WP_Error( 'tcclite_recaptcha_failed', __( 'Spam check failed.', 'actie-handel-trip-quote-calculator-lite' ), array( 'status' => 400 ) );
			}
		}

		if ( empty( $params['privacyAccepted'] ) ) {
			return new WP_Error( 'tcclite_privacy_required', __( 'You must agree to the privacy policy.', 'actie-handel-trip-quote-calculator-lite' ), array( 'status' => 400 ) );
		}

		$email = sanitize_email( $params['email'] ?? '' );
		if ( empty( $email ) || ! is_email( $email ) ) {
			return new WP_Error( 'tcclite_invalid_email', __( 'Enter a valid email address.', 'actie-handel-trip-quote-calculator-lite' ), array( 'status' => 400 ) );
		}

		$data = array(
			'customer_name'        => $params['customerName'] ?? '',
			'company'              => $params['company'] ?? '',
			'email'                => $email,
			'phone'                => $params['phone'] ?? '',
			'trip_date'            => $params['tripDate'] ?? '',
			'departure_time'       => $params['departureTime'] ?? '',
			'return_date'          => $params['returnDate'] ?? '',
			'return_time'          => $params['returnTime'] ?? '',
			'passengers'           => $params['passengers'] ?? 0,
			'start_location'       => $params['startLocation'] ?? '',
			'stop_location'        => $params['stopLocation'] ?? '',
			'destination'          => $params['destination'] ?? '',
			'trip_type'            => $params['tripType'] ?? 'single',
			'waiting_time_minutes' => $params['waitingMinutes'] ?? 0,
			'vehicle_selection'    => $params['vehicleSelection'] ?? array(),
			'calculated_price'     => $params['calculatedPrice'] ?? 0,
			'remarks'              => $params['remarks'] ?? '',
		);

		// Server-calculated result always takes precedence over client input.
		$calc_id = sanitize_text_field( $params['calcId'] ?? '' );
		if ( ! empty( $calc_id ) ) {
			$cached = get_transient( 'tcclite_calc_' . $calc_id );
			if ( is_array( $cached ) ) {
				$data['calculated_price'] = $cached['total_price'];
				$data['route_km']         = $cached['route_km'];
				$data['route_minutes']    = $cached['route_minutes'];
				$data['total_km']         = $cached['total_km'];
				$data['total_minutes']    = $cached['total_minutes'];
			}
		}

		$created = TCCLite_Request::create( $data );
		if ( ! $created ) {
			return new WP_Error( 'tcclite_request_failed', __( 'Request could not be saved.', 'actie-handel-trip-quote-calculator-lite' ), array( 'status' => 500 ) );
		}

		TCCLite_Email::send_new_request_notification( $created );

		return rest_ensure_response(
			array(
				'success'   => true,
				'requestId' => (int) $created['id'],
			)
		);
	}

	private function verify_recaptcha( $token, $secret ) {
		if ( empty( $token ) ) {
			return false;
		}
		$response = wp_remote_post(
			'https://www.google.com/recaptcha/api/siteverify',
			array(
				'timeout' => 10,
				'body'    => array(
					'secret'   => $secret,
					'response' => $token,
				),
			)
		);
		if ( is_wp_error( $response ) ) {
			return false;
		}
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		return ! empty( $body['success'] );
	}
}
