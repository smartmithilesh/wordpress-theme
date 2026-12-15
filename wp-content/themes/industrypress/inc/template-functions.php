<?php
/**
 * General template helpers.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrypress_body_classes( $classes ) {
	if ( is_singular() && ! is_front_page() ) {
		$classes[] = 'industrypress-singular';
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'industrypress-no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'industrypress_body_classes' );

function industrypress_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'industrypress_excerpt_length', 999 );

function industrypress_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'industrypress_excerpt_more' );
