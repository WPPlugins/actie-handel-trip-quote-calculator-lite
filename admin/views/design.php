<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $settings */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Design', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<div class="tcclite-card">
		<p><?php esc_html_e( 'The plugin is fully white-label: the company name is optional and nowhere refers to the developer of this plugin.', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tcclite_save_design_settings">
			<?php wp_nonce_field( 'tcclite_save_design_settings' ); ?>
			<table class="form-table">
				<tr><th><label><?php esc_html_e( 'Company name (optional)', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="company_name" value="<?php echo esc_attr( $settings['company_name'] ); ?>" style="width: 350px;"></td></tr>
				<tr><th><label><?php esc_html_e( 'Primary color', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="color_primary" value="<?php echo esc_attr( $settings['color_primary'] ); ?>" class="tcclite-color-field"></td></tr>
				<tr><th><label><?php esc_html_e( 'Secondary color', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="color_secondary" value="<?php echo esc_attr( $settings['color_secondary'] ); ?>" class="tcclite-color-field"></td></tr>
				<tr><th><label><?php esc_html_e( 'Background color', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="color_background" value="<?php echo esc_attr( $settings['color_background'] ); ?>" class="tcclite-color-field"></td></tr>
				<tr><th><label><?php esc_html_e( 'Text color', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="color_text" value="<?php echo esc_attr( $settings['color_text'] ); ?>" class="tcclite-color-field"></td></tr>
				<tr><th><label><?php esc_html_e( 'Button color', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="color_button" value="<?php echo esc_attr( $settings['color_button'] ); ?>" class="tcclite-color-field"></td></tr>
				<tr><th><label><?php esc_html_e( 'Accent color', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="color_accent" value="<?php echo esc_attr( $settings['color_accent'] ); ?>" class="tcclite-color-field"></td></tr>
			</table>
			<?php submit_button( __( 'Save', 'actie-handel-trip-quote-calculator-lite' ) ); ?>
		</form>
	</div>
</div>
