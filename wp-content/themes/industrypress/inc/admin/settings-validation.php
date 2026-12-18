<?php
/**
 * Field-level validation and sanitization.
 *
 * Every value that reaches the database (dashboard saves, Customizer saves and
 * JSON imports) passes through industrypress_sanitize_field(). Values must
 * already be unslashed (options.php and the import handler do this).
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize one field value.
 *
 * @param mixed $value    Raw value. Null means "not submitted".
 * @param array $field    Field definition.
 * @param mixed $fallback Value kept when the input is invalid.
 * @return mixed
 */
function industrypress_sanitize_field( $value, $field, $fallback = null ) {
	$type     = isset( $field['type'] ) ? $field['type'] : 'text';
	$default  = isset( $field['default'] ) ? $field['default'] : '';
	$fallback = null === $fallback ? $default : $fallback;

	if ( null === $value ) {
		// Unchecked checkboxes and empty multi-checks are not submitted.
		if ( 'checkbox' === $type ) {
			return false;
		}
		if ( 'multicheck' === $type ) {
			return array();
		}
		return $fallback;
	}

	switch ( $type ) {
		case 'checkbox':
			return in_array( $value, array( true, 1, '1', 'true', 'on', 'yes' ), true );

		case 'number':
			if ( is_array( $value ) || '' === trim( (string) $value ) || ! is_numeric( $value ) ) {
				return $fallback;
			}
			$step   = isset( $field['step'] ) ? (float) $field['step'] : 1;
			$number = $step < 1 ? round( (float) $value, 3 ) : (int) round( (float) $value );
			if ( isset( $field['min'] ) ) {
				$number = max( $field['min'], $number );
			}
			if ( isset( $field['max'] ) ) {
				$number = min( $field['max'], $number );
			}
			return $number;

		case 'select':
		case 'radio':
		case 'radio_image':
			$value = is_scalar( $value ) ? (string) $value : '';
			return isset( $field['choices'] ) && array_key_exists( $value, $field['choices'] ) ? $value : $fallback;

		case 'multicheck':
			$choices = isset( $field['choices'] ) ? array_keys( $field['choices'] ) : array();
			$clean   = array();
			foreach ( (array) $value as $item ) {
				$item = is_scalar( $item ) ? (string) $item : '';
				if ( in_array( $item, $choices, true ) ) {
					$clean[] = $item;
				}
			}
			return array_values( array_unique( $clean ) );

		case 'color':
			$value = is_scalar( $value ) ? trim( (string) $value ) : '';
			if ( '' === $value && ! empty( $field['allow_empty'] ) ) {
				return '';
			}
			$color = sanitize_hex_color( $value );
			return $color ? $color : $fallback;

		case 'url':
			return is_scalar( $value ) ? esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) ) : $fallback;

		case 'textarea':
			return is_scalar( $value ) ? sanitize_textarea_field( (string) $value ) : $fallback;

		case 'html':
			// Theme HTML fields never accept scripts, whatever the user's role.
			return is_scalar( $value ) ? wp_kses_post( (string) $value ) : $fallback;

		case 'code':
			// Unfiltered markup is stored only for users trusted with it, matching
			// the Custom HTML widget. Everyone else is limited to post HTML.
			if ( ! is_scalar( $value ) ) {
				return $fallback;
			}
			return current_user_can( 'unfiltered_html' ) ? trim( (string) $value ) : wp_kses_post( (string) $value );

		case 'media':
			$id = absint( $value );
			return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;

		case 'category':
			$id = absint( $value );
			return ( $id && term_exists( $id, 'category' ) ) ? $id : 0;

		case 'font':
			return industrypress_sanitize_font_family( $value, $fallback );

		case 'typography':
			return industrypress_sanitize_typography( $value, $default );

		case 'header_builder':
			return industrypress_sanitize_header_builder( $value, $default );

		case 'homepage_builder':
			return industrypress_sanitize_homepage_sections( $value );

		case 'text':
		default:
			return is_scalar( $value ) ? sanitize_text_field( (string) $value ) : $fallback;
	}
}

/**
 * Sanitize a font family value against the list of available fonts.
 *
 * @param mixed  $value    Font key.
 * @param string $fallback Fallback key.
 * @return string
 */
function industrypress_sanitize_font_family( $value, $fallback = 'system' ) {
	$value = is_scalar( $value ) ? (string) $value : '';
	$fonts = industrypress_get_font_choices();
	if ( isset( $fonts[ $value ] ) ) {
		return $value;
	}
	// Fonts installed later through the Font Library are accepted by pattern so
	// an import does not lose them; the CSS output only references a preset var.
	if ( preg_match( '/^preset:[a-z0-9-]+$/', $value ) ) {
		return $value;
	}
	return $fallback;
}

