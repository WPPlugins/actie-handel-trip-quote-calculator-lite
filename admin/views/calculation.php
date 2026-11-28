<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Calculation', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Default rates', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<p><?php esc_html_e( 'These values are used as the starting point; each vehicle also has its own, overridable rates and its own optional home base (see "Vehicles").', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tcclite_save_calculation_settings">
			<?php wp_nonce_field( 'tcclite_save_calculation_settings' ); ?>
			<table class="form-table">
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Default price per km (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="default_km_price" value="<?php echo esc_attr( $settings['default_km_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Default hourly rate (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="default_hourly_price" value="<?php echo esc_attr( $settings['default_hourly_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Default start-up cost (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="default_startup_cost" value="<?php echo esc_attr( $settings['default_startup_cost'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Default waiting rate per hour (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="default_waiting_price" value="<?php echo esc_attr( $settings['default_waiting_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return trip: start-up cost (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_startup_cost" value="<?php echo esc_attr( $settings['return_startup_cost'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return trip: price per km (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_km_price" value="<?php echo esc_attr( $settings['return_km_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return trip: hourly rate (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_hourly_price" value="<?php echo esc_attr( $settings['return_hourly_price'] ); ?>"></td></tr>
				<tr>
					<th><label><?php esc_html_e( 'Travel time rounding', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td>
						<select name="time_rounding">
							<option value="none" <?php selected( $settings['time_rounding'], 'none' ); ?>><?php esc_html_e( 'No rounding', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
							<option value="15" <?php selected( $settings['time_rounding'], '15' ); ?>><?php esc_html_e( 'Round up to 15 minutes', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
							<option value="30" <?php selected( $settings['time_rounding'], '30' ); ?>><?php esc_html_e( 'Round up to 30 minutes', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
							<option value="60" <?php selected( $settings['time_rounding'], '60' ); ?>><?php esc_html_e( 'Round up to the full hour', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th><label><?php esc_html_e( 'Waive start-up cost on return trip', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td><input type="checkbox" name="waive_return_startup" value="1" <?php checked( $settings['waive_return_startup'] ); ?>> <?php esc_html_e( 'Don\'t charge start-up cost again for the return leg', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
				</tr>
			</table>
			<?php submit_button( 'Save rates' ); ?>
		</form>
	</div>
</div>
