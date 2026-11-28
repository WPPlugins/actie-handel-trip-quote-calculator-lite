<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Responsible for everything that needs to happen on plugin
 * activation/deactivation: creating database tables, setting defaults,
 * adding roles/capabilities.
 */
class TCCLite_Activator {

	public static function activate() {
		self::create_tables();
		self::seed_defaults();

		require_once TCCLITE_PLUGIN_DIR . 'includes/class-tcclite-roles.php';
		TCCLite_Roles::add_roles_and_caps();

		update_option( 'tcclite_db_version', TCCLITE_DB_VERSION );
		flush_rewrite_rules();
	}

	public static function deactivate() {
		flush_rewrite_rules();
		// Deliberate: we do NOT remove data on deactivation, only on
		// plugin removal (see uninstall.php), so settings and requests
		// are not accidentally lost.
	}

	/**
	 * Checked on every admin load. Re-runs the tables through dbDelta()
	 * whenever TCCLITE_DB_VERSION is higher than the stored version, so
	 * existing installations get new columns without the admin having to
	 * manually deactivate/activate the plugin.
	 */
	public static function maybe_upgrade() {
		$installed = get_option( 'tcclite_db_version' );
		if ( TCCLITE_DB_VERSION === $installed ) {
			return;
		}
		self::create_tables();
		if ( $installed && version_compare( (string) $installed, '1.3.0', '<' ) ) {
			self::migrate_home_base_to_vehicles();
		}
		update_option( 'tcclite_db_version', TCCLITE_DB_VERSION );
	}

	/**
	 * Before the home base was configurable per vehicle there was one global
	 * home base. Copy it onto the existing vehicles once, so prices of
	 * existing installs don't change. Clear it per vehicle to switch off.
	 */
	private static function migrate_home_base_to_vehicles() {
		global $wpdb;
		$settings = get_option( 'tcclite_settings', array() );
		$home     = ( is_array( $settings ) && array_key_exists( 'home_base_address', $settings ) )
			? trim( (string) $settings['home_base_address'] )
			: 'Zaltbommel, Netherlands'; // the old built-in default
		if ( '' === $home ) {
			return;
		}
		$table = $wpdb->prefix . 'tcclite_vehicles';
		$wpdb->query( $wpdb->prepare( "UPDATE {$table} SET home_base_address = %s WHERE home_base_address = ''", $home ) ); // phpcs:ignore
	}

	/** Re-runs the table definitions regardless of the stored DB version. */
	public static function force_upgrade() {
		self::create_tables();
		update_option( 'tcclite_db_version', TCCLITE_DB_VERSION );
	}

