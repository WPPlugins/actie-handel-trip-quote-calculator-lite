(function () {
	'use strict';

	if (typeof TCCLITE_CONFIG === 'undefined') {
		return;
	}

	var i18n = TCCLITE_CONFIG.i18n || {};
	var wizard = document.getElementById('tcclite-wizard');
	if (!wizard) {
		return;
	}

	var state = {
		step: 1,
		passengers: null,
		vehicles: {}, // { id: count }
		vehicleMeta: {}, // { id: { name, capacity } }
		start: '',
		stop: '',
		destination: '',
		tripType: 'single',
		tripDate: '',
		departureTime: '',
		returnDate: '',
		returnTime: '',
		waitingHours: 0,
		autoWaitingMinutes: 0,
		calcId: null,
		totalPrice: null,
		distanceKm: null,
		durationMinutes: null
	};

	function $(id) {
		return document.getElementById(id);
	}

	function showError(message) {
		var el = $('tcclite-error');
		if (!el) { return; }
		el.textContent = message;
		el.style.display = 'block';
	}

	function clearError() {
		var el = $('tcclite-error');
		if (!el) { return; }
		el.style.display = 'none';
		el.textContent = '';
	}

	function goToStep(step) {
		var steps = wizard.querySelectorAll('.tcclite-step');
		steps.forEach(function (stepEl) {
			var isActive = parseInt(stepEl.getAttribute('data-step'), 10) === step;
			stepEl.classList.toggle('active', isActive);
			// Toon/verberg ook via een inline stijl, als vangnet voor het
			// geval de externe stylesheet (bijv. door caching/pagebuilders/
			// thema-CSS) niet of niet op tijd wordt geladen: de stappen
			// moeten hoe dan ook correct door elkaar heen schakelen.
			stepEl.style.display = isActive ? 'block' : 'none';
		});
		state.step = step;
		clearError();
	}

	function escapeHtml(str) {
		var div = document.createElement('div');
		div.appendChild(document.createTextNode(str));
		return div.innerHTML;
	}

	function formatDuration(minutes) {
		minutes = Math.max(0, parseInt(minutes, 10) || 0);
		var hours = Math.floor(minutes / 60);
		var rest = minutes % 60;
		if (hours > 0 && rest > 0) {
			return hours + ' ' + i18n.unit_hour + ' ' + rest + ' ' + i18n.unit_minute;
		} else if (hours > 0) {
			return hours + ' ' + i18n.unit_hour;
		}
		return rest + ' ' + i18n.unit_minute;
	}

	// Zelfde omrekenfactor als TCCLite_Format::KM_TO_MILES in PHP, zodat de
	// weergave consistent is tussen frontend en backend. De onderliggende
	// waarde (km) komt altijd zo van de server; alleen de WEERGAVE wordt
	// hier omgezet naar de ingestelde eenheid.
	var KM_TO_MILES = 0.621371;

	function formatKm(km) {
		var useMiles = TCCLITE_CONFIG.distanceUnit === 'mi';
		var value = useMiles ? Math.round(km * KM_TO_MILES * 10) / 10 : km;
		var unit = useMiles ? i18n.unit_mile : i18n.unit_km;
		return value + ' ' + unit;
	}

	function formatWaitingHours(hours) {
		return hours + ' ' + i18n.unit_hour;
	}

	// --- Stap 1: aantal gasten -------------------------------------------

	function validatePassengers() {
		var val = parseInt($('tcclite-passengers').value, 10);
		if (!val || val < 1) {
			showError(i18n.error_passengers);
			return false;
		}
		state.passengers = val;
		return true;
	}

	// --- Stap 2: voertuigen ------------------------------------------------

	function loadVehicles() {
		var list = $('tcclite-vehicle-list');
		list.innerHTML = '<p>' + escapeHtml(i18n.loading_vehicles) + '</p>';

		// Geen min_capacity-filter: de klant moet altijd alle actieve
		// touringcars kunnen zien en zo nodig meerdere bussen combineren
		// (via de +/- teller) als de groep groter is dan één bus.
		var url = TCCLITE_CONFIG.restUrl + '/vehicles';

		fetch(url, { headers: { 'X-WP-Nonce': TCCLITE_CONFIG.nonce } })
			.then(function (res) { return res.json(); })
			.then(function (data) {
				if (!data.success || !data.vehicles || !data.vehicles.length) {
					list.innerHTML = '<p>' + escapeHtml(i18n.no_vehicles_found) + '</p>';
					return;
				}
				renderVehicleOptions(data.vehicles);
			})
			.catch(function () {
				list.innerHTML = '<p>' + escapeHtml(i18n.error_generic) + '</p>';
			});
	}

	function renderVehicleOptions(vehicles) {
		var list = $('tcclite-vehicle-list');
		list.innerHTML = '';
		state.vehicles = {};
		state.vehicleMeta = {};

		vehicles.forEach(function (v) {
			state.vehicleMeta[v.id] = v;

			var row = document.createElement('div');
			row.className = 'tcclite-vehicle-option';
			row.innerHTML =
				'<div><strong>' + escapeHtml(v.name) + '</strong> ' + escapeHtml(String(i18n.vehicle_capacity || 'max. {count} p.').replace('{count}', v.capacity)) +
				(v.badge ? '<small class="tcclite-vehicle-badge">' + escapeHtml(v.badge) + '</small>' : '') + '</div>' +
				'<div class="tcclite-stepper">' +
				'<button type="button" class="tcclite-dec" data-id="' + v.id + '">-</button>' +
				'<span id="tcclite-count-' + v.id + '">0</span>' +
				'<button type="button" class="tcclite-inc" data-id="' + v.id + '">+</button>' +
				'</div>';
			list.appendChild(row);
		});

		list.querySelectorAll('.tcclite-inc').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var id = btn.getAttribute('data-id');
				state.vehicles[id] = (state.vehicles[id] || 0) + 1;
				$('tcclite-count-' + id).textContent = state.vehicles[id];
				btn.closest('.tcclite-vehicle-option').classList.toggle('selected', state.vehicles[id] > 0);
			});
		});
		list.querySelectorAll('.tcclite-dec').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var id = btn.getAttribute('data-id');
				state.vehicles[id] = Math.max(0, (state.vehicles[id] || 0) - 1);
				$('tcclite-count-' + id).textContent = state.vehicles[id];
				btn.closest('.tcclite-vehicle-option').classList.toggle('selected', state.vehicles[id] > 0);
			});
		});
	}

	function validateVehicles() {
		var hasAny = Object.keys(state.vehicles).some(function (id) {
			return state.vehicles[id] > 0;
		});
		if (!hasAny) {
			showError(i18n.error_no_vehicle);
			return false;
		}
		return true;
	}

	// --- Stap 3: route -------------------------------------------------

	function wireAutocomplete() {
		if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
			return;
		}
		['tcclite-start', 'tcclite-stop', 'tcclite-destination'].forEach(function (id) {
			var input = $(id);
			if (input) {
				new google.maps.places.Autocomplete(input);
			}
		});
	}

	function validateRoute() {
		state.start = $('tcclite-start').value.trim();
		state.stop = $('tcclite-stop').value.trim();
		state.destination = $('tcclite-destination').value.trim();
		if (!state.start || !state.destination) {
			showError(i18n.error_route);
			return false;
		}
		return true;
	}

	// --- Stap 4: type rit -------------------------------------------------

	function captureTripType() {
		state.tripType = $('tcclite-trip-return').checked ? 'return' : 'single';
		$('tcclite-return-time-wrap').style.display = state.tripType === 'return' ? 'block' : 'none';

		// Handy default: the return usually falls on the same date as
		// departure. The customer can still change it for a multi-day trip.
		var returnDateInput = $('tcclite-return-date');
		var tripDateInput = $('tcclite-trip-date');
		if (state.tripType === 'return' && returnDateInput && tripDateInput && !returnDateInput.value) {
			returnDateInput.value = tripDateInput.value;
		}
	}

	// --- Stap 5: datum/tijd -------------------------------------------------

	function validateDateTime() {
		state.tripDate = $('tcclite-trip-date').value;
		state.departureTime = $('tcclite-departure-time').value;
		state.returnDate = state.tripType === 'return' ? ($('tcclite-return-date').value || state.tripDate) : '';
		state.returnTime = state.tripType === 'return' ? $('tcclite-return-time').value : '';

		if (!state.tripDate || !state.departureTime) {
			showError(i18n.error_datetime);
			return false;
		}
		if (state.tripType === 'return' && state.returnTime && state.returnDate < state.tripDate) {
			showError(i18n.error_datetime);
			return false;
		}
		return true;
	}

	// --- Stap 6: wachttijd + berekening -------------------------------------------------

	function calculate() {
		state.waitingHours = parseFloat($('tcclite-waiting-hours').value) || 0;

		var btn = $('tcclite-calculate-btn');
		var originalText = btn.textContent;
		btn.textContent = i18n.calculating;
		btn.disabled = true;

		var vehiclesPayload = Object.keys(state.vehicles)
			.filter(function (id) { return state.vehicles[id] > 0; })
			.map(function (id) { return { id: parseInt(id, 10), count: state.vehicles[id] }; });

		var payload = {
			startLocation: state.start,
			stopLocation: state.stop,
			destination: state.destination,
			tripType: state.tripType,
			departureDate: state.tripDate,
			departureTime: state.departureTime,
			returnDate: state.returnDate,
			returnTime: state.returnTime,
			waitingMinutes: Math.round(state.waitingHours * 60),
			vehicles: vehiclesPayload
		};

		fetch(TCCLITE_CONFIG.restUrl + '/calculate', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': TCCLITE_CONFIG.nonce },
			body: JSON.stringify(payload)
		})
			.then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
			.then(function (result) {
				btn.textContent = originalText;
				btn.disabled = false;

				if (!result.ok || !result.data.success) {
					showError(i18n.error_generic);
					return;
				}

				state.calcId = result.data.calcId;
				state.totalPrice = result.data.totalPrice;
				state.distanceKm = result.data.distanceKm;
				state.durationMinutes = result.data.durationMinutes;
				state.autoWaitingMinutes = result.data.autoWaitingMinutes || 0;

				renderResult();
				goToStep(7);
			})
			.catch(function () {
				btn.textContent = originalText;
				btn.disabled = false;
				showError(i18n.error_generic);
			});
	}

	function renderResult() {
		var rows = [];
		var tripTypeLabel = state.tripType === 'return' ? i18n.trip_return : i18n.trip_single;
		var roundTripSuffix = state.tripType === 'return' ? ' ' + i18n.summary_round_trip_suffix : '';

		var vehicleNames = Object.keys(state.vehicles)
			.filter(function (id) { return state.vehicles[id] > 0; })
			.map(function (id) {
				var meta = state.vehicleMeta[id] || {};
				return state.vehicles[id] + 'x ' + (meta.name || '');
			})
			.join(', ');

		rows.push([i18n.summary_passengers, state.passengers]);
		rows.push([i18n.summary_vehicles, vehicleNames]);
		rows.push([i18n.summary_start, state.start]);
		if (state.stop) {
			rows.push([i18n.summary_stop, state.stop]);
		}
		rows.push([i18n.summary_destination, state.destination]);
		rows.push([i18n.summary_trip_type, tripTypeLabel]);
		if (state.tripDate || state.departureTime) {
			rows.push([i18n.summary_departure, (state.tripDate + ' ' + state.departureTime).trim()]);
		}

		if (state.durationMinutes !== null) {
			rows.push([i18n.summary_duration, formatDuration(state.durationMinutes) + roundTripSuffix]);
		}
		if (state.distanceKm !== null) {
			rows.push([i18n.summary_distance, formatKm(state.distanceKm) + roundTripSuffix]);
		}
		if (state.tripType === 'return' && state.returnTime) {
			var returnTimeLabel = state.returnTime;
			if (state.returnDate && state.returnDate !== state.tripDate) {
				returnTimeLabel = state.returnDate + ' ' + state.returnTime;
			}
			rows.push([i18n.label_return_time, returnTimeLabel]);
		}
		if (state.autoWaitingMinutes > 0) {
			rows.push([i18n.summary_waiting_auto, formatWaitingHours(Math.round((state.autoWaitingMinutes / 60) * 10) / 10)]);
		}
		if (state.waitingHours > 0) {
			rows.push([i18n.summary_waiting, formatWaitingHours(state.waitingHours)]);
		}

		var html = '';
		rows.forEach(function (row) {
			html += '<div class="tcclite-summary-row"><span>' + escapeHtml(String(row[0])) + '</span><strong>' + escapeHtml(String(row[1])) + '</strong></div>';
		});
		$('tcclite-summary').innerHTML = html;
		$('tcclite-total-price').textContent = (TCCLITE_CONFIG.currencySymbol || '€') + ' ' + Number(state.totalPrice).toFixed(2);
	}

	// --- Stap 8: offerteformulier -------------------------------------------------

	function submitQuote() {
		var name = $('tcclite-customer-name').value.trim();
		var email = $('tcclite-email').value.trim();
		var privacyAccepted = $('tcclite-privacy-accepted').checked;

		if (!name || !email || !privacyAccepted) {
			showError(i18n.error_generic);
			return;
		}

		var vehicleSelection = Object.keys(state.vehicles)
			.filter(function (id) { return state.vehicles[id] > 0; })
			.map(function (id) {
				var meta = state.vehicleMeta[id] || {};
				return { id: parseInt(id, 10), name: meta.name || '', count: state.vehicles[id] };
			});

		var payload = {
			customerName: name,
			company: $('tcclite-company').value.trim(),
			email: email,
			phone: $('tcclite-phone').value.trim(),
			remarks: $('tcclite-remarks').value.trim(),
			website: $('tcclite-website').value, // honeypot
			privacyAccepted: privacyAccepted,
			tripDate: state.tripDate,
			departureTime: state.departureTime,
			returnDate: state.returnDate,
			returnTime: state.returnTime,
			passengers: state.passengers,
			startLocation: state.start,
			stopLocation: state.stop,
			destination: state.destination,
			tripType: state.tripType,
			waitingMinutes: Math.round(state.waitingHours * 60),
			vehicleSelection: vehicleSelection,
			calculatedPrice: state.totalPrice,
			calcId: state.calcId
		};

		var btn = $('tcclite-submit-quote');
		btn.disabled = true;

		// reCAPTCHA v3: fetch a token first when a site key is configured.
		if (TCCLITE_CONFIG.recaptchaSiteKey && window.grecaptcha && window.grecaptcha.ready) {
			window.grecaptcha.ready(function () {
				window.grecaptcha.execute(TCCLITE_CONFIG.recaptchaSiteKey, { action: 'tcclite_request' })
					.then(function (token) {
						payload.recaptchaToken = token;
						sendRequest(payload, btn);
					})
					.catch(function () { sendRequest(payload, btn); });
			});
		} else {
			sendRequest(payload, btn);
		}
	}

	function sendRequest(payload, btn) {
		fetch(TCCLITE_CONFIG.restUrl + '/request', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': TCCLITE_CONFIG.nonce },
			body: JSON.stringify(payload)
		})
			.then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
			.then(function (result) {
				btn.disabled = false;
				if (!result.ok || !result.data.success) {
					var detail = (result.data && result.data.message) ? ' (' + result.data.message + ')' : '';
					showError(i18n.error_generic + detail);
					return;
				}
				goToStep(9);
			})
			.catch(function () {
				btn.disabled = false;
				showError(i18n.error_generic);
			});
	}

	// --- Navigation -------------------------------------------------

	var stepValidators = {
		1: validatePassengers,
		2: validateVehicles,
		3: validateRoute,
		4: function () { captureTripType(); return true; },
		5: validateDateTime,
		6: function () { return true; } // berekening gebeurt via de eigen knop
	};

	wizard.querySelectorAll('.tcclite-next').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var currentStep = state.step;
			var validator = stepValidators[currentStep];
			if (validator && !validator()) {
				return;
			}
			clearError();

			if (currentStep === 1) {
				goToStep(2);
				loadVehicles();
				return;
			}
			if (currentStep === 3) {
				goToStep(4);
				return;
			}
			if (currentStep === 7) {
				goToStep(8);
				return;
			}
			goToStep(currentStep + 1);
		});
	});

	wizard.querySelectorAll('.tcclite-back').forEach(function (btn) {
		btn.addEventListener('click', function () {
			goToStep(Math.max(1, state.step - 1));
		});
	});

	var calcBtn = $('tcclite-calculate-btn');
	if (calcBtn) {
		calcBtn.addEventListener('click', calculate);
	}

	var submitBtn = $('tcclite-submit-quote');
	if (submitBtn) {
		submitBtn.addEventListener('click', submitQuote);
	}

	window.addEventListener('load', wireAutocomplete);

	// Zorg dat bij initialisatie gegarandeerd alleen stap 1 zichtbaar is,
	// ongeacht of de externe stylesheet is geladen (zie goToStep()).
	goToStep(1);
})();
