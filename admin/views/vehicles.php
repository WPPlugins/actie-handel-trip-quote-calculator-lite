<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** @var array $vehicles */
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Vehicles', 'actie-handel-trip-quote-calculator-lite' ); ?></h1>

	<?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>
	<?php if ( isset( $_GET['deleted'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Deleted.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></div>
	<?php endif; ?>

	<table class="widefat striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Name', 'actie-handel-trip-quote-calculator-lite' ); ?></th><th><?php esc_html_e( 'Capacity', 'actie-handel-trip-quote-calculator-lite' ); ?></th><th><?php esc_html_e( 'Km price', 'actie-handel-trip-quote-calculator-lite' ); ?></th><th><?php esc_html_e( 'Hourly price', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
				<th><?php esc_html_e( 'Startup cost', 'actie-handel-trip-quote-calculator-lite' ); ?></th><th><?php esc_html_e( 'Home base', 'actie-handel-trip-quote-calculator-lite' ); ?></th><th><?php esc_html_e( 'Active', 'actie-handel-trip-quote-calculator-lite' ); ?></th><th><?php esc_html_e( 'Actions', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ( $vehicles as $tcclite_v ) : ?>
			<tr>
				<td><?php echo esc_html( $tcclite_v['name'] ); ?></td>
				<td><?php echo esc_html( $tcclite_v['capacity'] ); ?></td>
				<td>€ <?php echo esc_html( $tcclite_v['km_price'] ); ?></td>
				<td>€ <?php echo esc_html( $tcclite_v['hourly_price'] ); ?></td>
				<td>€ <?php echo esc_html( $tcclite_v['startup_cost'] ); ?></td>
				<td><?php echo '' !== trim( (string) ( $tcclite_v['home_base_address'] ?? '' ) ) ? esc_html( $tcclite_v['home_base_address'] ) : '<em>' . esc_html__( 'none (own route only)', 'actie-handel-trip-quote-calculator-lite' ) . '</em>'; ?></td>
				<td><?php echo $tcclite_v['active'] ? esc_html__( 'Yes', 'actie-handel-trip-quote-calculator-lite' ) : esc_html__( 'No', 'actie-handel-trip-quote-calculator-lite' ); ?></td>
				<td>
					<a href="#tcclite-vehicle-form" onclick='document.getElementById("tcclite-vehicle-form-fields").innerHTML = document.getElementById("tcclite-vehicle-template-<?php echo esc_js( $tcclite_v['id'] ); ?>").innerHTML;'><?php esc_html_e( 'Edit', 'actie-handel-trip-quote-calculator-lite' ); ?></a>
					<?php esc_html_e( ' | ', 'actie-handel-trip-quote-calculator-lite' ); ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline" onsubmit="return confirm('<?php echo esc_js( __( 'Delete this vehicle?', 'actie-handel-trip-quote-calculator-lite' ) ); ?>');">
						<input type="hidden" name="action" value="tcclite_delete_vehicle">
						<input type="hidden" name="vehicle_id" value="<?php echo esc_attr( $tcclite_v['id'] ); ?>">
						<?php wp_nonce_field( 'tcclite_delete_vehicle' ); ?>
						<button type="submit" class="button-link tcclite-danger-link"><?php esc_html_e( 'Delete', 'actie-handel-trip-quote-calculator-lite' ); ?></button>
					</form>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<div class="tcclite-card" id="tcclite-route-check">
		<h2><?php esc_html_e( 'Home base check', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Test what the plugin calculates per vehicle, so you can compare it with Google Maps. Enter an example trip; the legs driven are listed per vehicle with a Google Maps link for each.', 'actie-handel-trip-quote-calculator-lite' ); ?></p>
		<?php
		global $wpdb;
		$tcclite_col_ok = (bool) $wpdb->get_var( $wpdb->prepare( 'SHOW COLUMNS FROM ' . TCCLite_Vehicle::table() . ' LIKE %s', 'home_base_address' ) ); // phpcs:ignore WordPress.DB
		?>
		<p>
			<?php esc_html_e( 'Database column home_base_address:', 'actie-handel-trip-quote-calculator-lite' ); ?>
			<strong><?php echo $tcclite_col_ok ? esc_html__( 'present', 'actie-handel-trip-quote-calculator-lite' ) : esc_html__( 'MISSING — deactivate and re-activate the plugin', 'actie-handel-trip-quote-calculator-lite' ); ?></strong>
		</p>
		<?php
		$tcclite_rc_ok    = isset( $_GET['tcclite_rc_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['tcclite_rc_nonce'] ) ), 'tcclite_route_check' );
		$tcclite_rc_start = $tcclite_rc_ok && isset( $_GET['rc_start'] ) ? sanitize_text_field( wp_unslash( $_GET['rc_start'] ) ) : '';
		$tcclite_rc_dest  = $tcclite_rc_ok && isset( $_GET['rc_dest'] ) ? sanitize_text_field( wp_unslash( $_GET['rc_dest'] ) ) : '';
		$tcclite_rc_type  = ( $tcclite_rc_ok && isset( $_GET['rc_type'] ) && 'return' === $_GET['rc_type'] ) ? 'return' : 'single';
		?>
		<form method="get" action="">
			<input type="hidden" name="page" value="tcclite-vehicles">
			<?php wp_nonce_field( 'tcclite_route_check', 'tcclite_rc_nonce', false ); ?>
			<p>
				<label><?php esc_html_e( 'Pickup', 'actie-handel-trip-quote-calculator-lite' ); ?> <input type="text" name="rc_start" value="<?php echo esc_attr( $tcclite_rc_start ); ?>" style="width:260px"></label>
				<label><?php esc_html_e( 'Destination', 'actie-handel-trip-quote-calculator-lite' ); ?> <input type="text" name="rc_dest" value="<?php echo esc_attr( $tcclite_rc_dest ); ?>" style="width:260px"></label>
				<label><?php esc_html_e( 'Type', 'actie-handel-trip-quote-calculator-lite' ); ?>
					<select name="rc_type">
						<option value="single"><?php esc_html_e( 'One way', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
						<option value="return" <?php selected( $tcclite_rc_type, 'return' ); ?>><?php esc_html_e( 'Return', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
					</select>
				</label>
				<button class="button button-primary" type="submit"><?php esc_html_e( 'Check', 'actie-handel-trip-quote-calculator-lite' ); ?></button>
			</p>
		</form>
		<?php
		if ( '' !== $tcclite_rc_start && '' !== $tcclite_rc_dest ) {
			$tcclite_rc_veh = array();
			foreach ( $vehicles as $tcclite_rc_v ) {
				$tcclite_rc_veh[ (int) $tcclite_rc_v['id'] ] = 1;
			}
			$tcclite_rc = TCCLite_Calculator::calculate(
				array(
					'start_location' => $tcclite_rc_start,
					'destination'    => $tcclite_rc_dest,
					'trip_type'      => $tcclite_rc_type,
					'vehicles'       => $tcclite_rc_veh,
				)
			);
			if ( is_wp_error( $tcclite_rc ) ) {
				?>
				<div class="notice notice-error inline"><p><?php echo esc_html( $tcclite_rc->get_error_message() ); ?></p></div>
				<?php
			} else {
				$tcclite_gm = static function ( $from, $to ) {
					return add_query_arg(
						array(
							'api'         => 1,
							'travelmode'  => 'driving',
							'origin'      => $from,
							'destination' => $to,
						),
						'https://www.google.com/maps/dir/'
					);
				};
				?>
				<p>
					<?php esc_html_e( 'Customer route (as shown to the customer):', 'actie-handel-trip-quote-calculator-lite' ); ?>
					<strong><?php echo esc_html( $tcclite_rc['route_km'] . ' km / ' . $tcclite_rc['route_minutes'] . ' min' ); ?></strong>
					<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_rc_start, $tcclite_rc_dest ) ); ?>">Google Maps</a>
				</p>
				<table class="widefat striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Vehicle', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
							<th><?php esc_html_e( 'Home base', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
							<th><?php esc_html_e( 'Outbound', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
							<th><?php esc_html_e( 'Return', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
							<th><?php esc_html_e( 'Price', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
							<th><?php esc_html_e( 'Verify', 'actie-handel-trip-quote-calculator-lite' ); ?></th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ( $tcclite_rc['vehicles'] as $tcclite_rv ) : ?>
						<?php
						$tcclite_b  = $tcclite_rv['breakdown'];
						$tcclite_hb = $tcclite_b['home_base'];
						?>
						<tr>
							<td><?php echo esc_html( $tcclite_rv['name'] ); ?></td>
							<td>
								<?php if ( '' === $tcclite_hb ) : ?>
									<em><?php esc_html_e( 'none', 'actie-handel-trip-quote-calculator-lite' ); ?></em>
								<?php else : ?>
									<?php echo esc_html( $tcclite_hb ); ?>
								<?php endif; ?>
							</td>
							<td>
								<?php echo esc_html( $tcclite_b['outbound_km'] . ' km / ' . $tcclite_b['outbound_minutes'] . ' min' ); ?>
								<?php if ( '' !== $tcclite_hb ) : ?>
									<br><small><?php esc_html_e( 'home base → pickup → destination', 'actie-handel-trip-quote-calculator-lite' ); ?></small>
								<?php endif; ?>
							</td>
							<td>
								<?php echo esc_html( $tcclite_b['return_km'] . ' km / ' . $tcclite_b['return_minutes'] . ' min' ); ?>
								<?php if ( '' !== $tcclite_hb ) : ?>
									<br><small>
									<?php
									if ( 'return' === $tcclite_rc_type ) {
										esc_html_e( 'destination → pickup → home base', 'actie-handel-trip-quote-calculator-lite' );
									} else {
										esc_html_e( 'destination → home base', 'actie-handel-trip-quote-calculator-lite' );
									}
									?>
									</small>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( TCCLite_Format::currency( $tcclite_rv['unit_price'] ) ); ?></td>
							<td>
								<?php if ( '' === $tcclite_hb ) : ?>
									<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_rc_start, $tcclite_rc_dest ) ); ?>"><?php esc_html_e( 'Pickup → destination', 'actie-handel-trip-quote-calculator-lite' ); ?></a>
								<?php else : ?>
									<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_hb, $tcclite_rc_start ) ); ?>"><?php esc_html_e( 'Home base → pickup', 'actie-handel-trip-quote-calculator-lite' ); ?></a><br>
									<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_rc_start, $tcclite_rc_dest ) ); ?>"><?php esc_html_e( 'Pickup → destination', 'actie-handel-trip-quote-calculator-lite' ); ?></a><br>
									<?php if ( 'return' === $tcclite_rc_type ) : ?>
										<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_rc_dest, $tcclite_rc_start ) ); ?>"><?php esc_html_e( 'Destination → pickup', 'actie-handel-trip-quote-calculator-lite' ); ?></a><br>
										<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_rc_start, $tcclite_hb ) ); ?>"><?php esc_html_e( 'Pickup → home base', 'actie-handel-trip-quote-calculator-lite' ); ?></a>
									<?php else : ?>
										<a target="_blank" rel="noopener" href="<?php echo esc_url( $tcclite_gm( $tcclite_rc_dest, $tcclite_hb ) ); ?>"><?php esc_html_e( 'Destination → home base', 'actie-handel-trip-quote-calculator-lite' ); ?></a>
									<?php endif; ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<?php
			}
		}
		?>
	</div>

	<div class="tcclite-card" id="tcclite-vehicle-form">
		<h2><?php esc_html_e( 'Add / edit vehicle', 'actie-handel-trip-quote-calculator-lite' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tcclite_save_vehicle">
			<?php wp_nonce_field( 'tcclite_save_vehicle' ); ?>
			<div id="tcclite-vehicle-form-fields">
				<table class="form-table">
					<tr><th><label><?php esc_html_e( 'Vehicle ID (empty = new)', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="number" name="vehicle_id" value=""></td></tr>
					<tr><th><label><?php esc_html_e( 'Name', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="name" required></td></tr>
					<tr><th><label><?php esc_html_e( 'Home base (optional)', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="home_base_address" value="" maxlength="255" placeholder="<?php echo esc_attr__( 'e.g. Main Street 1, Zaltbommel', 'actie-handel-trip-quote-calculator-lite' ); ?>" style="width: 320px;"><p class="description"><?php esc_html_e( 'The vehicle\'s depot. Travel from the home base to the customer and back is charged.', 'actie-handel-trip-quote-calculator-lite' ); ?> <strong><?php esc_html_e( 'Leave empty', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( 'to charge only the customer\'s own route (e.g. for taxis). Never shown to customers.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></td></tr>
					<tr><th><label><?php esc_html_e( 'Small print label', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="badge_text" value="" maxlength="100" placeholder="<?php echo esc_attr__( 'e.g. from price p.p. / specially recommended', 'actie-handel-trip-quote-calculator-lite' ); ?>" style="width: 320px;"><p class="description"><?php esc_html_e( 'Optional. Shown in small type under the vehicle name in the calculator.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></td></tr>
					<tr><th><label><?php esc_html_e( 'Capacity', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="number" name="capacity" min="1" required></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Km price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="km_price" value="1.50"></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Hourly price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="hourly_price" value="45.00"></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Startup cost (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="startup_cost" value="200.00"></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Waiting rate per hour (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="waiting_price" value="35.00"></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return: startup cost (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_startup_cost" value="50.00"></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return: km price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_km_price" value="1.50"></td></tr>
					<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return: hourly price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_hourly_price" value="35.00"></td></tr>
					<tr>
						<th><label><?php esc_html_e( 'Return discount type', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
						<td>
							<select name="return_discount_type">
								<option value="percentage"><?php esc_html_e( 'Percentage', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
								<option value="fixed"><?php esc_html_e( 'Fixed amount', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
							</select>
						</td>
					</tr>
					<tr><th><label><?php esc_html_e( 'Return discount value', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="return_discount_value" value="0"></td></tr>
					<tr><th><label><?php esc_html_e( 'Sort order', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="number" name="sort_order" value="0"></td></tr>
					<tr><th><label><?php esc_html_e( 'Active', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="checkbox" name="active" value="1" checked></td></tr>
				</table>
			</div>
			<?php submit_button( __( 'Save', 'actie-handel-trip-quote-calculator-lite' ) ); ?>
		</form>
	</div>

	<?php foreach ( $vehicles as $tcclite_v ) : ?>
		<template id="tcclite-vehicle-template-<?php echo esc_attr( $tcclite_v['id'] ); ?>">
			<table class="form-table">
				<tr><th><label><?php esc_html_e( 'Vehicle ID (empty = new)', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="number" name="vehicle_id" value="<?php echo esc_attr( $tcclite_v['id'] ); ?>"></td></tr>
				<tr><th><label><?php esc_html_e( 'Name', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="name" value="<?php echo esc_attr( $tcclite_v['name'] ); ?>" required></td></tr>
				<tr><th><label><?php esc_html_e( 'Home base (optional)', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="home_base_address" value="<?php echo esc_attr( $tcclite_v['badge_text'] ?? '' ); ?>" maxlength="255" placeholder="<?php echo esc_attr__( 'e.g. Main Street 1, Zaltbommel', 'actie-handel-trip-quote-calculator-lite' ); ?>" style="width: 320px;"><p class="description"><?php esc_html_e( 'The vehicle\'s depot. Travel from the home base to the customer and back is charged.', 'actie-handel-trip-quote-calculator-lite' ); ?> <strong><?php esc_html_e( 'Leave empty', 'actie-handel-trip-quote-calculator-lite' ); ?></strong> <?php esc_html_e( 'to charge only the customer\'s own route (e.g. for taxis). Never shown to customers.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></td></tr>
				<tr><th><label><?php esc_html_e( 'Small print label', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="badge_text" value="<?php echo esc_attr( $tcclite_v['badge_text'] ?? '' ); ?>" maxlength="100" placeholder="<?php echo esc_attr__( 'e.g. from price p.p. / specially recommended', 'actie-handel-trip-quote-calculator-lite' ); ?>" style="width: 320px;"><p class="description"><?php esc_html_e( 'Optional. Shown in small type under the vehicle name in the calculator.', 'actie-handel-trip-quote-calculator-lite' ); ?></p></td></tr>
				<tr><th><label><?php esc_html_e( 'Capacity', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="number" name="capacity" value="<?php echo esc_attr( $tcclite_v['capacity'] ); ?>" min="1" required></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Km price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="km_price" value="<?php echo esc_attr( $tcclite_v['km_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Hourly price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="hourly_price" value="<?php echo esc_attr( $tcclite_v['hourly_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Startup cost (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="startup_cost" value="<?php echo esc_attr( $tcclite_v['startup_cost'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Waiting rate per hour (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="waiting_price" value="<?php echo esc_attr( $tcclite_v['waiting_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return: startup cost (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_startup_cost" value="<?php echo esc_attr( $tcclite_v['return_startup_cost'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return: km price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_km_price" value="<?php echo esc_attr( $tcclite_v['return_km_price'] ); ?>"></td></tr>
				<tr><th><label><?php /* translators: %s: currency symbol */ printf( esc_html__( 'Return: hourly price (%s)', 'actie-handel-trip-quote-calculator-lite' ), esc_html( TCCLite_Settings::get( 'currency_symbol', '€' ) ) ); ?></label></th><td><input type="text" name="return_hourly_price" value="<?php echo esc_attr( $tcclite_v['return_hourly_price'] ); ?>"></td></tr>
				<tr>
					<th><label><?php esc_html_e( 'Return discount type', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th>
					<td>
						<select name="return_discount_type">
							<option value="percentage" <?php selected( $tcclite_v['return_discount_type'], 'percentage' ); ?>><?php esc_html_e( 'Percentage', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
							<option value="fixed" <?php selected( $tcclite_v['return_discount_type'], 'fixed' ); ?>><?php esc_html_e( 'Fixed amount', 'actie-handel-trip-quote-calculator-lite' ); ?></option>
						</select>
					</td>
				</tr>
				<tr><th><label><?php esc_html_e( 'Return discount value', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="text" name="return_discount_value" value="<?php echo esc_attr( $tcclite_v['return_discount_value'] ); ?>"></td></tr>
				<tr><th><label><?php esc_html_e( 'Sort order', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="number" name="sort_order" value="<?php echo esc_attr( $tcclite_v['sort_order'] ); ?>"></td></tr>
				<tr><th><label><?php esc_html_e( 'Active', 'actie-handel-trip-quote-calculator-lite' ); ?></label></th><td><input type="checkbox" name="active" value="1" <?php checked( $tcclite_v['active'], 1 ); ?>></td></tr>
			</table>
		</template>
	<?php endforeach; ?>
</div>
