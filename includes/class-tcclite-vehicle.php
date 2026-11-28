<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CRUD layer for vehicles (vehicle types) and their rate parameters.
 */
class TCCLite_Vehicle {

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'tcclite_vehicles';
	}

	/**
	 * Actieve voertuigen, eventueel gefilterd op minimale capaciteit.
	 */
	public static function get_active( $min_capacity = null ) {
		global $wpdb;
		$table = self::table();

		if ( null !== $min_capacity ) {
			$sql = $wpdb->prepare(
				"SELECT * FROM {$table} WHERE active = 1 AND capacity >= %d ORDER BY sort_order ASC, capacity ASC", // phpcs:ignore
				(int) $min_capacity
			);
		} else {
			$sql = "SELECT * FROM {$table} WHERE active = 1 ORDER BY sort_order ASC, capacity ASC"; // phpcs:ignore
		}

		return $wpdb->get_results( $sql, ARRAY_A ); // phpcs:ignore
	}

	public static function get_all() {
		global $wpdb;
		$table = self::table();
		return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY sort_order ASC, id ASC", ARRAY_A ); // phpcs:ignore
	}

	public static function get( $id ) {
		global $wpdb;
		$table = self::table();
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", (int) $id ), ARRAY_A ); // phpcs:ignore
	}

	public static function get_many( array $ids ) {
		global $wpdb;
		if ( empty( $ids ) ) {
			return array();
		}
		$table        = self::table();
		$ids          = array_map( 'intval', $ids );
		$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
		$sql          = $wpdb->prepare( "SELECT * FROM {$table} WHERE id IN ({$placeholders})", $ids ); // phpcs:ignore
		return $wpdb->get_results( $sql, ARRAY_A ); // phpcs:ignore
	}

	public static function create( array $data ) {
		global $wpdb;
		$table = self::table();
		$clean = self::sanitize( $data );
		$wpdb->insert( $table, $clean ); // phpcs:ignore
		return (int) $wpdb->insert_id;
	}

	public static function update( $id, array $data ) {
		global $wpdb;
		$table = self::table();
		$clean = self::sanitize( $data );
		return $wpdb->update( $table, $clean, array( 'id' => (int) $id ) ); // phpcs:ignore
	}

	public static function delete( $id ) {
		global $wpdb;
		$table = self::table();
		return $wpdb->delete( $table, array( 'id' => (int) $id ) ); // phpcs:ignore
	}

	public static function set_active( $id, $active ) {
		global $wpdb;
		$table = self::table();
		return $wpdb->update( $table, array( 'active' => $active ? 1 : 0 ), array( 'id' => (int) $id ) ); // phpcs:ignore
	}

	private static function sanitize( array $data ) {
		$clean = array();

		if ( isset( $data['name'] ) ) {
			$clean['name'] = sanitize_text_field( $data['name'] );
		}
		if ( isset( $data['home_base_address'] ) ) {
			$clean['home_base_address'] = mb_substr( sanitize_text_field( $data['home_base_address'] ), 0, 255 );
		}
		if ( isset( $data['badge_text'] ) ) {
			$clean['badge_text'] = mb_substr( sanitize_text_field( $data['badge_text'] ), 0, 100 );
		}
		if ( isset( $data['capacity'] ) ) {
			$clean['capacity'] = max( 1, (int) $data['capacity'] );
		}

		$decimal_fields = array(
			'km_price',
			'hourly_price',
			'startup_cost',
			'waiting_price',
			'return_startup_cost',
			'return_km_price',
			'return_hourly_price',
			'return_discount_value',
		);
		foreach ( $decimal_fields as $field ) {
			if ( isset( $data[ $field ] ) ) {
				$clean[ $field ] = round( (float) str_replace( ',', '.', $data[ $field ] ), 2 );
			}
		}

		if ( isset( $data['return_discount_type'] ) ) {
			$clean['return_discount_type'] = in_array( $data['return_discount_type'], array( 'percentage', 'fixed' ), true )
				? $data['return_discount_type']
				: 'percentage';
		}

		if ( isset( $data['sort_order'] ) ) {
			$clean['sort_order'] = (int) $data['sort_order'];
		}
		if ( isset( $data['active'] ) ) {
			$clean['active'] = $data['active'] ? 1 : 0;
		}

		return $clean;
	}

	/**
	 * Helper om te bepalen of een combinatie van gekozen voertuigen genoeg
	 * totale capaciteit biedt voor het aantal gasten.
	 *
	 * @param array $vehicle_ids_with_counts [ vehicle_id => aantal ].
	 */
	public static function total_capacity( array $vehicle_ids_with_counts ) {
		$total    = 0;
		$vehicles = self::get_many( array_keys( $vehicle_ids_with_counts ) );
		$by_id    = array();
		foreach ( $vehicles as $v ) {
			$by_id[ (int) $v['id'] ] = $v;
		}
		foreach ( $vehicle_ids_with_counts as $id => $count ) {
			if ( isset( $by_id[ (int) $id ] ) ) {
				$total += (int) $by_id[ (int) $id ]['capacity'] * (int) $count;
			}
		}
		return $total;
	}
}
