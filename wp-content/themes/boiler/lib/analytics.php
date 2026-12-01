<?php
/**
 * Analytics
 *
 * The one place analytics lives. Google Tag Manager fires on production
 * hosts only (see dfree_is_production() in helpers.php), so local, staging
 * and preview traffic never pollutes the data. Nothing here is hardcoded in
 * header.php: output hooks into wp_head and wp_body_open.
 *
 * @package boiler
 */


//////////////////////////////////////
// CONFIG
// Replace the placeholder with the real container ID at launch.
define( 'DFREE_GTM_ID', 'GTM-XXXXXXX' );


//////////////////////////////////////
// ENABLED CHECK
// Needs a real container ID and a production host.
function dfree_gtm_enabled() {
	if ( ! defined( 'DFREE_GTM_ID' ) || ! DFREE_GTM_ID || DFREE_GTM_ID === 'GTM-XXXXXXX' ) {
		return false;
	}
	return dfree_is_production();
}


//////////////////////////////////////
// OUTPUT
// Script goes in the head as early as possible; the noscript iframe goes
// right after <body> via wp_body_open.
function dfree_gtm_head() {
	if ( ! dfree_gtm_enabled() ) {
		return;
	}
	?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?= esc_js( DFREE_GTM_ID ) ?>');</script>
<?php
}
add_action( 'wp_head', 'dfree_gtm_head', 0 );

function dfree_gtm_body() {
	if ( ! dfree_gtm_enabled() ) {
		return;
	}
	?>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= esc_attr( DFREE_GTM_ID ) ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php
}
add_action( 'wp_body_open', 'dfree_gtm_body' );
