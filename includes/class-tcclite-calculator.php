<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The plugin's calculation core. Turns route information and vehicle
 * rates into an indicative price, without ever returning the internal
 * rate parameters or the home base location to the end user.
 */
class TCCLite_Calculator {

	/**
	 * @param array $args {
	 *   @type string $start_location
	 *   @type string $stop_location   (optional)
	 *   @type string $destination
	 *   @type string $trip_type       'single' | 'return'
	 *   @type string $departure_date  (optional, 'YYYY-MM-DD')
	 *   @type string $departure_time  (optional, 'HH:MM')
	 *   @type string $return_date     (optional, 'YYYY-MM-DD'; the return
	 *                                 may fall on a later date than the
	 *                                 departure for multi-day trips)
	 *   @type string $return_time     (optional, 'HH:MM')
	 *   @type int    $waiting_minutes Extra waiting time on top of the
	 *                                 automatically-calculated return
	 *                                 waiting time (e.g. waiting at
	 *                                 departure), NOT the full wait.
	 *   @type array  $vehicles        [ vehicle_id => count ]
	 * }
	 * @return array|WP_Error
	 */
	public static function calculate( array $args ) {
		$start         = trim( $args['start_location'] ?? '' );
		$stop          = trim( $args['stop_location'] ?? '' );
		$destination   = trim( $args['destination'] ?? '' );
		$trip_type     = ( 'return' === ( $args['trip_type'] ?? 'single' ) ) ? 'return' : 'single';
		$extra_waiting = max( 0, (int) ( $args['waiting_minutes'] ?? 0 ) );
		$vehicle_ids   = is_array( $args['vehicles'] ?? null ) ? $args['vehicles'] : array();

		// For a return trip, the time the vehicle waits at the destination
		// between the outbound arrival and the return departure is billable
		// waiting time by default — it is the difference between the
		// departure time and the requested return time. The "waiting time"
		// field in the wizard is on top of this and only covers EXTRA
		// waiting time (e.g. the vehicle already has to wait at departure).
		$auto_waiting_minutes = 0;
		if ( 'return' === $trip_type ) {
			$auto_waiting_minutes = self::minutes_between(
				$args['departure_date'] ?? '',
				$args['departure_time'] ?? '',
				$args['return_date'] ?? '',
				$args['return_time'] ?? ''
			);
		}
		$waiting_min = $auto_waiting_minutes + $extra_waiting;

		if ( empty( $start ) || empty( $destination ) ) {
			return new WP_Error( 'tcclite_missing_route', __( 'Departure location and destination are required.', 'actie-handel-trip-quote-calculator-lite' ) );
		}
		if ( empty( $vehicle_ids ) ) {
			return new WP_Error( 'tcclite_missing_vehicle', __( 'Select at least one vehicle.', 'actie-handel-trip-quote-calculator-lite' ) );
		}

		// The route as the customer actually travels it (without any home
		// base) — this is what we show to the customer as "distance/duration".
		$customer_route = TCCLite_Google_Maps::get_route( $start, $destination, $stop );
		if ( is_wp_error( $customer_route ) ) {
			return $customer_route;
		}

		$route_multiplier = ( 'return' === $trip_type ) ? 2 : 1;
		$route_meters     = $customer_route['distance_meters'] * $route_multiplier;
		$route_seconds    = $customer_route['duration_seconds'] * $route_multiplier;

		$time_rounding = TCCLite_Settings::get( 'time_rounding', 'none' );
		$results       = array();
		$total_price   = 0.0;
		$waive_return  = (bool) TCCLite_Settings::get( 'waive_return_startup', true );
		$legs_cache    = array();
		$total_meters  = 0;
		$total_seconds = 0;

		foreach ( $vehicle_ids as $vehicle_id => $count ) {
			$count = max( 0, (int) $count );
			if ( 0 === $count ) {
				continue;
			}
			$vehicle = TCCLite_Vehicle::get( (int) $vehicle_id );
			if ( ! $vehicle ) {
				continue;
			}

			// Home base is configured PER VEHICLE. When it is empty, no
			// travel to/from a depot is charged: only the customer's own
			// route counts (taxi-style pricing).
			$home_base = trim( (string) ( $vehicle['home_base_address'] ?? '' ) );
			if ( ! isset( $legs_cache[ $home_base ] ) ) {
				$legs = self::route_legs( $home_base, $start, $stop, $destination, $trip_type, $customer_route );
				if ( is_wp_error( $legs ) ) {
					return $legs;
				}
				$legs_cache[ $home_base ] = $legs;
			}
			$legs = $legs_cache[ $home_base ];

			$leg_meters  = $legs['outbound']['distance_meters'] + $legs['return']['distance_meters'];
			$leg_seconds = $legs['outbound']['duration_seconds'] + $legs['return']['duration_seconds'];
			if ( $leg_meters > $total_meters ) {
				$total_meters  = $leg_meters;
				$total_seconds = $leg_seconds;
			}

			$price = self::price_for_single_vehicle(
				$vehicle,
				$legs['outbound']['distance_meters'],
				$legs['outbound']['duration_seconds'],
				$legs['return']['distance_meters'],
				$legs['return']['duration_seconds'],
				$waiting_min,
				$trip_type,
				$waive_return
			);

			$price_for_count = $price * $count;
			$total_price    += $price_for_count;

			$results[] = array(
				'vehicle_id' => (int) $vehicle['id'],
				'name'       => $vehicle['name'],
				'count'      => $count,
				'unit_price' => round( $price, 2 ),
				'subtotal'   => round( $price_for_count, 2 ),
				// Operator-only diagnostics (never sent to the customer).
				'breakdown'  => array(
					'home_base'        => $home_base,
					'outbound_km'      => round( $legs['outbound']['distance_meters'] / 1000, 1 ),
					'outbound_minutes' => (int) round( $legs['outbound']['duration_seconds'] / 60 ),
					'return_km'        => round( $legs['return']['distance_meters'] / 1000, 1 ),
					'return_minutes'   => (int) round( $legs['return']['duration_seconds'] / 60 ),
				),
			);
		}

		$total_seconds = self::apply_rounding( $total_seconds, $time_rounding );

		if ( empty( $results ) ) {
			return new WP_Error( 'tcclite_invalid_vehicles', __( 'No valid vehicles selected.', 'actie-handel-trip-quote-calculator-lite' ) );
		}

		return array(
			'total_price'                => round( $total_price, 2 ),
			'currency'                   => 'EUR',
			'trip_type'                  => $trip_type,
			'vehicles'                   => $results,
			'estimated_duration_seconds' => $total_seconds,
			'route_km'                   => round( $route_meters / 1000, 1 ),
			'route_minutes'              => (int) round( $route_seconds / 60 ),
			'total_km'                   => round( $total_meters / 1000, 1 ),
			'total_minutes'              => (int) round( $total_seconds / 60 ),
			'auto_waiting_minutes'       => $auto_waiting_minutes,
			'extra_waiting_minutes'      => $extra_waiting,
			'waiting_minutes'            => $waiting_min,
		);
	}

