<?php
/**
 * Google Tag Manager.
 *
 * GTM-5VBQLRDP is the site's main container and always loads. Customize →
 * ArcUnify → Advanced holds any extra containers (comma-separated); it still
 * carries GTM-KRNHXWK2, preserved from the previous site. Clear that field to
 * stop loading the old container.
 *
 * @package ArcUnify
 */

defined( 'ABSPATH' ) || exit;

/**
 * Container IDs to load, main container first, without duplicates.
 *
 * @return string[]
 */
function arcunify_gtm_ids() {
	$ids = array_merge( array( 'GTM-5VBQLRDP' ), explode( ',', (string) arcunify_mod( 'gtm_id' ) ) );
	$out = array();
	foreach ( $ids as $id ) {
		$id = strtoupper( trim( $id ) );
		if ( preg_match( '/^GTM-[A-Z0-9]+$/', $id ) && ! in_array( $id, $out, true ) ) {
			$out[] = $id;
		}
	}
	return $out;
}

/**
 * Head snippet, one loader per container (they share the dataLayer).
 */
function arcunify_gtm_head() {
	$ids = arcunify_gtm_ids();
	if ( ! $ids ) {
		return;
	}
	echo "<!-- Google Tag Manager -->\n";
	foreach ( $ids as $id ) {
		?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
		<?php
	}
	echo "<!-- End Google Tag Manager -->\n";
}
add_action( 'wp_head', 'arcunify_gtm_head', 1 );

/**
 * Body noscript fallback.
 */
function arcunify_gtm_body() {
	foreach ( arcunify_gtm_ids() as $id ) {
		printf(
			'<noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden" title="Google Tag Manager"></iframe></noscript>' . "\n",
			esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $id )
		);
	}
}
add_action( 'wp_body_open', 'arcunify_gtm_body', 1 );
