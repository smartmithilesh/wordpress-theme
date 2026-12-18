<?php
/**
 * Styles for Global Textile Times.
 *
 * @package IndustryPress_Child
 */

defined( 'ABSPATH' ) || exit;

function industrypress_child_styles() {
	wp_enqueue_style(
		'industrypress-child',
		get_stylesheet_uri(),
		array( 'industrypress-style' ),
		(string) filemtime( get_stylesheet_directory() . '/style.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'industrypress_child_styles', 15 );
