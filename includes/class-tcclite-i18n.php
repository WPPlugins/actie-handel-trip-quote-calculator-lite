<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Central text layer for all customer- and operator-facing strings.
 *
 * Strings are translatable through the standard WordPress translation
 * system (text domain actie-handel-trip-quote-calculator-lite). There is no admin screen
 * to customize these texts. (The Pro version adds an admin UI on top of an
 * equivalent class to let these be overridden.)
 *
 * Wording here is kept neutral so it fits both coach/bus and taxi
 * companies (e.g. "Vehicle" rather than "Touringcar", "One way"/"Return"
 * rather than coach-specific terms).
 */
class TCCLite_I18n {

	public static function get_defaults() {
		return array(
			// General
			'wizard_aria_label'          => __( 'Vehicle trip calculator', 'actie-handel-trip-quote-calculator-lite' ),
			'optional_suffix'            => __( '(optional)', 'actie-handel-trip-quote-calculator-lite' ),
			'btn_next'                   => __( 'Next', 'actie-handel-trip-quote-calculator-lite' ),
			'btn_back'                   => __( 'Back', 'actie-handel-trip-quote-calculator-lite' ),
			'error_generic'              => __( 'Something went wrong. Please try again.', 'actie-handel-trip-quote-calculator-lite' ),
			'unit_hour'                  => __( 'hour', 'actie-handel-trip-quote-calculator-lite' ),
			'unit_minute'                => __( 'min', 'actie-handel-trip-quote-calculator-lite' ),
			'unit_km'                    => __( 'km', 'actie-handel-trip-quote-calculator-lite' ),
			'unit_mile'                  => __( 'mi', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 1 — Number of passengers
			'step1_title'                => __( 'Number of passengers', 'actie-handel-trip-quote-calculator-lite' ),
			'step1_question'             => __( 'How many people are travelling?', 'actie-handel-trip-quote-calculator-lite' ),
			'step1_placeholder'          => __( 'e.g. 4', 'actie-handel-trip-quote-calculator-lite' ),
			'error_passengers'           => __( 'Enter a valid number of passengers.', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 2 — Vehicle
			'step2_title'                => __( 'Vehicle', 'actie-handel-trip-quote-calculator-lite' ),
			'step2_aria_label'           => __( 'Available vehicles', 'actie-handel-trip-quote-calculator-lite' ),
			'step2_help'                 => __( 'Based on your number of passengers, we recommend the following option(s).', 'actie-handel-trip-quote-calculator-lite' ),
			'loading_vehicles'           => __( 'Loading available vehicles…', 'actie-handel-trip-quote-calculator-lite' ),
			'vehicle_capacity'           => __( 'max. {count} pax', 'actie-handel-trip-quote-calculator-lite' ),
			'no_vehicles_found'          => __( 'No suitable vehicle found for this number of passengers.', 'actie-handel-trip-quote-calculator-lite' ),
			'error_no_vehicle'           => __( 'Choose your vehicle to continue.', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 3 — Route
			'step3_title'                => __( 'Route', 'actie-handel-trip-quote-calculator-lite' ),
			'label_start'                => __( 'Pickup location', 'actie-handel-trip-quote-calculator-lite' ),
			'label_stop'                 => __( 'Stop', 'actie-handel-trip-quote-calculator-lite' ),
			'label_destination'          => __( 'Destination', 'actie-handel-trip-quote-calculator-lite' ),
			'placeholder_address'        => __( 'Search for an address…', 'actie-handel-trip-quote-calculator-lite' ),
			'error_route'                => __( 'Enter a valid pickup location and destination.', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 4 — Trip type
			'step4_title'                => __( 'Trip type', 'actie-handel-trip-quote-calculator-lite' ),
			'trip_single'                => __( 'One way', 'actie-handel-trip-quote-calculator-lite' ),
			'trip_return'                => __( 'Return', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 5 — Date and time
			'step5_title'                => __( 'Date and time', 'actie-handel-trip-quote-calculator-lite' ),
			'label_trip_date'            => __( 'Trip date', 'actie-handel-trip-quote-calculator-lite' ),
			'label_departure_time'       => __( 'Departure time', 'actie-handel-trip-quote-calculator-lite' ),
			'label_return_date'          => __( 'Return date', 'actie-handel-trip-quote-calculator-lite' ),
			'label_return_time'          => __( 'Preferred return time', 'actie-handel-trip-quote-calculator-lite' ),
			'error_datetime'             => __( 'Enter a valid date and time.', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 6 — Waiting time
			'step6_title'                => __( 'Waiting time', 'actie-handel-trip-quote-calculator-lite' ),
			'label_waiting_hours'        => __( 'Extra waiting time (in hours, e.g. at pickup)', 'actie-handel-trip-quote-calculator-lite' ),
			'step6_help'                 => __( 'For a round trip, the waiting time between the departure time and your preferred return time is already included automatically. Only enter extra waiting time here, for example if the vehicle has to wait longer at pickup.', 'actie-handel-trip-quote-calculator-lite' ),
			'btn_calculate'              => __( 'Calculate price', 'actie-handel-trip-quote-calculator-lite' ),
			'calculating'                => __( 'Calculating…', 'actie-handel-trip-quote-calculator-lite' ),

			// Step 7 — Overview / result
			'step7_title'                => __( 'Overview', 'actie-handel-trip-quote-calculator-lite' ),
			'disclaimer'                 => __( 'This is an indicative price. No rights can be derived from this calculation.', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_passengers'         => __( 'Number of passengers', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_vehicles'           => __( 'Vehicle(s)', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_start'              => __( 'Pickup location', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_stop'               => __( 'Stop', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_destination'        => __( 'Destination', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_trip_type'          => __( 'Trip type', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_departure'          => __( 'Departure', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_duration'           => __( 'Estimated duration', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_distance'           => __( 'Estimated distance', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_round_trip_suffix'  => __( '(round trip)', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_waiting'            => __( 'Extra waiting time', 'actie-handel-trip-quote-calculator-lite' ),
			'summary_waiting_auto'       => __( 'Waiting time (return)', 'actie-handel-trip-quote-calculator-lite' ),
			'btn_request_quote'          => __( 'Request a quote', 'actie-handel-trip-quote-calculator-lite' ),

			// Quote form
			'label_name'                 => __( 'Name', 'actie-handel-trip-quote-calculator-lite' ),
			'label_company'              => __( 'Company name', 'actie-handel-trip-quote-calculator-lite' ),
			'label_email'                => __( 'Email address', 'actie-handel-trip-quote-calculator-lite' ),
			'label_phone'                => __( 'Phone number', 'actie-handel-trip-quote-calculator-lite' ),
			'label_remarks'              => __( 'Remarks', 'actie-handel-trip-quote-calculator-lite' ),
			'label_privacy_prefix'       => __( 'I agree to the', 'actie-handel-trip-quote-calculator-lite' ),
			'label_privacy_link_text'    => __( 'privacy policy', 'actie-handel-trip-quote-calculator-lite' ),
			'btn_submit_quote'           => __( 'Send request', 'actie-handel-trip-quote-calculator-lite' ),

			// Confirmation
			'confirmation_title'         => __( 'Thank you for your request!', 'actie-handel-trip-quote-calculator-lite' ),
			'confirmation_text'          => __( 'We will get back to you as soon as possible.', 'actie-handel-trip-quote-calculator-lite' ),

			// Email to the operator
			'email_subject'              => __( 'New trip request – {date}', 'actie-handel-trip-quote-calculator-lite' ),
			'email_heading'              => __( 'New quote request', 'actie-handel-trip-quote-calculator-lite' ),
			'email_section_customer'     => __( 'Customer details', 'actie-handel-trip-quote-calculator-lite' ),
			'email_section_trip'         => __( 'Trip details', 'actie-handel-trip-quote-calculator-lite' ),
			'email_section_route'        => __( 'Route', 'actie-handel-trip-quote-calculator-lite' ),
			'email_section_vehicle'      => __( 'Vehicle', 'actie-handel-trip-quote-calculator-lite' ),
			'email_section_price'        => __( 'Indicative price', 'actie-handel-trip-quote-calculator-lite' ),
			'email_section_remarks'      => __( 'Remarks', 'actie-handel-trip-quote-calculator-lite' ),
			'email_label_total_distance' => __( 'Total distance (incl. home base)', 'actie-handel-trip-quote-calculator-lite' ),
			'email_label_route_distance' => __( 'Route distance', 'actie-handel-trip-quote-calculator-lite' ),
			'email_label_route_duration' => __( 'Route duration', 'actie-handel-trip-quote-calculator-lite' ),

			// PDF quote
			'pdf_requested_on'           => __( 'Requested on', 'actie-handel-trip-quote-calculator-lite' ),
			'pdf_print_button'           => __( 'Print / Save as PDF', 'actie-handel-trip-quote-calculator-lite' ),
			'pdf_total_distance_label'   => __( 'Total distance (incl. home base)', 'actie-handel-trip-quote-calculator-lite' ),
		);
	}

	public static function get_categories() {
		return array(
			'General'                    => array(
				'wizard_aria_label',
				'optional_suffix',
				'btn_next',
				'btn_back',
				'error_generic',
				'unit_hour',
				'unit_minute',
				'unit_km',
				'unit_mile',
			),
			'Step 1 — Passengers'        => array(
				'step1_title',
				'step1_question',
				'step1_placeholder',
				'error_passengers',
			),
			'Step 2 — Vehicle'           => array(
				'step2_title',
				'step2_aria_label',
				'step2_help',
				'loading_vehicles',
				'vehicle_capacity',
				'no_vehicles_found',
				'error_no_vehicle',
			),
			'Step 3 — Route'             => array(
				'step3_title',
				'label_start',
				'label_stop',
				'label_destination',
				'placeholder_address',
				'error_route',
			),
			'Step 4 — Trip type'         => array(
				'step4_title',
				'trip_single',
				'trip_return',
			),
			'Step 5 — Date and time'     => array(
				'step5_title',
				'label_trip_date',
				'label_departure_time',
				'label_return_date',
				'label_return_time',
				'error_datetime',
			),
			'Step 6 — Waiting time'      => array(
				'step6_title',
				'label_waiting_hours',
				'step6_help',
				'btn_calculate',
				'calculating',
			),
			'Step 7 — Overview / result' => array(
				'step7_title',
				'disclaimer',
				'summary_passengers',
				'summary_vehicles',
				'summary_start',
				'summary_stop',
				'summary_destination',
				'summary_trip_type',
				'summary_departure',
				'summary_duration',
				'summary_distance',
				'summary_round_trip_suffix',
				'summary_waiting',
				'summary_waiting_auto',
				'btn_request_quote',
			),
			'Quote form'                 => array(
				'label_name',
				'label_company',
				'label_email',
				'label_phone',
				'label_remarks',
				'label_privacy_prefix',
				'label_privacy_link_text',
				'btn_submit_quote',
			),
			'Confirmation'               => array(
				'confirmation_title',
				'confirmation_text',
			),
			'Email to the operator'      => array(
				'email_subject',
				'email_heading',
				'email_section_customer',
				'email_section_trip',
				'email_section_route',
				'email_section_vehicle',
				'email_section_price',
				'email_section_remarks',
				'email_label_total_distance',
				'email_label_route_distance',
				'email_label_route_duration',
			),
			'PDF quote'                  => array(
				'pdf_requested_on',
				'pdf_print_button',
				'pdf_total_distance_label',
			),
		);
	}

	/**
	 * Lite has no translation-override capability: always return the
	 * (translated) defaults.
	 */
	public static function get_all() {
		return self::get_defaults();
	}

	public static function get( $key ) {
		$all = self::get_all();
		return $all[ $key ] ?? $key;
	}

	/**
	 * Fetch a string and replace {placeholders} with the given values.
	 * E.g. get_formatted( 'email_subject', [ 'date' => '2026-01-01' ] )
	 */
	public static function get_formatted( $key, array $replacements = array() ) {
		$value = self::get( $key );
		foreach ( $replacements as $placeholder => $replacement ) {
			$value = str_replace( '{' . $placeholder . '}', $replacement, $value );
		}
		return $value;
	}

	/**
	 * Only the strings the public wizard JS needs.
	 */
	public static function get_for_wizard_js() {
		$t = self::get_all();
		return array(
			'optional_suffix'           => $t['optional_suffix'],
			'btn_next'                  => $t['btn_next'],
			'btn_back'                  => $t['btn_back'],
			'error_generic'             => $t['error_generic'],
			'unit_hour'                 => $t['unit_hour'],
			'unit_minute'               => $t['unit_minute'],
			'unit_km'                   => $t['unit_km'],
			'unit_mile'                 => $t['unit_mile'],
			'error_passengers'          => $t['error_passengers'],
			'loading_vehicles'          => $t['loading_vehicles'],
			'vehicle_capacity'          => $t['vehicle_capacity'],
			'no_vehicles_found'         => $t['no_vehicles_found'],
			'error_no_vehicle'          => $t['error_no_vehicle'],
			'error_route'               => $t['error_route'],
			'trip_single'               => $t['trip_single'],
			'trip_return'               => $t['trip_return'],
			'error_datetime'            => $t['error_datetime'],
			'btn_calculate'             => $t['btn_calculate'],
			'calculating'               => $t['calculating'],
			'summary_passengers'        => $t['summary_passengers'],
			'summary_vehicles'          => $t['summary_vehicles'],
			'summary_start'             => $t['summary_start'],
			'summary_stop'              => $t['summary_stop'],
			'summary_destination'       => $t['summary_destination'],
			'summary_trip_type'         => $t['summary_trip_type'],
			'summary_departure'         => $t['summary_departure'],
			'summary_duration'          => $t['summary_duration'],
			'summary_distance'          => $t['summary_distance'],
			'summary_round_trip_suffix' => $t['summary_round_trip_suffix'],
			'summary_waiting'           => $t['summary_waiting'],
			'summary_waiting_auto'      => $t['summary_waiting_auto'],
			'step6_help'                => $t['step6_help'],
			'label_return_date'         => $t['label_return_date'],
			'label_return_time'         => $t['label_return_time'],
			'btn_request_quote'         => $t['btn_request_quote'],
		);
	}
}
