<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sends emails to the operator (admin) on new requests, and sends test
 * emails from the settings screen.
 *
 * Prefers the WooCommerce mailer (so SMTP plugins configured via
 * WooCommerce also work for this), falling back to wp_mail() when
 * WooCommerce is not active.
 */
class TCCLite_Email {

	public static function send_new_request_notification( array $request ) {
		$to      = TCCLite_Settings::get( 'notification_email', get_option( 'admin_email' ) );
		$subject = TCCLite_I18n::get_formatted( 'email_subject', array( 'date' => date_i18n( 'd-m-Y' ) ) );
		$body    = self::build_body( $request );

		return self::send( $to, $subject, $body );
	}

	public static function send_test_email( $to ) {
		$t       = TCCLite_I18n::get_all();
		$subject = __( 'Test message — Actie-Handel Trip Quote Calculator Lite', 'actie-handel-trip-quote-calculator-lite' );
		$body    = '<p>' . esc_html__( 'This is a test message from the Actie-Handel Trip Quote Calculator Lite plugin. If you receive this message, your email configuration is working correctly.', 'actie-handel-trip-quote-calculator-lite' ) . '</p>';
		return self::send( $to, $subject, $body );
	}

	private static function send( $to, $subject, $html_body ) {
		$sender_name    = TCCLite_Settings::get( 'email_sender_name', get_bloginfo( 'name' ) );
		$sender_address = TCCLite_Settings::get( 'email_sender_address', get_option( 'admin_email' ) );
		$use_wc         = (bool) TCCLite_Settings::get( 'use_woocommerce_mailer', true );

		if ( $use_wc && function_exists( 'WC' ) && WC()->mailer() ) {
			$mailer       = WC()->mailer();
			$wrapped_body = $mailer->wrap_message( $subject, $html_body );
			return $mailer->send(
				$to,
				$subject,
				$wrapped_body,
				'',
				'',
				array(
					'from_name'    => $sender_name,
					'from_address' => $sender_address,
				)
			);
		}

		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
			sprintf( 'From: %s <%s>', $sender_name, $sender_address ),
		);

