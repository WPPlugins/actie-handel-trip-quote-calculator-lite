<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Server-side afhandeling van Google Maps Directions API aanroepen.
 * Gebruikt altijd de server-side (nooit publiek zichtbare) API-sleutel.
 */
class TCCLite_Google_Maps {

	const ENDPOINT = 'https://maps.googleapis.com/maps/api/directions/json';

	/**
	 * Berekent een route tussen origin en destination, optioneel via een
	 * tussenstop (waypoint).
	 *
	 * @return array|WP_Error [ 'distance_meters' => int, 'duration_seconds' => int ]
	 */
	public static function get_route( $origin, $destination, $waypoint = '' ) {
		$api_key = TCCLite_Settings::get_google_server_key();

		if ( empty( $api_key ) ) {
			return new WP_Error( 'tcclite_no_api_key', __( 'No Google Maps server key configured.', 'actie-handel-trip-quote-calculator-lite' ) );
		}
		if ( empty( $origin ) || empty( $destination ) ) {
			return new WP_Error( 'tcclite_missing_location', __( 'Departure or destination location is missing.', 'actie-handel-trip-quote-calculator-lite' ) );
		}

		$args = array(
			'origin'      => $origin,
			'destination' => $destination,
			'key'         => $api_key,
			'mode'        => 'driving',
			'region'      => 'nl',
		);
		if ( ! empty( $waypoint ) ) {
			$args['waypoints'] = $waypoint;
		}

		$url = add_query_arg( array_map( 'rawurlencode', $args ), self::ENDPOINT );

		$response = wp_remote_get( $url, array( 'timeout' => 15 ) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			return new WP_Error( 'tcclite_maps_http_error', sprintf( /* translators: %s: HTTP status code */ __( 'Google Maps API returned an error code: %s', 'actie-handel-trip-quote-calculator-lite' ), $code ) );
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( empty( $body['status'] ) || 'OK' !== $body['status'] || empty( $body['routes'][0]['legs'] ) ) {
			$status = $body['status'] ?? 'onbekend';
			return new WP_Error( 'tcclite_maps_no_route', sprintf( /* translators: %s: Google Directions status */ __( 'No route found (status: %s).', 'actie-handel-trip-quote-calculator-lite' ), $status ) );
		}

		$legs             = $body['routes'][0]['legs'];
		$distance_meters  = 0;
		$duration_seconds = 0;
		foreach ( $legs as $leg ) {
			$distance_meters  += (int) ( $leg['distance']['value'] ?? 0 );
			$duration_seconds += (int) ( $leg['duration']['value'] ?? 0 );
		}

		return array(
			'distance_meters'  => $distance_meters,
			'duration_seconds' => $duration_seconds,
		);
	}
}
