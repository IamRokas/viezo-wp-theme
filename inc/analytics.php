<?php
/**
 * Google Analytics 4 (gtag.js) with Google Consent Mode v2, plus Fathom (cookieless, no consent needed).
 *
 * - Measurement ID: Settings → Viezo Settings → Analytics (field "GA4 Measurement ID"),
 *   falling back to VZO_GA4_DEFAULT_ID. Enter "off" to disable.
 * - Nothing is loaded or sent before the visitor clicks "Accept all" in the cookie banner
 *   (inc/consent.php, localStorage "vzo_consent"): Viezo chose "basic" consent mode, 2026-12-05.
 *   Until then window.gtag is a no-op, so events (e.g. from the setup builder) are dropped, not
 *   queued for later. After consent, vzoLoadGa4() loads gtag.js. Ads storage is always denied.
 * - The setup builder (src/js/templates/setup-builder.js) sends its funnel events via gtag().
 *
 * @package Viezo
 */

const VZO_GA4_DEFAULT_ID = 'G-3NFFVXWCVK';

/**
 * Active GA4 Measurement ID, or '' when disabled / not set.
 *
 * @return string
 */
function vzo__ga4_id() {
	$id = function_exists( 'get_field' ) ? trim( (string) get_field( 'field_vzo_ga4_id', 'option' ) ) : '';

	if ( '' === $id ) {
		$id = VZO_GA4_DEFAULT_ID;
	}

	return preg_match( '/^G-[A-Z0-9]{4,20}$/i', $id ) ? strtoupper( $id ) : '';
}

/**
 * Print the GA4 tag early in <head>.
 */
function vzo__ga4_tag() {
	$id = vzo__ga4_id();

	if ( ! $id ) {
		return;
	}
	?>
	<!-- Google Analytics 4: loaded only after "Accept all" in the cookie banner (basic consent mode) -->
	<script>
	(function () {
		var GA4_ID = <?php echo wp_json_encode( $id ); ?>;
		var loaded = false;

		// Before consent: a no-op, so nothing is queued and sent later.
		window.gtag = function () {};

		window.vzoLoadGa4 = function () {
			if (loaded) {
				return;
			}
			loaded = true;
			window.dataLayer = window.dataLayer || [];
			window.gtag = function () { window.dataLayer.push(arguments); };
			window.gtag('consent', 'default', {
				analytics_storage: 'granted',
				ad_storage: 'denied',
				ad_user_data: 'denied',
				ad_personalization: 'denied'
			});
			window.gtag('js', new Date());
			window.gtag('config', GA4_ID);
			var script = document.createElement('script');
			script.async = true;
			script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA4_ID);
			document.head.appendChild(script);
		};

		window.vzoGa4Loaded = function () { return loaded; };

		// Returning visitors who already accepted: load right away.
		try {
			var stored = JSON.parse(window.localStorage.getItem('vzo_consent') || 'null');
			var accepted = stored ? stored.choice === 'all' && Date.now() - stored.at < 31536000000 : window.localStorage.getItem('GlowCookies') === '1';
			if (accepted) {
				window.vzoLoadGa4();
			}
		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'vzo__ga4_tag', 1 );

/**
 * Fathom Analytics (added 2026-12-09): cookieless, privacy-first visit counts.
 *
 * Fathom sets no cookies and stores no personal data, so it doesn't need consent and loads for
 * every visitor. It shows the real number of visits, which GA4 no longer does: GA4 only counts
 * visitors who click "Accept all" (see inc/consent.php).
 */
const VZO_FATHOM_SITE_ID = 'GODCBULV';

/**
 * Print the Fathom tag in <head>.
 */
function vzo__fathom_tag() {
	?>
	<!-- Fathom - beautiful, simple website analytics -->
	<script src="https://cdn.usefathom.com/script.js" data-site="<?php echo esc_attr( VZO_FATHOM_SITE_ID ); ?>" defer></script>
	<!-- / Fathom -->
	<?php
}
add_action( 'wp_head', 'vzo__fathom_tag', 2 );
