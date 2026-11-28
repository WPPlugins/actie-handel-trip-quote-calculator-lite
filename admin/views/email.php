<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Email', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>
	<?php if ( isset( $_GET['test_sent'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Test message sent.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>
	<?php if ( isset( $_GET['test_failed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-error is-dismissible"><p><?php esc_html_e( 'Enter a valid email address to send a test message.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Settings', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tcclite_save_email_settings">
			<?php wp_nonce_field( 'tcclite_save_email_settings' ); ?>
			<table class="form-table">
				<tr><th><label><?php esc_html_e( 'Notification email address (operator)', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="email" name="notification_email" value="<?php echo esc_attr( $settings['notification_email'] ); ?>" style="width: 350px;"></td></tr>
				<tr><th><label><?php esc_html_e( 'Sender name', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="email_sender_name" value="<?php echo esc_attr( $settings['email_sender_name'] ); ?>" style="width: 350px;"></td></tr>
				<tr><th><label><?php esc_html_e( 'Sender address', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="email" name="email_sender_address" value="<?php echo esc_attr( $settings['email_sender_address'] ); ?>" style="width: 350px;"></td></tr>
				<tr>
					<th><label><?php esc_html_e( 'Use WooCommerce mailer', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td><input type="checkbox" name="use_woocommerce_mailer" value="1" <?php checked( $settings['use_woocommerce_mailer'] ); ?>> <?php esc_html_e( 'If WooCommerce is active, send emails via the WooCommerce mailer (otherwise falls back automatically to wp_mail())', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save', 'actie-handel-trip-quote-calculator-lite' ) ); ?>
		</form>
	</div>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Send test message', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tcclite_send_test_email">
			<?php wp_nonce_field( 'tcclite_send_test_email' ); ?>
			<table class="form-table">
				<tr><th><label><?php esc_html_e( 'Send to', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="email" name="test_email_to" value="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>" style="width: 350px;"></td></tr>
			</table>
			<?php submit_button( 'Send test message', 'secondary' ); ?>
		</form>
	</div>
</div>
