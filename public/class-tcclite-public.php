<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Public side of the plugin: the calculator shortcode, a standalone embed
 * page, and loading the corresponding JS/CSS.
 *
 * Lite is shortcode-only and has no license gating or route-map visual
 * feature; numeric distance/duration remain part of the core calculator.
 */
class TCCLite_Public {

	/**
	 * Prevents the assets (specifically wp_localize_script(), which keeps
	 * MERGING data for the same handle on repeated calls instead of
	 * replacing it) from being registered twice when both the early
	 * wp_enqueue_scripts hook and the shortcode itself call them.
	 */
	private static $calculator_assets_loaded = false;

	public function __construct() {
		add_shortcode( 'touringcar_calculator', array( $this, 'render_shortcode' ) );

		add_action( 'init', array( $this, 'maybe_render_embed_page' ) );

		// Important: register assets as early as possible (before wp_head is
		// printed), so the stylesheet actually ends up in <head>. Enqueuing
		// from the shortcode itself is too late for CSS (which is only
		// printed in wp_head, not again in the footer), which would
		// otherwise result in an unstyled page without step-by-step structure.
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_preload_assets' ) );
	}

	/**
	 * Detects whether the current page/post contains the shortcode and, if
	 * so, loads the corresponding assets right away, at the normal, early
	 * moment.
	 */
	public function maybe_preload_assets() {
		if ( ! is_singular() ) {
			return;
		}

		$post = get_post();
		if ( ! $post ) {
			return;
		}

		// has_shortcode() covers normal editor content. For widgets,
		// page builders or templates where the shortcode is used outside
		// post_content, the fallback in render_shortcode() still makes
		// sure the stylesheet is printed, even if this early detection
		// finds nothing.
		if ( has_shortcode( $post->post_content, 'touringcar_calculator' ) ) {
			$this->enqueue_calculator_assets();
		}
	}

	// ------------------------------------------------------------------
	// Assets
	// ------------------------------------------------------------------

	public function enqueue_calculator_assets() {
		if ( self::$calculator_assets_loaded ) {
			return;
		}
		self::$calculator_assets_loaded = true;

		$settings = TCCLite_Settings::get_all();

		wp_enqueue_style( 'tcclite-calculator', TCCLITE_PLUGIN_URL . 'public/css/tcclite-calculator.css', array(), TCCLITE_VERSION );
		wp_enqueue_script( 'tcclite-public', TCCLITE_PLUGIN_URL . 'public/js/tcclite-calculator.js', array(), TCCLITE_VERSION, true );

		if ( ! empty( $settings['google_maps_browser_key'] ) ) {
			wp_enqueue_script(
				'tcclite-google-maps',
				'https://maps.googleapis.com/maps/api/js?key=' . rawurlencode( $settings['google_maps_browser_key'] ) . '&libraries=places',
				array(),
				null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- external API, versioned by Google.
				true
			);
		}

		if ( ! empty( $settings['recaptcha_site_key'] ) && ! empty( $settings['recaptcha_secret_key'] ) ) {
			wp_enqueue_script(
				'tcclite-recaptcha',
				'https://www.google.com/recaptcha/api.js?render=' . rawurlencode( $settings['recaptcha_site_key'] ),
				array(),
				null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- external API, versioned by Google.
				true
			);
		}

		wp_localize_script(
			'tcclite-public',
			'TCCLITE_CONFIG',
			array(
				'recaptchaSiteKey' => ( ! empty( $settings['recaptcha_site_key'] ) && ! empty( $settings['recaptcha_secret_key'] ) ) ? $settings['recaptcha_site_key'] : '',
				'restUrl'          => esc_url_raw( rest_url( 'tcclite/v1' ) ),
				'nonce'            => wp_create_nonce( 'wp_rest' ),
				'colors'           => array(
					'primary'    => $settings['color_primary'],
					'secondary'  => $settings['color_secondary'],
					'background' => $settings['color_background'],
					'text'       => $settings['color_text'],
					'button'     => $settings['color_button'],
					'accent'     => $settings['color_accent'],
				),
				'currencySymbol'   => $settings['currency_symbol'],
				'distanceUnit'     => $settings['distance_unit'],
				'i18n'             => TCCLite_I18n::get_for_wizard_js(),
			)
		);

		// Apply the colors chosen in the admin as CSS custom properties, so
		// the design settings actually take effect.
		wp_add_inline_style( 'tcclite-calculator', $this->build_color_css( $settings ) );
	}

	private function build_color_css( array $settings ) {
		return sprintf(
			'.tcclite-wizard{--tcclite-primary:%1$s;--tcclite-secondary:%2$s;--tcclite-background:%3$s;--tcclite-text:%4$s;--tcclite-button:%5$s;--tcclite-accent:%6$s;}',
			( sanitize_hex_color( $settings['color_primary'] ) ? sanitize_hex_color( $settings['color_primary'] ) : '#0b3d62' ),
			( sanitize_hex_color( $settings['color_secondary'] ) ? sanitize_hex_color( $settings['color_secondary'] ) : '#1f6fb2' ),
			( sanitize_hex_color( $settings['color_background'] ) ? sanitize_hex_color( $settings['color_background'] ) : '#f5f7fa' ),
			( sanitize_hex_color( $settings['color_text'] ) ? sanitize_hex_color( $settings['color_text'] ) : '#1c1c1c' ),
			( sanitize_hex_color( $settings['color_button'] ) ? sanitize_hex_color( $settings['color_button'] ) : '#0b3d62' ),
			( sanitize_hex_color( $settings['color_accent'] ) ? sanitize_hex_color( $settings['color_accent'] ) : '#ffb703' )
		);
	}

	// ------------------------------------------------------------------
	// Shortcode
	// ------------------------------------------------------------------

	public function render_shortcode() {
		$already_registered = wp_style_is( 'tcclite-calculator', 'enqueued' ) || wp_style_is( 'tcclite-calculator', 'done' );
		$this->enqueue_calculator_assets();

		ob_start();
		// Safety net: if the stylesheet wasn't already registered early
		// (via wp_enqueue_scripts) — for example because the shortcode is
		// placed via a widget, page builder or block instead of directly
		// in the page content — this late wp_enqueue_style() is too late
		// for CSS to still appear in <head>. In that case, print the
		// stylesheet directly in the shortcode output, so the styling and
		// step structure are always visible.
		if ( ! $already_registered && ! wp_style_is( 'tcclite-calculator', 'done' ) ) {
			wp_print_styles( 'tcclite-calculator' );
		}
		include TCCLITE_PLUGIN_DIR . 'templates/calculator-wizard.php';
		return ob_get_clean();
	}

	// ------------------------------------------------------------------
	// Standalone embed page (e.g. for iframe use)
	// ------------------------------------------------------------------

	public function maybe_render_embed_page() {
		if ( empty( $_GET['tcclite_calculator'] ) ) { // phpcs:ignore
			return;
		}

		nocache_headers();
		?>
		<!DOCTYPE html>
		<html <?php language_attributes(); ?>>
		<head>
			<meta charset="<?php bloginfo( 'charset' ); ?>">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<title>Touringcar Calculator</title>
			<?php
			$this->enqueue_calculator_assets();
			wp_print_styles();
			wp_print_head_scripts();
			?>
		</head>
		<body>
			<?php include TCCLITE_PLUGIN_DIR . 'templates/calculator-wizard.php'; ?>
			<?php wp_print_footer_scripts(); ?>
		</body>
		</html>
		<?php
		exit;
	}
}
