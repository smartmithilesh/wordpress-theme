<?php
/**
 * Asset loading.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrypress_enqueue_assets() {
	wp_enqueue_style( 'industrypress-style', get_stylesheet_uri(), array(), INDUSTRYPRESS_VERSION );
	wp_enqueue_script( 'industrypress-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), INDUSTRYPRESS_VERSION, true );

	$primary = get_theme_mod( 'industrypress_primary_color', '#b42318' );
	$primary = sanitize_hex_color( $primary );
	if ( $primary ) {
		$css = ':root{--industrypress-accent:' . $primary . ';}';
		wp_add_inline_style( 'industrypress-style', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'industrypress_enqueue_assets' );
