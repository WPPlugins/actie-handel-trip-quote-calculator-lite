<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full admin UI: menus, all settings screens, request management and PDF
 * view.
 *
 * Lite has no license system, no translation-override admin pages, no
 * external API key management and no CSV export — see the "Upgrade to
 * Pro" page for what the Pro version adds.
 *
 * All write actions go through admin-post.php with nonce + capability
 * checks; there is no custom authentication layer.
 */
class TCCLite_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		$actions = array(
			'save_vehicle',
			'delete_vehicle',
			'toggle_vehicle',
			'save_calculation_settings',
			'save_home_base',
			'save_maps_settings',
			'save_email_settings',
			'send_test_email',
			'save_design_settings',
			'update_request_status',
			'delete_request',
			'view_request_pdf',
			'save_general_settings',
		);
		foreach ( $actions as $action ) {
			add_action( 'admin_post_tcclite_' . $action, array( $this, 'handle_' . $action ) );
		}
	}

	public function enqueue_assets( $hook ) {
		if ( strpos( $hook, 'touringcar' ) === false && strpos( $hook, 'tcclite-' ) === false ) {
			return;
		}
		wp_enqueue_style( 'tcclite-admin', TCCLITE_PLUGIN_URL . 'admin/css/tcclite-admin.css', array(), TCCLITE_VERSION );
		wp_enqueue_script( 'tcclite-admin', TCCLITE_PLUGIN_URL . 'admin/js/tcclite-admin.js', array(), TCCLITE_VERSION, true );
	}

	public function register_menu() {
		add_menu_page(
			__( 'Touringcar', 'actie-handel-trip-quote-calculator-lite' ),
			__( 'Touringcar', 'actie-handel-trip-quote-calculator-lite' ),
			TCCLite_Roles::CAP_MANAGE,
			'touringcar-calculator',
			array( $this, 'render_dashboard' ),
			'dashicons-car',
			56
		);

		add_submenu_page( 'touringcar-calculator', __( 'Dashboard', 'actie-handel-trip-quote-calculator-lite' ), __( 'Dashboard', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE, 'touringcar-calculator', array( $this, 'render_dashboard' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Requests', 'actie-handel-trip-quote-calculator-lite' ), __( 'Requests', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE, 'tcclite-requests', array( $this, 'render_requests' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Vehicles', 'actie-handel-trip-quote-calculator-lite' ), __( 'Vehicles', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE, 'tcclite-vehicles', array( $this, 'render_vehicles' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Calculation', 'actie-handel-trip-quote-calculator-lite' ), __( 'Calculation', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite-calculation', array( $this, 'render_calculation' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Google Maps', 'actie-handel-trip-quote-calculator-lite' ), __( 'Google Maps', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite-maps', array( $this, 'render_maps' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Email', 'actie-handel-trip-quote-calculator-lite' ), __( 'Email', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite-email', array( $this, 'render_email' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Design', 'actie-handel-trip-quote-calculator-lite' ), __( 'Design', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite-design', array( $this, 'render_design' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Settings', 'actie-handel-trip-quote-calculator-lite' ), __( 'Settings', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite-settings', array( $this, 'render_settings' ) );
		add_submenu_page( 'touringcar-calculator', __( 'Upgrade to Pro', 'actie-handel-trip-quote-calculator-lite' ), __( 'Upgrade to Pro', 'actie-handel-trip-quote-calculator-lite' ), TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite-upgrade', array( $this, 'render_upgrade' ) );
	}

	// ------------------------------------------------------------------
	// Dashboard
	// ------------------------------------------------------------------

	public function render_dashboard() {
		$recent = TCCLite_Request::get_paged( 1, 5 );
		include TCCLITE_PLUGIN_DIR . 'admin/views/dashboard.php';
	}

	// ------------------------------------------------------------------
	// Requests
	// ------------------------------------------------------------------

	public function render_requests() {
		$page   = isset( $_GET['paged'] ) ? max( 1, (int) $_GET['paged'] ) : 1; // phpcs:ignore
		$status = isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore
		$data   = TCCLite_Request::get_paged( $page, 20, $status );
		include TCCLITE_PLUGIN_DIR . 'admin/views/requests.php';
	}

	public function handle_update_request_status() {
		$this->guard( TCCLite_Roles::CAP_MANAGE, 'tcclite_update_request_status' );
		$id     = (int) ( $_POST['request_id'] ?? 0 ); // phpcs:ignore
		$status = sanitize_text_field( wp_unslash( $_POST['status'] ?? '' ) ); // phpcs:ignore
		TCCLite_Request::update_status( $id, $status );
		$this->redirect_back( 'tcclite-requests', array( 'updated' => 1 ) );
	}

	public function handle_delete_request() {
		$this->guard( TCCLite_Roles::CAP_MANAGE, 'tcclite_delete_request' );
		$id = (int) ( $_POST['request_id'] ?? 0 ); // phpcs:ignore
		TCCLite_Request::delete( $id );
		$this->redirect_back( 'tcclite-requests', array( 'deleted' => 1 ) );
	}

	public function handle_view_request_pdf() {
		if ( ! current_user_can( TCCLite_Roles::CAP_MANAGE ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'actie-handel-trip-quote-calculator-lite' ) );
		}
		check_admin_referer( 'tcclite_view_request_pdf' );
		$id = (int) ( $_GET['request_id'] ?? 0 ); // phpcs:ignore
		$r  = TCCLite_Request::get( $id );
		if ( ! $r ) {
			wp_die( esc_html__( 'Request not found.', 'actie-handel-trip-quote-calculator-lite' ) );
		}
		$this->render_request_pdf_page( $r );
		exit;
	}

	private function render_request_pdf_page( array $r ) {
		$t = TCCLite_I18n::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/request-pdf.php';
	}

	// ------------------------------------------------------------------
	// Vehicles
	// ------------------------------------------------------------------

	public function render_vehicles() {
		$vehicles = TCCLite_Vehicle::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/vehicles.php';
	}

	public function handle_save_vehicle() {
		$this->guard( TCCLite_Roles::CAP_MANAGE, 'tcclite_save_vehicle' );

		$id   = (int) ( $_POST['vehicle_id'] ?? 0 ); // phpcs:ignore
		$data = $this->collect_vehicle_fields();

		if ( $id > 0 ) {
			TCCLite_Vehicle::update( $id, $data );
		} else {
			TCCLite_Vehicle::create( $data );
		}
		$this->redirect_back( 'tcclite-vehicles', array( 'saved' => 1 ) );
	}

	private function collect_vehicle_fields() {
		return array(
			'name'                   => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ), // phpcs:ignore
			'home_base_address'     => sanitize_text_field( wp_unslash( $_POST['home_base_address'] ?? '' ) ), // phpcs:ignore
			'badge_text'             => sanitize_text_field( wp_unslash( $_POST['badge_text'] ?? '' ) ), // phpcs:ignore
			'capacity'               => $_POST['capacity'] ?? 0, // phpcs:ignore
			'km_price'               => $_POST['km_price'] ?? 0, // phpcs:ignore
			'hourly_price'           => $_POST['hourly_price'] ?? 0, // phpcs:ignore
			'startup_cost'           => $_POST['startup_cost'] ?? 0, // phpcs:ignore
			'waiting_price'          => $_POST['waiting_price'] ?? 0, // phpcs:ignore
			'return_startup_cost'    => $_POST['return_startup_cost'] ?? 0, // phpcs:ignore
			'return_km_price'        => $_POST['return_km_price'] ?? 0, // phpcs:ignore
			'return_hourly_price'    => $_POST['return_hourly_price'] ?? 0, // phpcs:ignore
			'return_discount_type'   => sanitize_text_field( wp_unslash( $_POST['return_discount_type'] ?? 'percentage' ) ), // phpcs:ignore
			'return_discount_value'  => $_POST['return_discount_value'] ?? 0, // phpcs:ignore
			'sort_order'             => $_POST['sort_order'] ?? 0, // phpcs:ignore
			'active'                 => ! empty( $_POST['active'] ) ? 1 : 0, // phpcs:ignore
		);
	}

	public function handle_delete_vehicle() {
		$this->guard( TCCLite_Roles::CAP_MANAGE, 'tcclite_delete_vehicle' );
		TCCLite_Vehicle::delete( (int) ( $_POST['vehicle_id'] ?? 0 ) ); // phpcs:ignore
		$this->redirect_back( 'tcclite-vehicles', array( 'deleted' => 1 ) );
	}

	public function handle_toggle_vehicle() {
		$this->guard( TCCLite_Roles::CAP_MANAGE, 'tcclite_toggle_vehicle' );
		$id     = (int) ( $_POST['vehicle_id'] ?? 0 ); // phpcs:ignore
		$active = ! empty( $_POST['active'] ); // phpcs:ignore
		TCCLite_Vehicle::set_active( $id, $active );
		$this->redirect_back( 'tcclite-vehicles', array( 'saved' => 1 ) );
	}

	// ------------------------------------------------------------------
	// Calculation / home base
	// ------------------------------------------------------------------

	public function render_calculation() {
		$settings = TCCLite_Settings::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/calculation.php';
	}

	public function handle_save_calculation_settings() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_save_calculation_settings' );

		TCCLite_Settings::update(
			array(
			'default_km_price'      => sanitize_text_field( wp_unslash( $_POST['default_km_price'] ?? 0 ) ), // phpcs:ignore
			'default_hourly_price'  => sanitize_text_field( wp_unslash( $_POST['default_hourly_price'] ?? 0 ) ), // phpcs:ignore
			'default_startup_cost'  => sanitize_text_field( wp_unslash( $_POST['default_startup_cost'] ?? 0 ) ), // phpcs:ignore
			'default_waiting_price' => sanitize_text_field( wp_unslash( $_POST['default_waiting_price'] ?? 0 ) ), // phpcs:ignore
			'return_startup_cost'   => sanitize_text_field( wp_unslash( $_POST['return_startup_cost'] ?? 0 ) ), // phpcs:ignore
			'return_km_price'       => sanitize_text_field( wp_unslash( $_POST['return_km_price'] ?? 0 ) ), // phpcs:ignore
			'return_hourly_price'   => sanitize_text_field( wp_unslash( $_POST['return_hourly_price'] ?? 0 ) ), // phpcs:ignore
			'time_rounding'         => sanitize_text_field( wp_unslash( $_POST['time_rounding'] ?? 'none' ) ), // phpcs:ignore
			'waive_return_startup'  => ! empty( $_POST['waive_return_startup'] ), // phpcs:ignore
			)
		);

		$this->redirect_back( 'tcclite-calculation', array( 'saved' => 1 ) );
	}

	public function handle_save_home_base() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_save_home_base' );

		TCCLite_Settings::update(
			array(
			'home_base_address'  => sanitize_text_field( wp_unslash( $_POST['home_base_address'] ?? '' ) ), // phpcs:ignore
			'home_base_lat'      => sanitize_text_field( wp_unslash( $_POST['home_base_lat'] ?? '' ) ), // phpcs:ignore
			'home_base_lng'      => sanitize_text_field( wp_unslash( $_POST['home_base_lng'] ?? '' ) ), // phpcs:ignore
			'home_base_place_id' => sanitize_text_field( wp_unslash( $_POST['home_base_place_id'] ?? '' ) ), // phpcs:ignore
			)
		);

		$this->redirect_back( 'tcclite-calculation', array( 'saved' => 1 ) );
	}

	// ------------------------------------------------------------------
	// Google Maps
	// ------------------------------------------------------------------

	public function render_maps() {
		$settings = TCCLite_Settings::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/maps.php';
	}

	public function handle_save_maps_settings() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_save_maps_settings' );

		TCCLite_Settings::update(
			array(
			'google_maps_browser_key' => sanitize_text_field( wp_unslash( $_POST['google_maps_browser_key'] ?? '' ) ), // phpcs:ignore
			'google_maps_server_key'  => sanitize_text_field( wp_unslash( $_POST['google_maps_server_key'] ?? '' ) ), // phpcs:ignore
			)
		);

		$this->redirect_back( 'tcclite-maps', array( 'saved' => 1 ) );
	}

	// ------------------------------------------------------------------
	// Email
	// ------------------------------------------------------------------

	public function render_email() {
		$settings = TCCLite_Settings::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/email.php';
	}

	public function handle_save_email_settings() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_save_email_settings' );

		TCCLite_Settings::update(
			array(
			'notification_email'     => sanitize_email( wp_unslash( $_POST['notification_email'] ?? '' ) ), // phpcs:ignore
			'email_sender_name'      => sanitize_text_field( wp_unslash( $_POST['email_sender_name'] ?? '' ) ), // phpcs:ignore
			'email_sender_address'   => sanitize_email( wp_unslash( $_POST['email_sender_address'] ?? '' ) ), // phpcs:ignore
			'use_woocommerce_mailer' => ! empty( $_POST['use_woocommerce_mailer'] ), // phpcs:ignore
			)
		);

		$this->redirect_back( 'tcclite-email', array( 'saved' => 1 ) );
	}

	public function handle_send_test_email() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_send_test_email' );
		$to = sanitize_email( wp_unslash( $_POST['test_email_to'] ?? '' ) ); // phpcs:ignore
		if ( $to ) {
			TCCLite_Email::send_test_email( $to );
			$this->redirect_back( 'tcclite-email', array( 'test_sent' => 1 ) );
		}
		$this->redirect_back( 'tcclite-email', array( 'test_failed' => 1 ) );
	}

	// ------------------------------------------------------------------
	// Design
	// ------------------------------------------------------------------

	public function render_design() {
		$settings = TCCLite_Settings::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/design.php';
	}

	public function handle_save_design_settings() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_save_design_settings' );

		TCCLite_Settings::update(
			array(
			'company_name'    => sanitize_text_field( wp_unslash( $_POST['company_name'] ?? '' ) ), // phpcs:ignore
			'color_primary'   => sanitize_hex_color( wp_unslash( $_POST['color_primary'] ?? '' ) ), // phpcs:ignore
			'color_secondary' => sanitize_hex_color( wp_unslash( $_POST['color_secondary'] ?? '' ) ), // phpcs:ignore
			'color_background' => sanitize_hex_color( wp_unslash( $_POST['color_background'] ?? '' ) ), // phpcs:ignore
			'color_text'      => sanitize_hex_color( wp_unslash( $_POST['color_text'] ?? '' ) ), // phpcs:ignore
			'color_button'    => sanitize_hex_color( wp_unslash( $_POST['color_button'] ?? '' ) ), // phpcs:ignore
			'color_accent'    => sanitize_hex_color( wp_unslash( $_POST['color_accent'] ?? '' ) ), // phpcs:ignore
			)
		);

		$this->redirect_back( 'tcclite-design', array( 'saved' => 1 ) );
	}

	// ------------------------------------------------------------------
	// Settings (general)
	// ------------------------------------------------------------------

	public function render_settings() {
		$settings = TCCLite_Settings::get_all();
		include TCCLITE_PLUGIN_DIR . 'admin/views/settings.php';
	}

	public function handle_save_general_settings() {
		$this->guard( TCCLite_Roles::CAP_MANAGE_SETTINGS, 'tcclite_save_general_settings' );

		$distance_unit = sanitize_text_field( wp_unslash( $_POST['distance_unit'] ?? 'km' ) ); // phpcs:ignore
		if ( ! in_array( $distance_unit, array( 'km', 'mi' ), true ) ) {
			$distance_unit = 'km';
		}

		$currency_symbol = sanitize_text_field( wp_unslash( $_POST['currency_symbol'] ?? '€' ) ); // phpcs:ignore
		if ( '' === trim( $currency_symbol ) ) {
			$currency_symbol = '€';
		}

		TCCLite_Settings::update(
			array(
				'currency_symbol'  => $currency_symbol,
				'distance_unit'    => $distance_unit,
			'privacy_policy_url'   => esc_url_raw( wp_unslash( $_POST['privacy_policy_url'] ?? '' ) ), // phpcs:ignore
			'honeypot_enabled'     => ! empty( $_POST['honeypot_enabled'] ), // phpcs:ignore
			'recaptcha_site_key'   => sanitize_text_field( wp_unslash( $_POST['recaptcha_site_key'] ?? '' ) ), // phpcs:ignore
			'recaptcha_secret_key' => sanitize_text_field( wp_unslash( $_POST['recaptcha_secret_key'] ?? '' ) ), // phpcs:ignore
			)
		);

		$this->redirect_back( 'tcclite-settings', array( 'saved' => 1 ) );
	}

	// ------------------------------------------------------------------
	// Upgrade to Pro
	// ------------------------------------------------------------------

	public function render_upgrade() {
		include TCCLITE_PLUGIN_DIR . 'admin/views/upgrade.php';
	}

	// ------------------------------------------------------------------
	// Helpers
	// ------------------------------------------------------------------

	private function guard( $capability, $nonce_action ) {
		if ( ! current_user_can( $capability ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'actie-handel-trip-quote-calculator-lite' ) );
		}
		check_admin_referer( $nonce_action );
	}

	private function redirect_back( $page, array $query_args ) {
		$url = add_query_arg( array_merge( array( 'page' => $page ), $query_args ), admin_url( 'admin.php' ) );
		wp_safe_redirect( $url );
		exit;
	}
}