/**
 * Sanitize a typography group.
 *
 * @param mixed $value   Raw value.
 * @param array $default Default group.
 * @return array
 */
function industrypress_sanitize_typography( $value, $default ) {
	$value = is_array( $value ) ? $value : array();
	$clean = array();

	$clean['family'] = industrypress_sanitize_font_family( isset( $value['family'] ) ? $value['family'] : '', $default['family'] );

	foreach ( array( 'size', 'size_tablet', 'size_mobile' ) as $size_key ) {
		$size               = isset( $value[ $size_key ] ) ? $value[ $size_key ] : '';
		$clean[ $size_key ] = ( '' === $size || ! is_numeric( $size ) ) ? ( 'size' === $size_key ? $default['size'] : '' ) : max( 8, min( 120, round( (float) $size, 1 ) ) );
	}

	$weights         = array_map( 'strval', array_keys( industrypress_font_weight_choices() ) );
	$weight          = isset( $value['weight'] ) ? (string) $value['weight'] : '';
	$clean['weight'] = in_array( $weight, $weights, true ) ? $weight : $default['weight'];

	$line_height          = isset( $value['line_height'] ) ? $value['line_height'] : '';
	$clean['line_height'] = is_numeric( $line_height ) ? max( 0.8, min( 3, round( (float) $line_height, 2 ) ) ) : $default['line_height'];

	$spacing                 = isset( $value['letter_spacing'] ) ? $value['letter_spacing'] : '';
	$clean['letter_spacing'] = is_numeric( $spacing ) ? max( -0.2, min( 0.5, round( (float) $spacing, 3 ) ) ) : $default['letter_spacing'];

	$transforms         = array_keys( industrypress_text_transform_choices() );
	$transform          = isset( $value['transform'] ) ? (string) $value['transform'] : '';
	$clean['transform'] = in_array( $transform, $transforms, true ) ? $transform : $default['transform'];

	return $clean;
}

/**
 * Sanitize an input posted from a dashboard form, a Customizer save or an import.
 *
 * Dashboard forms post `_sections`, the comma-separated sections the form
 * contains. Only those fields change, and an absent checkbox means "off".
 * Without `_sections` the input is treated as a complete or partial set of
 * values (Customizer save, import, programmatic update): known keys are
 * sanitized and missing keys keep their current value.
 *
 * @param mixed  $input  Raw input.
 * @param string $option Option name.
 * @return array
 */
function industrypress_sanitize_option_input( $input, $option = INDUSTRYPRESS_OPTION ) {
	$fields  = industrypress_get_fields( $option );
	$current = get_option( $option, array() );
	$current = industrypress_merge_defaults( is_array( $current ) ? $current : array(), industrypress_get_defaults( $option ) );

	if ( ! is_array( $input ) ) {
		return $current;
	}

	$result = array();

	if ( isset( $input['_sections'] ) && is_string( $input['_sections'] ) ) {
		$sections = array_filter( array_map( 'sanitize_key', explode( ',', $input['_sections'] ) ) );
		foreach ( $fields as $key => $field ) {
			if ( ! in_array( $field['section'], $sections, true ) ) {
				$result[ $key ] = $current[ $key ];
				continue;
			}
			$raw            = array_key_exists( $key, $input ) ? $input[ $key ] : null;
			$result[ $key ] = industrypress_sanitize_field( $raw, $field, $current[ $key ] );
			industrypress_flag_rejected_value( $raw, $result[ $key ], $field, $option );
		}
		return $result;
	}

	foreach ( $fields as $key => $field ) {
		$result[ $key ] = array_key_exists( $key, $input )
			? industrypress_sanitize_field( $input[ $key ], $field, $current[ $key ] )
			: $current[ $key ];
	}

	return $result;
}

/**
 * Tell the user when a submitted value was rejected and the previous value kept.
 *
 * @param mixed  $raw    Submitted value.
 * @param mixed  $clean  Stored value.
 * @param array  $field  Field definition.
 * @param string $option Option name.
 */
function industrypress_flag_rejected_value( $raw, $clean, $field, $option ) {
	if ( null === $raw || ! is_scalar( $raw ) || '' === trim( (string) $raw ) ) {
		return;
	}
	$raw = trim( (string) $raw );
	$bad = false;
	if ( 'color' === $field['type'] && ! sanitize_hex_color( $raw ) ) {
		$bad = true;
	} elseif ( 'number' === $field['type'] && ! is_numeric( $raw ) ) {
		$bad = true;
	} elseif ( 'url' === $field['type'] && '' === $clean ) {
		$bad = true;
	}
	if ( $bad ) {
		add_settings_error(
			$option,
			'industrypress-invalid-' . md5( $field['label'] ),
			/* translators: %s: setting label. */
			sprintf( __( '"%s" had an invalid value and was not changed.', 'industrypress' ), $field['label'] ),
			'warning'
		);
	}
}
