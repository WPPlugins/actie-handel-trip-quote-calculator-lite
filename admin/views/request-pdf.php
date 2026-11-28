<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * @var array $r
 * @var array $t  TCCLite_I18n::get_all()
 */
$tcclite_trip_type_label = ( 'return' === $r['trip_type'] ) ? $t['trip_return'] : $t['trip_single'];
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<title><?php /* translators: %s: request number */ printf( esc_html__( 'Quote Request #%s', 'actie-handel-trip-quote-calculator-lite' ), esc_html( $r['id'] ) ); ?></title>
	<?php
	wp_enqueue_style( 'tcclite-admin', TCCLITE_PLUGIN_URL . 'admin/css/tcclite-admin.css', array(), TCCLITE_VERSION );
	wp_print_styles( 'tcclite-admin' );
	wp_print_inline_script_tag( 'window.onload = function () { window.print(); };' );
	?>
</head>
<body class="tcclite-pdf-page">
	<p class="tcclite-pdf-print-button">
		<button onclick="window.print()"><?php echo esc_html( $t['pdf_print_button'] ); ?></button>
	</p>

	<h1><?php /* translators: %s: request number */ printf( esc_html__( 'Quote Request #%s', 'actie-handel-trip-quote-calculator-lite' ), esc_html( $r['id'] ) ); ?></h1>
	<p><?php echo esc_html( $t['pdf_requested_on'] ); ?>: <?php echo esc_html( $r['created_at'] ); ?></p>

	<h2><?php echo esc_html( $t['email_section_customer'] ); ?></h2>
	<table>
		<tr><th><?php echo esc_html( $t['label_name'] ); ?></th><td><?php echo esc_html( $r['customer_name'] ); ?></td></tr>
		<?php if ( ! empty( $r['company'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['label_company'] ); ?></th><td><?php echo esc_html( $r['company'] ); ?></td></tr>
		<?php endif; ?>
		<tr><th><?php echo esc_html( $t['label_email'] ); ?></th><td><?php echo esc_html( $r['email'] ); ?></td></tr>
		<?php if ( ! empty( $r['phone'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['label_phone'] ); ?></th><td><?php echo esc_html( $r['phone'] ); ?></td></tr>
		<?php endif; ?>
	</table>

	<h2><?php echo esc_html( $t['email_section_trip'] ); ?></h2>
	<table>
		<tr><th><?php echo esc_html( $t['label_trip_date'] ); ?></th><td><?php echo esc_html( $r['trip_date'] ); ?></td></tr>
		<tr><th><?php echo esc_html( $t['label_departure_time'] ); ?></th><td><?php echo esc_html( $r['departure_time'] ); ?></td></tr>
		<?php if ( 'return' === $r['trip_type'] && ! empty( $r['return_time'] ) ) : ?>
			<?php if ( ! empty( $r['return_date'] ) && $r['return_date'] !== $r['trip_date'] ) : ?>
				<tr><th><?php echo esc_html( $t['label_return_date'] ); ?></th><td><?php echo esc_html( $r['return_date'] ); ?></td></tr>
			<?php endif; ?>
			<tr><th><?php echo esc_html( $t['label_return_time'] ); ?></th><td><?php echo esc_html( $r['return_time'] ); ?></td></tr>
		<?php endif; ?>
		<tr><th><?php echo esc_html( $t['summary_passengers'] ); ?></th><td><?php echo esc_html( $r['passengers'] ); ?></td></tr>
		<tr><th><?php echo esc_html( $t['summary_trip_type'] ); ?></th><td><?php echo esc_html( $tcclite_trip_type_label ); ?></td></tr>
		<?php if ( ! empty( $r['waiting_time_minutes'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['summary_waiting'] ); ?></th><td><?php echo esc_html( round( $r['waiting_time_minutes'] / 60, 1 ) ); ?> <?php echo esc_html( $t['unit_hour'] ); ?></td></tr>
		<?php endif; ?>
		<?php if ( ! empty( $r['route_km'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['email_label_route_distance'] ); ?></th><td><?php echo esc_html( TCCLite_Format::distance( $r['route_km'] ) ); ?></td></tr>
		<?php endif; ?>
		<?php if ( ! empty( $r['route_minutes'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['email_label_route_duration'] ); ?></th><td><?php echo esc_html( TCCLite_Request::format_minutes( $r['route_minutes'] ) ); ?></td></tr>
		<?php endif; ?>
		<?php if ( ! empty( $r['total_km'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['pdf_total_distance_label'] ); ?></th><td><?php echo esc_html( TCCLite_Format::distance( $r['total_km'] ) ); ?></td></tr>
		<?php endif; ?>
	</table>

	<h2><?php echo esc_html( $t['email_section_route'] ); ?></h2>
	<table>
		<tr><th><?php echo esc_html( $t['summary_start'] ); ?></th><td><?php echo esc_html( $r['start_location'] ); ?></td></tr>
		<?php if ( ! empty( $r['stop_location'] ) ) : ?>
			<tr><th><?php echo esc_html( $t['summary_stop'] ); ?></th><td><?php echo esc_html( $r['stop_location'] ); ?></td></tr>
		<?php endif; ?>
		<tr><th><?php echo esc_html( $t['summary_destination'] ); ?></th><td><?php echo esc_html( $r['destination'] ); ?></td></tr>
	</table>

	<?php if ( ! empty( $r['vehicle_selection'] ) ) : ?>
		<h2><?php echo esc_html( $t['email_section_vehicle'] ); ?></h2>
		<table>
			<?php foreach ( (array) $r['vehicle_selection'] as $tcclite_v ) : ?>
				<tr><td><?php echo esc_html( ( $tcclite_v['count'] ?? '' ) . 'x ' . ( $tcclite_v['name'] ?? '' ) ); ?></td></tr>
			<?php endforeach; ?>
		</table>
	<?php endif; ?>

	<h2><?php echo esc_html( $t['email_section_price'] ); ?></h2>
	<p><?php echo esc_html( TCCLite_Format::currency( $r['calculated_price'] ) ); ?></p>

	<?php if ( ! empty( $r['remarks'] ) ) : ?>
		<h2><?php echo esc_html( $t['email_section_remarks'] ); ?></h2>
		<p><?php echo nl2br( esc_html( $r['remarks'] ) ); ?></p>
	<?php endif; ?>
</body>
</html>