	/**
	 * Minutes between a departure date+time and a return date+time. The
	 * return may fall on a later calendar date (multi-day trips) — when
	 * both dates are supplied, the real elapsed time between them is used.
	 *
	 * Falls back to a same-day/next-day assumption (based on time of day
	 * only, wrapping to the next day if the return time is earlier than
	 * the departure time) when no usable dates are supplied, for backward
	 * compatibility with older clients that only send times.
	 */
	private static function minutes_between( $departure_date, $departure_time, $return_date, $return_time ) {
		$departure_time = trim( (string) $departure_time );
		$return_time    = trim( (string) $return_time );

		if ( '' === $departure_time || '' === $return_time ) {
			return 0;
		}
		if ( ! preg_match( '/^(\d{1,2}):(\d{2})$/', $departure_time, $d ) ) {
			return 0;
		}
		if ( ! preg_match( '/^(\d{1,2}):(\d{2})$/', $return_time, $r ) ) {
			return 0;
		}

		$departure_date = trim( (string) $departure_date );
		$return_date    = trim( (string) $return_date );

		if ( '' !== $departure_date && '' !== $return_date ) {
			$start_ts = strtotime( $departure_date . ' ' . $departure_time );
			$end_ts   = strtotime( $return_date . ' ' . $return_time );
			if ( false !== $start_ts && false !== $end_ts ) {
				return max( 0, (int) round( ( $end_ts - $start_ts ) / 60 ) );
			}
		}

		// No usable dates: fall back to a time-of-day-only comparison.
		$departure_minutes = ( (int) $d[1] * 60 ) + (int) $d[2];
		$return_minutes    = ( (int) $r[1] * 60 ) + (int) $r[2];

		$diff = $return_minutes - $departure_minutes;
		if ( $diff < 0 ) {
			$diff += 24 * 60;
		}

		return max( 0, $diff );
	}

