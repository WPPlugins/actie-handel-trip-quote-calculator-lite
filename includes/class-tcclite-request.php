<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CRUD and helper functions for quote requests.
 */
class TCCLite_Request {

	/**
	 * Request statuses as slug => translated label.
	 *
	 * @return array
	 */
	public static function statuses() {
		return array(
			'new'         => __( 'New', 'actie-handel-trip-quote-calculator-lite' ),
			'in_progress' => __( 'In progress', 'actie-handel-trip-quote-calculator-lite' ),
			'quoted'      => __( 'Quote sent', 'actie-handel-trip-quote-calculator-lite' ),
			'confirmed'   => __( 'Confirmed', 'actie-handel-trip-quote-calculator-lite' ),
			'rejected'    => __( 'Rejected', 'actie-handel-trip-quote-calculator-lite' ),
			'cancelled'   => __( 'Cancelled', 'actie-handel-trip-quote-calculator-lite' ),
		);
	}

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'tcclite_requests';
	}

	/**
	 * Formatteert een aantal minuten als "2 uur 15 min".
	 */
	public static function format_minutes( $minutes ) {
		$minutes = max( 0, (int) $minutes );
		$hours   = intdiv( $minutes, 60 );
		$rest    = $minutes % 60;

		$t = TCCLite_I18n::get_all();

		if ( $hours > 0 && $rest > 0 ) {
			return sprintf( '%d %s %d %s', $hours, $t['unit_hour'], $rest, $t['unit_minute'] );
		} elseif ( $hours > 0 ) {
			return sprintf( '%d %s', $hours, $t['unit_hour'] );
		}
		return sprintf( '%d %s', $rest, $t['unit_minute'] );
	}

	public static function create( array $data ) {
		global $wpdb;
		$table = self::table();

		$clean = array(
			'customer_name'        => sanitize_text_field( $data['customer_name'] ?? '' ),
			'company'              => sanitize_text_field( $data['company'] ?? '' ),
			'email'                => sanitize_email( $data['email'] ?? '' ),
			'phone'                => sanitize_text_field( $data['phone'] ?? '' ),
			'trip_date'            => ! empty( $data['trip_date'] ) ? sanitize_text_field( $data['trip_date'] ) : null,
			'departure_time'       => ! empty( $data['departure_time'] ) ? sanitize_text_field( $data['departure_time'] ) : null,
			'return_date'          => ! empty( $data['return_date'] ) ? sanitize_text_field( $data['return_date'] ) : null,
			'return_time'          => ! empty( $data['return_time'] ) ? sanitize_text_field( $data['return_time'] ) : null,
			'passengers'           => max( 0, (int) ( $data['passengers'] ?? 0 ) ),
			'start_location'       => sanitize_text_field( $data['start_location'] ?? '' ),
			'stop_location'        => sanitize_text_field( $data['stop_location'] ?? '' ),
			'destination'          => sanitize_text_field( $data['destination'] ?? '' ),
			'trip_type'            => in_array( $data['trip_type'] ?? '', array( 'single', 'return' ), true ) ? $data['trip_type'] : 'single',
			'waiting_time_minutes' => max( 0, (int) ( $data['waiting_time_minutes'] ?? 0 ) ),
			'vehicle_selection'    => wp_json_encode( $data['vehicle_selection'] ?? array() ),
			'calculated_price'     => round( (float) ( $data['calculated_price'] ?? 0 ), 2 ),
			'route_km'             => isset( $data['route_km'] ) ? round( (float) $data['route_km'], 1 ) : null,
			'route_minutes'        => isset( $data['route_minutes'] ) ? max( 0, (int) $data['route_minutes'] ) : null,
			'total_km'             => isset( $data['total_km'] ) ? round( (float) $data['total_km'], 1 ) : null,
			'total_minutes'        => isset( $data['total_minutes'] ) ? max( 0, (int) $data['total_minutes'] ) : null,
			'remarks'              => sanitize_textarea_field( $data['remarks'] ?? '' ),
			'status'               => 'new',
			'public_token'         => self::generate_unique_token(),
			'ip_address'           => self::get_client_ip(),
		);

		$wpdb->insert( $table, $clean ); // phpcs:ignore
		$id = (int) $wpdb->insert_id;

		// Self-heal: if the insert failed (typically a column missing after
		// a plugin update that was never followed by a wp-admin visit),
		// bring the schema up to date and retry once.
		if ( ! $id ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'TCCLite: request insert failed: ' . $wpdb->last_error ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			}
			TCCLite_Activator::force_upgrade();
			$wpdb->insert( $table, $clean ); // phpcs:ignore
			$id = (int) $wpdb->insert_id;
		}

		return $id ? self::get( $id ) : false;
	}

	public static function get( $id ) {
		global $wpdb;
		$table = self::table();
		$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ), ARRAY_A ); // phpcs:ignore
		return self::decorate( $row );
	}

	public static function get_by_token( $token ) {
		global $wpdb;
		if ( empty( $token ) ) {
			return false;
		}
		$table = self::table();
		$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE public_token = %s", sanitize_text_field( $token ) ), ARRAY_A ); // phpcs:ignore
		return self::decorate( $row );
	}

	private static function decorate( $row ) {
		if ( ! $row ) {
			return false;
		}
		$row['vehicle_selection'] = json_decode( $row['vehicle_selection'], true );
		if ( ! is_array( $row['vehicle_selection'] ) ) {
			$row['vehicle_selection'] = array();
		}
		return $row;
	}

	public static function generate_unique_token() {
		global $wpdb;
		$table = self::table();
		do {
			$token  = wp_generate_password( 32, false, false );
			$exists = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE public_token = %s", $token ) ); // phpcs:ignore
		} while ( $exists > 0 );
		return $token;
	}

	public static function get_all_for_export() {
		global $wpdb;
		$table = self::table();
		$rows  = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY created_at DESC", ARRAY_A ); // phpcs:ignore
		return array_map( array( __CLASS__, 'decorate' ), $rows );
	}

	public static function get_paged( $page = 1, $per_page = 20, $status = '' ) {
		global $wpdb;
		$table  = self::table();
		$page   = max( 1, (int) $page );
		$offset = ( $page - 1 ) * $per_page;

		if ( ! empty( $status ) ) {
			$total = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE status = %s", $status ) ); // phpcs:ignore
			$rows  = $wpdb->get_results(
				$wpdb->prepare(
				"SELECT * FROM {$table} WHERE status = %s ORDER BY created_at DESC LIMIT %d OFFSET %d", // phpcs:ignore
					$status,
					$per_page,
					$offset
				),
				ARRAY_A
			);
		} else {
			$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore
			$rows  = $wpdb->get_results(
				$wpdb->prepare(
				"SELECT * FROM {$table} ORDER BY created_at DESC LIMIT %d OFFSET %d", // phpcs:ignore
					$per_page,
					$offset
				),
				ARRAY_A
			);
		}

		return array(
			'rows'  => array_map( array( __CLASS__, 'decorate' ), $rows ),
			'total' => $total,
			'pages' => (int) ceil( $total / $per_page ),
		);
	}

	public static function update_status( $id, $status ) {
		global $wpdb;
		if ( ! array_key_exists( $status, self::statuses() ) ) {
			return false;
		}
		$table = self::table();
		return $wpdb->update( $table, array( 'status' => $status ), array( 'id' => (int) $id ) ); // phpcs:ignore
	}

	public static function delete( $id ) {
		global $wpdb;
		$table = self::table();
		return $wpdb->delete( $table, array( 'id' => (int) $id ) ); // phpcs:ignore
	}

	private static function get_client_ip() {
		$keys = array( 'HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR' );
		foreach ( $keys as $key ) {
			if ( ! empty( $_SERVER[ $key ] ) ) { // phpcs:ignore
				$ip = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ); // phpcs:ignore
				$parts = explode( ',', $ip );
				$ip    = trim( $parts[0] );
				if ( filter_var( $ip, FILTER_VALIDATE_IP ) ) {
					return $ip;
				}
			}
		}
		return '';
	}
}
