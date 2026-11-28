=== Actie-Handel Trip Quote Calculator Lite ===
Contributors: sponsrob1960
Donate link: https://shop.bus-direct.nl/
Tags: calculator, taxi, quote, google maps
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.5.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Trip price calculator for taxi and coach/bus companies: route distance from Google Maps, per-vehicle pricing and quote requests by email.

== Description ==

Actie-Handel Trip Quote Calculator Lite lets visitors of your website calculate an indicative price for a bustrip and send you a quote request. It works for coach- and bus companies as well as taxi companies.

**Features**

* Step-by-step calculator, placed with the shortcode `[touringcar_calculator]`.
* Route distance and duration calculated with the Google Maps Directions API.
* Vehicles with their own prices (per km, per hour, start-up cost, waiting time, return-trip prices and discount).
* Optional home base per vehicle: travel from and to the depot is charged. Leave it empty (for example for taxis) to charge only the customer's own route.
* One way and return trips, with automatic waiting time based on departure and return time.
* Optional label in small print per vehicle (for example "from price p.p.").
* Quote requests are stored in the admin and emailed to you; printable request overview.
* Colours, currency and kilometre/mile settings.
* Optional anti-spam: hidden honeypot field and Google reCAPTCHA v3.
* All texts are translatable through the standard WordPress translation system.
* live test version on https://shop.bus-direct.nl
* Smart and clean design, publish it on your website is easy, and it can be integrated into any mobile and responsive design.

A Pro version with extra features is available separately.
* Translate/override every customer-facing and admin text
* REST API key for external integrations
* Export / download requests (CSV)
* Google Maps route view for customers
* Support desk, 1 Year Priority Support https://shop.bus-direct.nl

== External services ==

This plugin connects to Google services. You need your own Google Maps API keys. Nothing is sent until you enter the keys on the **Touringcar → Google Maps** page.

**Google Maps JavaScript API and Places (address suggestions)**
Loaded in the visitor's browser on pages that contain the calculator, only when a browser API key has been entered. While a visitor types an address, the text typed and the visitor's IP address are sent to Google to provide suggestions.
Terms: https://cloud.google.com/maps-platform/terms
Privacy policy: https://policies.google.com/privacy

**Google Maps Directions API (route calculation)**
Called from your server when a visitor calculates a price. The pickup, stop and destination addresses (and the home base address of the selected vehicle, if set) are sent to Google to obtain the distance and travel time.
Terms: https://cloud.google.com/maps-platform/terms
Privacy policy: https://policies.google.com/privacy

**Google reCAPTCHA v3 (optional)**
Only used when you enter reCAPTCHA keys on the Settings page. The visitor's browser loads the reCAPTCHA script and sends interaction data and IP address to Google; your server sends the resulting token to Google to verify it.
Terms: https://policies.google.com/terms
Privacy policy: https://policies.google.com/privacy

== Privacy ==

Quote requests (name, company, email, phone, trip details, remarks and the calculated price) are stored in your WordPress database and are emailed to the address you configure. Suggested privacy policy text is added under Settings → Privacy. Add a link to your privacy policy on the Settings page: visitors must agree to it before sending a request.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the Plugins screen.
2. Activate the plugin.
3. Go to **Touringcar → Google Maps** and enter your Google Maps browser key and server key.
4. Go to **Touringcar → Vehicles** and adjust the vehicles and prices.
5. Add the shortcode `[touringcar_calculator]` to a page.

== Frequently Asked Questions ==

= Do I need a Google Maps API key? =

Yes. The route calculation uses the Google Maps Directions API and the address suggestions use the Places library. Create keys in the Google Cloud Console; Google may charge only for usage above its free quota.
Upon request, we can provide a "Google Maps" test API key for a limited period and a limited number of API requests. Https://shop.bus-direct.nl

= How do I switch off home base costs? =

Leave the "Home base" field of the vehicle empty. Only the customer's own route is then charged.
The home base can be set for each vehicle.

= Can I change the texts and translate? =

Yes, through translation files (for example with the Loco Translate plugin) using the text domain `actie-handel-trip-quote-calculator-lite`.
Yes, in the pro version there is in app translation tool to Translate/override every customer-facing and admin text

= Can I set up different types of vehicles? =

Yes, you can create an unlimited number of vehicles such as taxis, buses, airport transport, etc.

= Can I set up different working areas? =
Yes, The home base can be set for each vehicle.
Geographic area restriction (searching/displaying/navigating): You can specify an area within the code or Google map API parameters—for example, by using coordinates, a radius, a bounding box (such as `locationRestriction` in the Places API), or defined boundaries/regions on the map.

= Is it easy to set up? =
Yes, The strong point of this plugin is that the setup process is very clear and simple. Furthermore, publishing it on your website is easy, and it can be integrated into any design.

= Is it suitable for responsive and mobile websites? =
Yes, The layout from the booking tool is smart and clean, publishing it on your website is easy, and it can be integrated into any mobile and responsive design.

= How is the trip fare calculated, and can this be configured for each vehicle? =
Yees, The calculator can be configured based on various criteria, such as price per km, price per minute, call-out charges, waiting time, discounts for return trips, costs from the home base, etc.



== Screenshots ==

1. The calculator on a page.
2. Vehicle overview with home base per vehicle.
3. Requests overview.

== Changelog ==

= 1.5.2 =
* New plugin name and slug.

= 1.5.2 =
* Directory review fixes: new name and slug, "Tested up to" only in readme.

= 1.5.0 =
* Prepared for the WordPress.org plugin directory: unique prefixes, translatable texts, escaped output, enqueued scripts and styles, privacy policy text.
* Home base per vehicle, return trips are priced home base → pickup → destination → pickup → home base.
* Home base check tool on the Vehicles page.
* Departure date and time shown in the overview.

== Upgrade Notice ==

= 1.5.2 =
Plugin prefixes were renamed. Settings, vehicles and requests of earlier test versions are not carried over.
