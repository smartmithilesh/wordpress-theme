<?php
/**
 * Footer helpers.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Copyright text with {year} and {site} replaced.
 *
 * @return string HTML allowed by wp_kses_post().
 */
function industrypress_copyright_text() {
	$text = (string) industrypress_get_setting( 'footer_copyright', '' );
	if ( '' === trim( $text ) ) {
		$text = '&copy; {year} {site}';
	}
	return strtr(
		$text,
		array(
			'{year}' => esc_html( wp_date( 'Y' ) ),
			'{site}' => esc_html( get_bloginfo( 'name' ) ),
		)
	);
}
