<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Centrale weergave-opmaak voor bedragen en afstanden, zodat het
 * configureerbare valutasymbool en de afstandseenheid (km/mijl) overal
 * consistent worden toegepast.
 *
 * Let op: dit beïnvloedt alleen de PRESENTATIE. De interne calculatie
 * (TCCLite_Calculator) rekent en slaat altijd op in kilometers; tarieven zijn
 * en blijven ingesteld als prijs-per-kilometer, ongeacht deze instelling.
 */
class TCCLite_Format {

	const KM_TO_MILES = 0.621371;

	public static function currency( $amount ) {
		$symbol = TCCLite_Settings::get( 'currency_symbol', '€' );
		return $symbol . ' ' . number_format_i18n( (float) $amount, 2 );
	}

	/**
	 * Zet een afstand in kilometer om naar de ingestelde weergave-eenheid
	 * (kilometer blijft kilometer; bij "mijl" wordt omgerekend).
	 */
	public static function distance_value( $km ) {
		$km   = (float) $km;
		$unit = TCCLite_Settings::get( 'distance_unit', 'km' );
		if ( 'mi' === $unit ) {
			return round( $km * self::KM_TO_MILES, 1 );
		}
		return round( $km, 1 );
	}

	public static function distance_unit_label() {
		$unit = TCCLite_Settings::get( 'distance_unit', 'km' );
		$t    = TCCLite_I18n::get_all();
		return ( 'mi' === $unit ) ? ( $t['unit_mile'] ?? 'mijl' ) : $t['unit_km'];
	}

	/**
	 * Geformatteerde afstand inclusief eenheid, bijv. "204.3 km" of "127.0 mijl".
	 */
	public static function distance( $km ) {
		if ( null === $km || '' === $km ) {
			return '';
		}
		return self::distance_value( $km ) . ' ' . self::distance_unit_label();
	}
}