		return wp_mail( $to, $subject, $html_body, $headers );
	}

	private static function build_body( array $r ) {
		$t = TCCLite_I18n::get_all();

		$vehicles_html = '';
		if ( ! empty( $r['vehicle_selection'] ) && is_array( $r['vehicle_selection'] ) ) {
			foreach ( $r['vehicle_selection'] as $v ) {
				$vehicles_html .= sprintf(
					'<li>%1$s x %2$s</li>',
					esc_html( $v['count'] ?? '' ),
					esc_html( $v['name'] ?? '' )
				);
			}
		}

		$trip_type_label = ( 'return' === $r['trip_type'] ) ? $t['trip_return'] : $t['trip_single'];

		ob_start();
		?>
		<h2><?php echo esc_html( $t['email_heading'] ); ?></h2>

		<h3><?php echo esc_html( $t['email_section_customer'] ); ?></h3>
		<p>
			<strong><?php echo esc_html( $t['label_name'] ); ?>:</strong> <?php echo esc_html( $r['customer_name'] ); ?><br>
			<?php if ( ! empty( $r['company'] ) ) : ?>
				<strong><?php echo esc_html( $t['label_company'] ); ?>:</strong> <?php echo esc_html( $r['company'] ); ?><br>
			<?php endif; ?>
			<strong><?php echo esc_html( $t['label_email'] ); ?>:</strong> <?php echo esc_html( $r['email'] ); ?><br>
			<?php if ( ! empty( $r['phone'] ) ) : ?>
				<strong><?php echo esc_html( $t['label_phone'] ); ?>:</strong> <?php echo esc_html( $r['phone'] ); ?>
			<?php endif; ?>
		</p>

		<h3><?php echo esc_html( $t['email_section_trip'] ); ?></h3>
		<p>
			<strong><?php echo esc_html( $t['label_trip_date'] ); ?>:</strong> <?php echo esc_html( $r['trip_date'] ); ?><br>
			<strong><?php echo esc_html( $t['label_departure_time'] ); ?>:</strong> <?php echo esc_html( $r['departure_time'] ); ?><br>
			<?php if ( 'return' === $r['trip_type'] && ! empty( $r['return_time'] ) ) : ?>
				<?php if ( ! empty( $r['return_date'] ) && $r['return_date'] !== $r['trip_date'] ) : ?>
					<strong><?php echo esc_html( $t['label_return_date'] ); ?>:</strong> <?php echo esc_html( $r['return_date'] ); ?><br>
				<?php endif; ?>
				<strong><?php echo esc_html( $t['label_return_time'] ); ?>:</strong> <?php echo esc_html( $r['return_time'] ); ?><br>
			<?php endif; ?>
			<strong><?php echo esc_html( $t['summary_passengers'] ); ?>:</strong> <?php echo esc_html( $r['passengers'] ); ?><br>
			<strong><?php echo esc_html( $t['summary_trip_type'] ); ?>:</strong> <?php echo esc_html( $trip_type_label ); ?><br>
			<?php if ( ! empty( $r['waiting_time_minutes'] ) ) : ?>
				<strong><?php echo esc_html( $t['summary_waiting'] ); ?>:</strong> <?php echo esc_html( round( $r['waiting_time_minutes'] / 60, 1 ) ); ?> <?php echo esc_html( $t['unit_hour'] ); ?><br>
			<?php endif; ?>
			<?php if ( ! empty( $r['route_km'] ) ) : ?>
				<strong><?php echo esc_html( $t['email_label_route_distance'] ); ?>:</strong> <?php echo esc_html( TCCLite_Format::distance( $r['route_km'] ) ); ?><br>
			<?php endif; ?>
			<?php if ( ! empty( $r['route_minutes'] ) ) : ?>
				<strong><?php echo esc_html( $t['email_label_route_duration'] ); ?>:</strong> <?php echo esc_html( TCCLite_Request::format_minutes( $r['route_minutes'] ) ); ?><br>
			<?php endif; ?>
			<?php if ( ! empty( $r['total_km'] ) ) : ?>
				<strong><?php echo esc_html( $t['email_label_total_distance'] ); ?>:</strong> <?php echo esc_html( TCCLite_Format::distance( $r['total_km'] ) ); ?><br>
			<?php endif; ?>
		</p>

		<h3><?php echo esc_html( $t['email_section_route'] ); ?></h3>
		<p>
			<strong><?php echo esc_html( $t['summary_start'] ); ?>:</strong> <?php echo esc_html( $r['start_location'] ); ?><br>
			<?php if ( ! empty( $r['stop_location'] ) ) : ?>
				<strong><?php echo esc_html( $t['summary_stop'] ); ?>:</strong> <?php echo esc_html( $r['stop_location'] ); ?><br>
			<?php endif; ?>
			<strong><?php echo esc_html( $t['summary_destination'] ); ?>:</strong> <?php echo esc_html( $r['destination'] ); ?>
		</p>

		<?php if ( ! empty( $vehicles_html ) ) : ?>
			<h3><?php echo esc_html( $t['email_section_vehicle'] ); ?></h3>
			<ul><?php echo wp_kses_post( $vehicles_html ); ?></ul>
		<?php endif; ?>

		<h3><?php echo esc_html( $t['email_section_price'] ); ?></h3>
		<p><?php echo esc_html( TCCLite_Format::currency( $r['calculated_price'] ) ); ?></p>

		<?php if ( ! empty( $r['remarks'] ) ) : ?>
			<h3><?php echo esc_html( $t['email_section_remarks'] ); ?></h3>
			<p><?php echo nl2br( esc_html( $r['remarks'] ) ); ?></p>
		<?php endif; ?>
		<?php
		return ob_get_clean();
	}
}
