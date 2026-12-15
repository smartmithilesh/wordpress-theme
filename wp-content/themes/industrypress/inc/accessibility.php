<?php
/**
 * Accessibility helpers.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrypress_nav_description( $item_output, $item, $depth, $args ) {
	if ( 'primary' === $args->theme_location && ! empty( $item->description ) ) {
		$item_output = str_replace( '</a>', '<span class="menu-description">' . esc_html( $item->description ) . '</span></a>', $item_output );
	}
	return $item_output;
}
add_filter( 'walker_nav_menu_start_el', 'industrypress_nav_description', 10, 4 );
