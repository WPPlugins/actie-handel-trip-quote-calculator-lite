<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * De 9-stappen wizard. Alle teksten komen uit TCCLite_I18n, zodat de beheerder
 * ze via "Vertaling" kan aanpassen.
 */
$tcclite_t = TCCLite_I18n::get_all();
?>
<div class="tcclite-wizard" id="tcclite-wizard" role="group" aria-label="<?php echo esc_attr( $tcclite_t['wizard_aria_label'] ); ?>">

	<div class="tcclite-error" id="tcclite-error" style="display:none;"></div>

	<!-- Stap 1: Aantal gasten -->
	<div class="tcclite-step active" data-step="1">
		<h2><?php echo esc_html( $tcclite_t['step1_title'] ); ?></h2>
		<label for="tcclite-passengers"><?php echo esc_html( $tcclite_t['step1_question'] ); ?></label>
		<input type="number" id="tcclite-passengers" min="1" placeholder="<?php echo esc_attr( $tcclite_t['step1_placeholder'] ); ?>">
		<div class="tcclite-actions">
			<span></span>
			<button type="button" class="tcclite-btn-primary tcclite-next"><?php echo esc_html( $tcclite_t['btn_next'] ); ?></button>
		</div>
	</div>

	<!-- Stap 2: Touringcar -->
	<div class="tcclite-step" data-step="2">
		<h2><?php echo esc_html( $tcclite_t['step2_title'] ); ?></h2>
		<p><?php echo esc_html( $tcclite_t['step2_help'] ); ?></p>
		<div id="tcclite-vehicle-list" aria-label="<?php echo esc_attr( $tcclite_t['step2_aria_label'] ); ?>">
			<p><?php echo esc_html( $tcclite_t['loading_vehicles'] ); ?></p>
		</div>
		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary tcclite-next"><?php echo esc_html( $tcclite_t['btn_next'] ); ?></button>
		</div>
	</div>

	<!-- Stap 3: Route -->
	<div class="tcclite-step" data-step="3">
		<h2><?php echo esc_html( $tcclite_t['step3_title'] ); ?></h2>
		<label for="tcclite-start"><?php echo esc_html( $tcclite_t['label_start'] ); ?></label>
		<input type="text" id="tcclite-start" placeholder="<?php echo esc_attr( $tcclite_t['placeholder_address'] ); ?>">

		<label for="tcclite-stop"><?php echo esc_html( $tcclite_t['label_stop'] ); ?> <span class="tcclite-optional"><?php echo esc_html( $tcclite_t['optional_suffix'] ); ?></span></label>
		<input type="text" id="tcclite-stop" placeholder="<?php echo esc_attr( $tcclite_t['placeholder_address'] ); ?>">

		<label for="tcclite-destination"><?php echo esc_html( $tcclite_t['label_destination'] ); ?></label>
		<input type="text" id="tcclite-destination" placeholder="<?php echo esc_attr( $tcclite_t['placeholder_address'] ); ?>">

		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary tcclite-next"><?php echo esc_html( $tcclite_t['btn_next'] ); ?></button>
		</div>
	</div>

	<!-- Stap 4: Type rit -->
	<div class="tcclite-step" data-step="4">
		<h2><?php echo esc_html( $tcclite_t['step4_title'] ); ?></h2>
		<label><input type="radio" name="tcclite-trip-type" id="tcclite-trip-single" value="single" checked> <?php echo esc_html( $tcclite_t['trip_single'] ); ?></label>
		<label><input type="radio" name="tcclite-trip-type" id="tcclite-trip-return" value="return"> <?php echo esc_html( $tcclite_t['trip_return'] ); ?></label>
		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary tcclite-next"><?php echo esc_html( $tcclite_t['btn_next'] ); ?></button>
		</div>
	</div>

	<!-- Stap 5: Datum en tijd -->
	<div class="tcclite-step" data-step="5">
		<h2><?php echo esc_html( $tcclite_t['step5_title'] ); ?></h2>
		<label for="tcclite-trip-date"><?php echo esc_html( $tcclite_t['label_trip_date'] ); ?></label>
		<input type="date" id="tcclite-trip-date">

		<label for="tcclite-departure-time"><?php echo esc_html( $tcclite_t['label_departure_time'] ); ?></label>
		<input type="time" id="tcclite-departure-time">

		<div id="tcclite-return-time-wrap" style="display:none;">
			<label for="tcclite-return-date"><?php echo esc_html( $tcclite_t['label_return_date'] ); ?></label>
			<input type="date" id="tcclite-return-date">

			<label for="tcclite-return-time"><?php echo esc_html( $tcclite_t['label_return_time'] ); ?></label>
			<input type="time" id="tcclite-return-time">
		</div>

		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary tcclite-next"><?php echo esc_html( $tcclite_t['btn_next'] ); ?></button>
		</div>
	</div>

	<!-- Stap 6: Wachttijd -->
	<div class="tcclite-step" data-step="6">
		<h2><?php echo esc_html( $tcclite_t['step6_title'] ); ?></h2>
		<p class="tcclite-help"><?php echo esc_html( $tcclite_t['step6_help'] ); ?></p>
		<label for="tcclite-waiting-hours"><?php echo esc_html( $tcclite_t['label_waiting_hours'] ); ?></label>
		<input type="number" id="tcclite-waiting-hours" min="0" step="0.5" value="0">
		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary" id="tcclite-calculate-btn"><?php echo esc_html( $tcclite_t['btn_calculate'] ); ?></button>
		</div>
	</div>

	<!-- Stap 7: Overzicht / resultaat -->
	<div class="tcclite-step" data-step="7">
		<h2><?php echo esc_html( $tcclite_t['step7_title'] ); ?></h2>
		<p class="tcclite-disclaimer"><?php echo esc_html( $tcclite_t['disclaimer'] ); ?></p>
		<div id="tcclite-summary"></div>
		<div class="tcclite-summary-total" id="tcclite-total-price"></div>
		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary tcclite-next" id="tcclite-to-quote-form"><?php echo esc_html( $tcclite_t['btn_request_quote'] ); ?></button>
		</div>
	</div>

	<!-- Stap 8: Offerteformulier -->
	<div class="tcclite-step" data-step="8">
		<h2><?php echo esc_html( $tcclite_t['btn_request_quote'] ); ?></h2>

		<label for="tcclite-customer-name"><?php echo esc_html( $tcclite_t['label_name'] ); ?></label>
		<input type="text" id="tcclite-customer-name">

		<label for="tcclite-company"><?php echo esc_html( $tcclite_t['label_company'] ); ?> <span class="tcclite-optional"><?php echo esc_html( $tcclite_t['optional_suffix'] ); ?></span></label>
		<input type="text" id="tcclite-company">

		<label for="tcclite-email"><?php echo esc_html( $tcclite_t['label_email'] ); ?></label>
		<input type="email" id="tcclite-email">

		<label for="tcclite-phone"><?php echo esc_html( $tcclite_t['label_phone'] ); ?> <span class="tcclite-optional"><?php echo esc_html( $tcclite_t['optional_suffix'] ); ?></span></label>
		<input type="tel" id="tcclite-phone">

		<label for="tcclite-remarks"><?php echo esc_html( $tcclite_t['label_remarks'] ); ?> <span class="tcclite-optional"><?php echo esc_html( $tcclite_t['optional_suffix'] ); ?></span></label>
		<textarea id="tcclite-remarks" rows="3"></textarea>

		<!-- Honeypot: moet leeg blijven -->
		<div style="position:absolute; left:-9999px;" aria-hidden="true">
			<label for="tcclite-website"><?php esc_html_e( 'Website', 'actie-handel-trip-quote-calculator-lite' ); ?></label>
			<input type="text" id="tcclite-website" name="website" tabindex="-1" autocomplete="off">
		</div>

		<label>
			<input type="checkbox" id="tcclite-privacy-accepted">
			<?php echo esc_html( $tcclite_t['label_privacy_prefix'] ); ?>
			<?php $tcclite_privacy_url = TCCLite_Settings::get( 'privacy_policy_url' ); ?>
			<?php if ( $tcclite_privacy_url ) : ?>
				<a href="<?php echo esc_url( $tcclite_privacy_url ); ?>" target="_blank"><?php echo esc_html( $tcclite_t['label_privacy_link_text'] ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $tcclite_t['label_privacy_link_text'] ); ?>
			<?php endif; ?>
		</label>

		<div class="tcclite-actions">
			<button type="button" class="tcclite-btn-secondary tcclite-back"><?php echo esc_html( $tcclite_t['btn_back'] ); ?></button>
			<button type="button" class="tcclite-btn-primary" id="tcclite-submit-quote"><?php echo esc_html( $tcclite_t['btn_submit_quote'] ); ?></button>
		</div>
	</div>

	<!-- Stap 9: Bevestiging -->
	<div class="tcclite-step" data-step="9">
		<div class="tcclite-confirmation">
			<h2><?php echo esc_html( $tcclite_t['confirmation_title'] ); ?></h2>
			<p><?php echo esc_html( $tcclite_t['confirmation_text'] ); ?></p>
		</div>
	</div>
</div>
