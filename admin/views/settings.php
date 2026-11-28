<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Settings', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="tcclite_save_general_settings">
		<?php wp_nonce_field( 'tcclite_save_general_settings' ); ?>

		<div class="tcclite-card">
			<h2><?php esc_html_e( 'Display: currency & distance unit', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
			<p>
				<?php esc_html_e( 'This only controls how amounts and distances are', 'actie-handel-trip-quote-calculator-lite' ); ?> <strong><?php esc_html_e( 'displayed', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( 'to the customer and operator (frontend, backend overview, email and PDF). Internal rates are always stored and calculated as a price', 'actie-handel-trip-quote-calculator-lite' ); ?> <em><?php esc_html_e( 'per kilometer', 'actie-handel-trip-quote-calculator-lite' ); ?></em> <?php esc_html_e( '(see "Vehicles" and "Calculation") — even if you choose "Mile" below for display.', 'actie-handel-trip-quote-calculator-lite' ); ?>
			</p>
			<table class="form-table">
				<tr>
					<th><label><?php esc_html_e( 'Currency symbol', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td><input type="text" name="currency_symbol" value="<?php echo esc_attr( $settings['currency_symbol'] ); ?>" maxlength="5" style="width: 80px;"></td>
				</tr>
				<tr>
					<th><label><?php esc_html_e( 'Distance unit', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td>
						<select name="distance_unit">
							<option value="km" <?php selected( $settings['distance_unit'], 'km' ); ?>><?php esc_html_e( 'Kilometer', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
							<option value="mi" <?php selected( $settings['distance_unit'], 'mi' ); ?>><?php esc_html_e( 'Mile', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
						</select>
					</td>
				</tr>
			</table>
		</div>

		<div class="tcclite-card">
			<h2><?php esc_html_e( 'Spam protection & privacy', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
			<table class="form-table">
				<tr>
					<th><label><?php esc_html_e( 'Honeypot', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td><input type="checkbox" name="honeypot_enabled" value="1" <?php checked( $settings['honeypot_enabled'] ); ?>> <?php esc_html_e( 'Enable hidden anti-spam field', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
				</tr>
				<tr><th><label><?php esc_html_e( 'reCAPTCHA site key', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="recaptcha_site_key" value="<?php echo esc_attr( $settings['recaptcha_site_key'] ); ?>" style="width: 350px;"></td></tr>
				<tr><th><label><?php esc_html_e( 'reCAPTCHA secret key', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="recaptcha_secret_key" value="<?php echo esc_attr( $settings['recaptcha_secret_key'] ); ?>" style="width: 350px;"></td></tr>
				<tr><th><label><?php esc_html_e( 'Privacy policy URL', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="url" name="privacy_policy_url" value="<?php echo esc_attr( $settings['privacy_policy_url'] ); ?>" style="width: 350px;"></td></tr>
			</table>
			<?php submit_button( __( 'Save', 'actie-handel-trip-quote-calculator-lite' ) ); ?>
		</div>
	</form>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Shortcode', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<ul style="list-style: disc; margin-left: 20px;">
			<li><code>[touringcar_calculator]</code> <?php esc_html_e( '— the full calculator/wizard', 'actie-handel-trip-quote-calculator-lite' ); ?></li>
		</ul>
	</div>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Access to the admin screen', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<p>
			<?php esc_html_e( 'This plugin uses WordPress\' standard user management. By default, Administrators have full access. To give someone access without full administrator rights, assign the', 'actie-handel-trip-quote-calculator-lite' ); ?>
			<strong><?php esc_html_e( '"Touringcar Manager"', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( 'role via Users → Edit User.', 'actie-handel-trip-quote-calculator-lite' ); ?>
		</p>
	</div>
</div>
