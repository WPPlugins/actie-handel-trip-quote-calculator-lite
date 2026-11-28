<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $recent */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Actie-Handel Trip Quote Calculator Lite', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Welcome', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<p><?php esc_html_e( 'Use the menu on the left to manage vehicles, calculation settings, Google Maps, email and design.', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
		<p>
			<?php esc_html_e( 'Place the calculator on a page with the shortcode:', 'actie-handel-trip-quote-calculator-lite' ); ?> <code>[touringcar_calculator]</code>
		</p>
	</div>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Recent requests', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<?php if ( empty( $recent['rows'] ) ) : ?>
			<p><?php esc_html_e( 'No requests received yet.', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Customer', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
						<th><?php esc_html_e( 'Trip date', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
						<th><?php esc_html_e( 'Price', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
						<th><?php esc_html_e( 'Status', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
						<th><?php esc_html_e( 'Requested on', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ( $recent['rows'] as $tcclite_r ) : ?>
					<tr>
						<td><?php echo esc_html( $tcclite_r['customer_name'] ); ?></td>
						<td><?php echo esc_html( $tcclite_r['trip_date'] ); ?></td>
						<td><?php echo esc_html( TCCLite_Format::currency( $tcclite_r['calculated_price'] ) ); ?></td>
						<td><span class="tcclite-status-badge tcclite-status-<?php echo esc_attr( $tcclite_r['status'] ); ?>"><?php echo esc_html( TCCLite_Request::statuses()[ $tcclite_r['status'] ] ?? $tcclite_r['status'] ); ?></span></td>
						<td><?php echo esc_html( $tcclite_r['created_at'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p><a href="<?php echo esc_url( admin_url( 'admin.php?page=tcclite-requests' ) ); ?>"><?php esc_html_e( 'View all requests →', 'actie-handel-trip-quote-calculator-lite' ); ?></a></p>
		<?php endif; ?>
	</div>

	<div class="tcclite-card">
		<h2><?php esc_html_e( 'Like this plugin?', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<p><?php esc_html_e( 'Touringcar Calculator Pro adds translation support, API/integration access, downloadable requests and a Google Maps route view. See', 'actie-handel-trip-quote-calculator-lite' ); ?> <a href="<?php echo esc_url( admin_url( 'admin.php?page=tcclite-upgrade' ) ); ?>"><?php esc_html_e( 'Upgrade to Pro', 'actie-handel-trip-quote-calculator-lite' ); ?></a> <?php esc_html_e( 'for details.', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
	</div>
</div>
