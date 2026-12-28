<?php
/**
 * Floating WhatsApp button on every page. It fades out only while it would cover the UPI payment box, Copy button or the final checkout/donation button.
 * Rollback: remove the require in functions.php.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

const DAAN_WHATSAPP_NUMBER = '919528206525';
const DAAN_WHATSAPP_TEXT   = 'Hello, I have a question about donating to Daan Foundation.';

function daan_whatsapp_url() {
	return 'https://wa.me/' . DAAN_WHATSAPP_NUMBER . '?text=' . rawurlencode( DAAN_WHATSAPP_TEXT );
}

/**
 * Short link for social posts (D-111, owner, 2026-12-28): /whatsapp and /whatsapp/ -> our WhatsApp with a ready text.
 * 302 on purpose, never cached, noindex. Runs on init, so there is one hop only (no trailing-slash redirect before it).
 */
const DAAN_WHATSAPP_POST_TEXT = 'Hello, I saw your post and want to know more about Daan Foundation.';

add_action(
	'init',
	function () {
		$path = strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), '?' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( '/whatsapp' !== $path && '/whatsapp/' !== $path ) {
			return;
		}
		nocache_headers();
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
		header( 'X-Robots-Tag: noindex' );
		wp_redirect( 'https://wa.me/' . DAAN_WHATSAPP_NUMBER . '?text=' . rawurlencode( DAAN_WHATSAPP_POST_TEXT ), 302 ); // phpcs:ignore WordPress.Security.SafeRedirect
		exit;
	},
	0
);

add_action(
	'wp_footer',
	function () {
		?>
		<a id="daan-wa" href="<?php echo esc_url( daan_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="Chat with Daan Foundation on WhatsApp"><svg width="28" height="28" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></a>
		<style>#daan-wa{position:fixed;right:16px;bottom:16px;z-index:9990;width:52px;height:52px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,.25);transition:opacity .15s}#daan-wa:focus-visible{outline:3px solid #111;outline-offset:2px}#daan-wa.is-hidden{opacity:0;pointer-events:none}@media (max-width:767px){#daan-wa{right:8px;bottom:10px;width:44px;height:44px}#daan-wa svg{width:24px;height:24px}.site-footer{padding-bottom:72px}.daan-kit-card{padding-right:44px!important}.daan-kit-note,.daan-kit-hl{padding-right:48px!important}}@media print{#daan-wa{display:none}}</style>
		<script>(function(){var w=document.getElementById('daan-wa');if(!w){return;}var s='.upq-box,.upq-thanks,.upi-card,.upq-copy,#place_order,.checkout-button,#confirm-btn,.donate-now-btn,form.checkout .input-text,form.checkout select,form.checkout .select2-selection,.daan-terms-consent,.woocommerce-message .button,.daan-pay-card input,.daan-pay-card button';var t;function c(){var a=w.getBoundingClientRect(),h=false,e=document.querySelectorAll(s);for(var i=0;i<e.length;i++){var b=e[i].getBoundingClientRect();if(b.width&&b.height&&b.left<a.right+4&&b.right>a.left-4&&b.top<a.bottom+4&&b.bottom>a.top-4){h=true;break;}}w.classList.toggle('is-hidden',h);}function q(){clearTimeout(t);t=setTimeout(c,60);}addEventListener('scroll',q,{passive:true});addEventListener('resize',q);document.addEventListener('click',q);if(window.jQuery){jQuery(document.body).on('updated_checkout',q);}c();})();</script>
		<?php
	},
	50
);
