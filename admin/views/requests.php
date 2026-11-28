<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * @var array  $data   ['rows' => [...], 'total' => int, 'pages' => int]
 * @var int    $page
 * @var string $status
 */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Requests', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Status updated.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>
	<?php if ( isset( $_GET['deleted'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Request deleted.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<ul class="subsubsub">
		<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=tcclite-requests' ) ); ?>" class="<?php echo '' === $status ? 'current' : ''; ?>"><?php esc_html_e( 'All', 'actie-handel-trip-quote-calculator-lite' ); ?></a> |</li>
		<?php
		$tcclite_i              = 0;
		$tcclite_count_statuses = count( TCCLite_Request::statuses() );
		?>
		<?php
		foreach ( TCCLite_Request::statuses() as $tcclite_slug => $tcclite_label ) :
			++$tcclite_i;
			?>
			<li>
				<a href="
				<?php
				echo esc_url(
					add_query_arg(
						array(
							'page'   => 'tcclite-requests',
							'status' => $tcclite_slug,
						),
						admin_url( 'admin.php' )
					)
				);
				?>
							" class="<?php echo $status === $tcclite_slug ? 'current' : ''; ?>"><?php echo esc_html( $tcclite_label ); ?></a>
				<?php echo $tcclite_i < $tcclite_count_statuses ? '|' : ''; ?>
			</li>
		<?php endforeach; ?>
	</ul>

	<table class="widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Customer', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Date / time', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Return time', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Route', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Km / duration', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Vehicle(s)', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Price', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Status', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Actions', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
			</tr>
		</thead>
		<tbody>
		<?php if ( empty( $data['rows'] ) ) : ?>
			<tr><td colspan="9"><?php esc_html_e( 'No requests found.', 'actie-handel-trip-quote-calculator-lite' ); ?></td></tr>
		<?php endif; ?>
		<?php foreach ( $data['rows'] as $tcclite_r ) : ?>
			<tr>
				<td>
					<strong><?php echo esc_html( $tcclite_r['customer_name'] ); ?></strong><br>
					<a href="mailto:<?php echo esc_attr( $tcclite_r['email'] ); ?>"><?php echo esc_html( $tcclite_r['email'] ); ?></a>
				</td>
				<td><?php echo esc_html( $tcclite_r['trip_date'] ); ?><br><?php echo esc_html( $tcclite_r['departure_time'] ); ?></td>
				<td>
				<?php
				if ( 'return' === $tcclite_r['trip_type'] && $tcclite_r['return_time'] ) {
					$tcclite_return_prefix = ( ! empty( $tcclite_r['return_date'] ) && $tcclite_r['return_date'] !== $tcclite_r['trip_date'] ) ? $tcclite_r['return_date'] . ' ' : '';
					echo esc_html( $tcclite_return_prefix . $tcclite_r['return_time'] );
				} else {
					echo '—';
				}
				?>
				</td>
				<td>
					<?php echo esc_html( $tcclite_r['start_location'] ); ?>
					<?php
					if ( ! empty( $tcclite_r['stop_location'] ) ) :
						?>
						&rarr; <?php echo esc_html( $tcclite_r['stop_location'] ); ?><?php endif; ?>
					&rarr; <?php echo esc_html( $tcclite_r['destination'] ); ?>
				</td>
				<td>
					<?php if ( ! empty( $tcclite_r['total_km'] ) ) : ?>
						<?php echo esc_html( TCCLite_Format::distance( $tcclite_r['total_km'] ) ); ?><br>
						<?php echo esc_html( TCCLite_Request::format_minutes( $tcclite_r['total_minutes'] ) ); ?>
					<?php else : ?>
						—
					<?php endif; ?>
				</td>
				<td>
					<?php foreach ( (array) $tcclite_r['vehicle_selection'] as $tcclite_v ) : ?>
						<?php echo esc_html( ( $tcclite_v['count'] ?? '' ) . 'x ' . ( $tcclite_v['name'] ?? '' ) ); ?><br>
					<?php endforeach; ?>
				</td>
				<td><?php echo esc_html( TCCLite_Format::currency( $tcclite_r['calculated_price'] ) ); ?></td>
				<td>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="tcclite_update_request_status">
						<input type="hidden" name="request_id" value="<?php echo esc_attr( $tcclite_r['id'] ); ?>">
						<?php wp_nonce_field( 'tcclite_update_request_status' ); ?>
						<select name="status" onchange="this.form.submit()">
							<?php foreach ( TCCLite_Request::statuses() as $tcclite_slug => $tcclite_label ) : ?>
								<option value="<?php echo esc_attr( $tcclite_slug ); ?>" <?php selected( $tcclite_r['status'], $tcclite_slug ); ?>><?php echo esc_html( $tcclite_label ); ?></option>
							<?php endforeach; ?>
						</select>
					</form>
				</td>
				<td>
					<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=tcclite_view_request_pdf&request_id=' . $tcclite_r['id'] ), 'tcclite_view_request_pdf' ) ); ?>" target="_blank"><?php esc_html_e( 'PDF', 'actie-handel-trip-quote-calculator-lite' ); ?></a>
					<?php esc_html_e( ' | ', 'actie-handel-trip-quote-calculator-lite' ); ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline" onsubmit="return confirm('<?php echo esc_js( __( 'Permanently delete this request?', 'actie-handel-trip-quote-calculator-lite' ) ); ?>');">
						<input type="hidden" name="action" value="tcclite_delete_request">
						<input type="hidden" name="request_id" value="<?php echo esc_attr( $tcclite_r['id'] ); ?>">
						<?php wp_nonce_field( 'tcclite_delete_request' ); ?>
						<button type="submit" class="button-link tcclite-danger-link"><?php esc_html_e( 'Delete', 'actie-handel-trip-quote-calculator-lite' ); ?></button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $data['pages'] > 1 ) : ?>
		<p class="tablenav">
			<?php for ( $tcclite_p = 1; $tcclite_p <= $data['pages']; $tcclite_p++ ) : ?>
				<a class="button <?php echo $tcclite_p === $page ? 'button-primary' : ''; ?>" href="
				<?php
				echo esc_url(
					add_query_arg(
						array(
							'page'   => 'tcclite-requests',
							'paged'  => $tcclite_p,
							'status' => $status,
						),
						admin_url( 'admin.php' )
					)
				);
				?>
									"><?php echo esc_html( $tcclite_p ); ?></a>
			<?php endfor; ?>
		</p>
	<?php endif; ?>
</div>
