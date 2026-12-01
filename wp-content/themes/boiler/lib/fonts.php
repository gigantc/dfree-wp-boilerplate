<?php
/**
 * Self-hosted fonts
 *
 * One config array drives everything: preload links, the inline @font-face
 * block on the front end, and the same CSS injected into the block editor
 * iframe (wp_head never runs there). Empty by default, so the system font
 * stack in $font-stack (_variables.scss) stays in effect.
 *
 * To add a font: drop the woff2 into /src/fonts/, add a face below, then
 * update $font-stack in _variables.scss to use the family.
 *
 * @package boiler
 */


//////////////////////////////////////
// CONFIG
// Each face: family, weight, style, file (in /src/fonts/), preload (bool).
// Preload only the critical face(s), usually the regular body weight.
function dfree_font_faces() {
	return array(
		// array(
		// 	'family'  => 'Your Font',
		// 	'weight'  => 400,
		// 	'style'   => 'normal',
		// 	'file'    => 'yourfont-regular.woff2',
		// 	'preload' => true,
		// ),
		// array(
		// 	'family'  => 'Your Font',
		// 	'weight'  => 600,
		// 	'style'   => 'normal',
		// 	'file'    => 'yourfont-600.woff2',
		// 	'preload' => false,
		// ),
	);
}

function dfree_font_url( $file ) {
	return get_template_directory_uri() . '/src/fonts/' . rawurlencode( $file );
}


//////////////////////////////////////
// CSS
function dfree_font_face_css() {
	$css = '';

	foreach ( dfree_font_faces() as $face ) {
		$css .= sprintf(
			"@font-face{font-display:swap;font-family:'%s';font-style:%s;font-weight:%s;src:url('%s') format('woff2')}\n",
			esc_attr( $face['family'] ),
			esc_attr( $face['style'] ?? 'normal' ),
			esc_attr( $face['weight'] ?? 400 ),
			esc_url( dfree_font_url( $face['file'] ) )
		);
	}

	return $css;
}


//////////////////////////////////////
// FRONT END OUTPUT
function dfree_preload_fonts() {
	foreach ( dfree_font_faces() as $face ) {
		if ( empty( $face['preload'] ) ) {
			continue;
		}
		echo '<link rel="preload" href="' . esc_url( dfree_font_url( $face['file'] ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}
add_action( 'wp_head', 'dfree_preload_fonts', 1 );

function dfree_serve_fonts() {
	$css = dfree_font_face_css();
	if ( ! $css ) {
		return;
	}
	echo '<style id="dfree-fonts">' . "\n" . $css . "</style>\n";
}
add_action( 'wp_head', 'dfree_serve_fonts', 2 );


//////////////////////////////////////
// BLOCK EDITOR IFRAME
// Runs after dfree_enqueue_editor_iframe_styles() (setup.php, default priority)
// has enqueued the iframe's main handle.
function dfree_editor_iframe_fonts() {
	if ( ! is_admin() ) {
		return;
	}
	$css = dfree_font_face_css();
	if ( $css ) {
		wp_add_inline_style( 'dfree-editor-iframe-main', $css );
	}
}
add_action( 'enqueue_block_assets', 'dfree_editor_iframe_fonts', 20 );