	/**
	 * Route legs that determine the price for one vehicle.
	 *
	 * With a home base: home base -> (start, stop) -> destination, and back
	 * to the home base (a return trip goes back via the pickup location). Without a home base: only the customer's own route
	 * (and, for a return trip, the same route back); nothing for a single
	 * trip's way back.
	 */
	private static function route_legs( $home_base, $start, $stop, $destination, $trip_type, array $customer_route ) {
		$zero = array(
			'distance_meters'  => 0,
			'duration_seconds' => 0,
		);

		if ( '' === $home_base ) {
			return array(
				'outbound' => $customer_route,
				'return'   => ( 'return' === $trip_type ) ? $customer_route : $zero,
			);
		}

		$outbound = TCCLite_Google_Maps::get_route( $home_base, $destination, self::build_outbound_waypoint( $start, $stop ) );
		if ( is_wp_error( $outbound ) ) {
			return $outbound;
		}

		if ( 'return' === $trip_type ) {
			// Return trip: home base -> pickup -> destination -> pickup -> home base.
			// The vehicle drives back via the pickup location (and the stop, if any).
			$back_via = ! empty( $stop ) ? $stop . '|' . $start : $start;
			$return   = TCCLite_Google_Maps::get_route( $destination, $home_base, $back_via );
		} else {
			$return = TCCLite_Google_Maps::get_route( $destination, $home_base );
		}
		if ( is_wp_error( $return ) ) {
			return $return;
		}

		return array(
			'outbound' => $outbound,
			'return'   => $return,
		);
	}

	private static function build_outbound_waypoint( $start, $stop ) {
		// The outbound trip from the home base runs via the customer's
		// departure location, and an optional stop, to the destination.
		if ( ! empty( $stop ) ) {
			return $start . '|' . $stop;
		}
		return $start;
	}

	/**
	 * Determines the rounded trip duration in seconds according to the setting.
	 */
	private static function apply_rounding( $seconds, $mode ) {
		$minutes_map = array(
			'15' => 15,
			'30' => 30,
			'60' => 60,
		);
		if ( ! isset( $minutes_map[ $mode ] ) ) {
			return $seconds;
		}
		$chunk = $minutes_map[ $mode ] * 60;
		return (int) ( ceil( $seconds / $chunk ) * $chunk );
	}

	/**
	 * Price calculation for a single vehicle, including outbound and (if
	 * applicable) return trip, waiting time and return discount.
	 */
	private static function price_for_single_vehicle(
		array $vehicle,
		$outbound_meters,
		$outbound_seconds,
		$return_meters,
		$return_seconds,
		$waiting_minutes,
		$trip_type,
		$waive_return_startup
	) {
		$km_price      = (float) $vehicle['km_price'];
		$hourly_price  = (float) $vehicle['hourly_price'];
		$startup_cost  = (float) $vehicle['startup_cost'];
		$waiting_price = (float) $vehicle['waiting_price'];

		$outbound_km    = $outbound_meters / 1000;
		$outbound_hours = $outbound_seconds / 3600;

		$price  = $startup_cost + ( $outbound_km * $km_price ) + ( $outbound_hours * $hourly_price );
		$price += ( $waiting_minutes / 60 ) * $waiting_price;

		if ( 'return' === $trip_type ) {
			$return_km_price     = (float) $vehicle['return_km_price'];
			$return_hourly_price = (float) $vehicle['return_hourly_price'];
			$return_startup      = $waive_return_startup ? 0.0 : (float) $vehicle['return_startup_cost'];

			$return_km    = $return_meters / 1000;
			$return_hours = $return_seconds / 3600;

			$return_price = $return_startup + ( $return_km * $return_km_price ) + ( $return_hours * $return_hourly_price );

			$discount_type  = $vehicle['return_discount_type'] ?? 'percentage';
			$discount_value = (float) ( $vehicle['return_discount_value'] ?? 0 );

			if ( $discount_value > 0 ) {
				if ( 'percentage' === $discount_type ) {
					$return_price -= $return_price * ( $discount_value / 100 );
				} else {
					$return_price -= $discount_value;
				}
				$return_price = max( 0, $return_price );
			}

			$price += $return_price;
		} else {
			// Single trip: the operator still drives back to the home base,
			// but this is charged at the separate "return" rates so a single
			// trip isn't unnecessarily expensive for the customer.
			$return_km_price     = (float) TCCLite_Settings::get( 'return_km_price', $vehicle['return_km_price'] );
			$return_hourly_price = (float) TCCLite_Settings::get( 'return_hourly_price', $vehicle['return_hourly_price'] );

			$return_km    = $return_meters / 1000;
			$return_hours = $return_seconds / 3600;

			$price += ( $return_km * $return_km_price ) + ( $return_hours * $return_hourly_price );
		}

		return max( 0, $price );
	}
}
