<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Google Maps', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<div class="tcclite-card">
		<p>
			<?php esc_html_e( 'This plugin uses', 'actie-handel-trip-quote-calculator-lite' ); ?> <strong><?php esc_html_e( 'two separate Google Maps API keys', 'actie-handel-trip-quote-calculator-lite' ); ?></strong>:
		</p>
		<ul style="list-style: disc; margin-left: 20px;">
			<li><strong><?php esc_html_e( 'Public key', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( '— used in the browser (address autocomplete). Secure this in the Google Cloud Console with an HTTP referrer restriction on your own domain(s).', 'actie-handel-trip-quote-calculator-lite' ); ?></li>
			<li><strong><?php esc_html_e( 'Server key', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( '— used server-side only for the actual route calculation (Directions API) and NEVER sent to the browser. Secure this with an IP restriction on your server address.', 'actie-handel-trip-quote-calculator-lite' ); ?></li>
		</ul>
		<?php if ( defined( 'TCCLITE_GOOGLE_MAPS_SERVER_KEY' ) && TCCLITE_GOOGLE_MAPS_SERVER_KEY ) : ?>
			<p><em><?php esc_html_e( 'The server key is currently set via the', 'actie-handel-trip-quote-calculator-lite' ); ?> <code><?php esc_html_e( 'TCCLITE_GOOGLE_MAPS_SERVER_KEY', 'actie-handel-trip-quote-calculator-lite' ); ?></code> <?php esc_html_e( 'constant in wp-config.php and overrides the field below.', 'actie-handel-trip-quote-calculator-lite' ); ?></em></p>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tcclite_save_maps_settings">
			<?php wp_nonce_field( 'tcclite_save_maps_settings' ); ?>
			<table class="form-table">
				<tr>
					<th><label><?php esc_html_e( 'Public browser key', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td><input type="text" name="google_maps_browser_key" value="<?php echo esc_attr( $settings['google_maps_browser_key'] ); ?>" style="width: 400px;"></td>
				</tr>
				<tr>
					<th><label><?php esc_html_e( 'Server key', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td>
						<input type="text" name="google_maps_server_key" value="<?php echo esc_attr( $settings['google_maps_server_key'] ); ?>" style="width: 400px;" <?php echo ( defined( 'TCCLITE_GOOGLE_MAPS_SERVER_KEY' ) && TCCLITE_GOOGLE_MAPS_SERVER_KEY ) ? 'disabled' : ''; ?>>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save', 'actie-handel-trip-quote-calculator-lite' ) ); ?>
		</form>
	</div>
</div>
