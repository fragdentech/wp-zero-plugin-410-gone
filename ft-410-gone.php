<?php
/**
 * Plugin Name: Zero-Plugin 410 Gone Handler
 * Description: Serves fast, database-free HTTP 410 Gone responses for retired URLs without .htaccess bloat.
 * Version: 1.0.0
 * Author: Oleksii Kulakov (fragdentech.de)
 * License: MIT
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return the path to the newline-delimited list of retired URL paths.
 * One normalized path per line (e.g. /old-post-slug/). Comments starting with # are ignored.
 */
function ft_gone_list_file() {
	if ( defined( 'FT_GONE_LIST_FILE' ) && is_string( FT_GONE_LIST_FILE ) ) {
		return FT_GONE_LIST_FILE;
	}
	return __DIR__ . '/gone-urls.txt';
}

/**
 * Load retired paths into a static hash map (O(1) lookup, cached per PHP worker).
 *
 * @return array<string, bool>
 */
function ft_gone_path_map() {
	static $map = null;
	if ( is_array( $map ) ) {
		return $map;
	}
	$map  = array();
	$file = ft_gone_list_file();
	if ( ! is_readable( $file ) ) {
		return $map;
	}
	$lines = file( $file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
	if ( ! is_array( $lines ) ) {
		return $map;
	}
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( $line === '' || $line[0] === '#' ) {
			continue;
		}
		$norm = '/' . trim( strtolower( $line ), '/' ) . '/';
		$map[ $norm ] = true;
	}
	return $map;
}

/**
 * Intercept retired paths early before WP_Query executes.
 */
function ft_serve_410_gone() {
	if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return;
	}
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	$path = (string) parse_url( $uri, PHP_URL_PATH );
	if ( $path === '' || $path === '/' ) {
		return;
	}
	$norm = '/' . trim( strtolower( $path ), '/' ) . '/';
	$map  = ft_gone_path_map();
	if ( ! isset( $map[ $norm ] ) ) {
		return;
	}

	status_header( 410 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );
	header( 'Content-Type: text/html; charset=utf-8', true );

	echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
		. '<meta name="robots" content="noindex,nofollow">'
		. '<title>410 Gone</title></head>'
		. '<body><h1>410 Gone</h1><p>This resource has been permanently removed.</p></body></html>';
	exit;
}
add_action( 'muplugins_loaded', 'ft_serve_410_gone', 1 );
