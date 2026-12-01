<?php
/**
 * Legacy URL redirects
 *
 * @package boiler
 */


//////////////////////////////////////
// ROOT SLUG REDIRECTS
// For content that used to live at the site root (/{slug}/) and now lives
// under a post type (/{type}/{slug}/). Rather than maintain a redirect table,
// catch the 404 on a single-segment root request, look up a published post
// with that slug in the configured post types, and 301 to its permalink.
// Empty by default, so this is a no-op until a site lists post types.
function dfree_redirect_post_types() {
	return array(
		// 'news',
	);
}

function dfree_redirect_root_slugs() {
	$post_types = dfree_redirect_post_types();

	if ( ! $post_types || is_admin() || ! is_404() ) {
		return;
	}

	// Path only: strip query string and surrounding slashes.
	$path = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ?? '', '/' );

	// Old URLs were a single root-level segment (no nested path).
	if ( $path === '' || strpos( $path, '/' ) !== false ) {
		return;
	}

	foreach ( $post_types as $post_type ) {
		$match = get_page_by_path( $path, OBJECT, $post_type );

		if ( $match && $match->post_status === 'publish' ) {
			wp_safe_redirect( get_permalink( $match ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'dfree_redirect_root_slugs' );
