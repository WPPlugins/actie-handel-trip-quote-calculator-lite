<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$tcclite_pro_url = 'https://shop.bus-direct.nl/';
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Upgrade to Pro', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<div class="tcclite-card">
		<p>
			<?php esc_html_e( 'Actie-Handel Trip Quote Calculator Lite covers the core trip calculator: vehicles, pricing, route distance/duration, and quote requests by email.', 'actie-handel-trip-quote-calculator-lite' ); ?> <strong><?php esc_html_e( 'Touringcar Calculator Pro', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( 'adds the features below for businesses that need more control or want to integrate the calculator elsewhere.', 'actie-handel-trip-quote-calculator-lite' ); ?>
		</p>

		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Feature', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
					<th><?php esc_html_e( 'Lite (this plugin)', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
					<th><?php esc_html_e( 'Pro', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><?php esc_html_e( 'Trip calculator (vehicles, pricing, distance & duration)', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
					<td>✓</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Quote requests by email', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
					<td>✓</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Translate/override every customer-facing and admin text', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
					<td>—</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'REST API key for external integrations', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
					<td>—</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Export / download requests (CSV)', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
					<td>—</td>
					<td>✓</td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Google Maps route view for customers', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
					<td>—</td>
					<td>✓</td>
				</tr>
			</tbody>
		</table>
	</div>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Interested?', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<p><?php esc_html_e( 'Find pricing and details about the Pro version in our shop.', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( $tcclite_pro_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'More about Pro', 'actie-handel-trip-quote-calculator-lite' ); ?></a></p>
	</div>
</div>