	private static function create_tables() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$vehicles_table = $wpdb->prefix . 'tcclite_vehicles';
		$sql_vehicles   = "CREATE TABLE {$vehicles_table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			name VARCHAR(191) NOT NULL,
			capacity SMALLINT UNSIGNED NOT NULL,
			badge_text VARCHAR(100) NOT NULL DEFAULT '',
			home_base_address VARCHAR(255) NOT NULL DEFAULT '',
			km_price DECIMAL(10,2) NOT NULL DEFAULT 0,
			hourly_price DECIMAL(10,2) NOT NULL DEFAULT 0,
			startup_cost DECIMAL(10,2) NOT NULL DEFAULT 0,
			waiting_price DECIMAL(10,2) NOT NULL DEFAULT 0,
			return_startup_cost DECIMAL(10,2) NOT NULL DEFAULT 0,
			return_km_price DECIMAL(10,2) NOT NULL DEFAULT 0,
			return_hourly_price DECIMAL(10,2) NOT NULL DEFAULT 0,
			return_discount_type VARCHAR(20) NOT NULL DEFAULT 'percentage',
			return_discount_value DECIMAL(10,2) NOT NULL DEFAULT 0,
			sort_order INT NOT NULL DEFAULT 0,
			active TINYINT(1) NOT NULL DEFAULT 1,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY active (active)
		) {$charset_collate};";
		dbDelta( $sql_vehicles );

		$requests_table = $wpdb->prefix . 'tcclite_requests';
		$sql_requests   = "CREATE TABLE {$requests_table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			customer_name VARCHAR(191) NOT NULL,
			company VARCHAR(191) NULL,
			email VARCHAR(191) NOT NULL,
			phone VARCHAR(50) NULL,
			trip_date DATE NULL,
			departure_time TIME NULL,
			return_date DATE NULL,
			return_time TIME NULL,
			passengers SMALLINT UNSIGNED NOT NULL DEFAULT 0,
			start_location TEXT NULL,
			stop_location TEXT NULL,
			destination TEXT NULL,
			trip_type VARCHAR(20) NOT NULL DEFAULT 'single',
			waiting_time_minutes INT UNSIGNED NOT NULL DEFAULT 0,
			vehicle_selection LONGTEXT NULL,
			calculated_price DECIMAL(10,2) NOT NULL DEFAULT 0,
			route_km DECIMAL(8,1) NULL,
			route_minutes INT UNSIGNED NULL,
			total_km DECIMAL(8,1) NULL,
			total_minutes INT UNSIGNED NULL,
			remarks TEXT NULL,
			status VARCHAR(30) NOT NULL DEFAULT 'new',
			public_token VARCHAR(64) NULL,
			ip_address VARCHAR(45) NULL,
			created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY created_at (created_at),
			UNIQUE KEY public_token (public_token)
		) {$charset_collate};";
		dbDelta( $sql_requests );
	}

	private static function seed_defaults() {
		// Default calculation and company settings (only visible to admins).
		if ( false === get_option( 'tcclite_settings' ) ) {
			$defaults = TCCLite_Settings::get_defaults();
			add_option( 'tcclite_settings', $defaults );
		}

		// Default vehicles, only inserted if the table is still empty.
		global $wpdb;
		$vehicles_table = $wpdb->prefix . 'tcclite_vehicles';
		$count          = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$vehicles_table}" ); // phpcs:ignore

		if ( 0 === $count ) {
			$defaults = array(
				array(
					'name'                  => 'Midi',
					'capacity'              => 19,
					'km_price'              => 1.50,
					'hourly_price'          => 45.00,
					'startup_cost'          => 200.00,
					'waiting_price'         => 35.00,
					'return_startup_cost'   => 50.00,
					'return_km_price'       => 1.50,
					'return_hourly_price'   => 35.00,
					'return_discount_type'  => 'percentage',
					'return_discount_value' => 0,
					'sort_order'            => 1,
					'active'                => 1,
				),
				array(
					'name'                  => 'Comfort',
					'capacity'              => 48,
					'km_price'              => 1.50,
					'hourly_price'          => 45.00,
					'startup_cost'          => 200.00,
					'waiting_price'         => 35.00,
					'return_startup_cost'   => 50.00,
					'return_km_price'       => 1.50,
					'return_hourly_price'   => 35.00,
					'return_discount_type'  => 'percentage',
					'return_discount_value' => 0,
					'sort_order'            => 2,
					'active'                => 1,
				),
				array(
					'name'                  => 'Comfort Maxi',
					'capacity'              => 80,
					'km_price'              => 1.50,
					'hourly_price'          => 45.00,
					'startup_cost'          => 200.00,
					'waiting_price'         => 35.00,
					'return_startup_cost'   => 50.00,
					'return_km_price'       => 1.50,
					'return_hourly_price'   => 35.00,
					'return_discount_type'  => 'percentage',
					'return_discount_value' => 0,
					'sort_order'            => 3,
					'active'                => 1,
				),
			);

			foreach ( $defaults as $vehicle ) {
				$wpdb->insert( $vehicles_table, $vehicle ); // phpcs:ignore
			}
		}
	}
}
