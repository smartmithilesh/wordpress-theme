<?php
/**
 * Defaults and read access for IndustryPress settings.
 *
 * All settings live in a single autoloaded array option (`industrypress_options`),
 * as required by the WordPress.org theme guidelines. It is read on every
 * front-end request, so autoloading it avoids an extra query.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every field stored in an option.
 *
 * @param string $option Option name.
 * @return array
 */
function industrypress_get_defaults( $option = INDUSTRYPRESS_OPTION ) {
	static $cache = array();

	if ( isset( $cache[ $option ] ) ) {
		return $cache[ $option ];
	}

	$defaults = array();
	foreach ( industrypress_get_fields( $option ) as $key => $field ) {
		$defaults[ $key ] = $field['default'];
	}

	if ( did_action( 'init' ) ) {
		$cache[ $option ] = $defaults;
	}

	return $defaults;
}

/**
 * Merge stored values over defaults. Typography arrays merge per sub-key so a
 * stored value missing a newer sub-key still gets its default.
 *
 * @param array $stored   Stored values.
 * @param array $defaults Default values.
 * @return array
 */
function industrypress_merge_defaults( $stored, $defaults ) {
	$merged = $defaults;
	$fields = null;

	foreach ( $defaults as $key => $default ) {
		if ( ! array_key_exists( $key, $stored ) ) {
			continue;
		}
		if ( is_array( $default ) && is_array( $stored[ $key ] ) && ! wp_is_numeric_array( $default ) && ! empty( $default ) ) {
			if ( null === $fields ) {
				$fields = industrypress_get_fields();
			}
			$type = isset( $fields[ $key ]['type'] ) ? $fields[ $key ]['type'] : '';
			// Builders replace their default wholesale; keyed value groups merge.
			$merged[ $key ] = in_array( $type, array( 'header_builder', 'homepage_builder' ), true ) ? $stored[ $key ] : array_merge( $default, $stored[ $key ] );
			continue;
		}
		$merged[ $key ] = $stored[ $key ];
	}

	return $merged;
}

/**
 * All settings of an option, merged with defaults.
 *
 * @param string $option Option name.
 * @return array
 */
function industrypress_get_settings( $option = INDUSTRYPRESS_OPTION ) {
	static $cache = array();

	$stored = get_option( $option, array() );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	// get_option() is served from the object cache, so comparing the raw array
	// is a cheap way to know whether the merged copy is still current. It also
	// keeps Customizer previews (which filter the option) correct.
	if ( isset( $cache[ $option ] ) && $cache[ $option ]['stored'] === $stored ) {
		return $cache[ $option ]['merged'];
	}

	$merged = industrypress_merge_defaults( $stored, industrypress_get_defaults( $option ) );

	if ( did_action( 'init' ) ) {
		$cache[ $option ] = array(
			'stored' => $stored,
			'merged' => $merged,
		);
	}

	return $merged;
}

/**
 * A single setting.
 *
 * @param string $key      Field key.
 * @param mixed  $fallback Returned when the key is not registered.
 * @param string $option   Option name.
 * @return mixed
 */
function industrypress_get_setting( $key, $fallback = null, $option = INDUSTRYPRESS_OPTION ) {
	$settings = industrypress_get_settings( $option );
	return array_key_exists( $key, $settings ) ? $settings[ $key ] : $fallback;
}

/**
 * Seed the option from the Customizer theme mods used by IndustryPress 1.0, so
 * an existing site keeps its homepage category, article count, breaking news
 * and primary color after updating.
 */
function industrypress_maybe_migrate_settings() {
	if ( false !== get_option( INDUSTRYPRESS_OPTION, false ) ) {
		return;
	}

	$mods = get_theme_mods();
	if ( empty( $mods ) || ! is_array( $mods ) ) {
		return;
	}

	$legacy_keys = array( 'industrypress_primary_color', 'industrypress_breaking_news', 'industrypress_featured_category', 'industrypress_post_count', 'industrypress_header_ad' );
	if ( ! array_intersect( $legacy_keys, array_keys( $mods ) ) ) {
		return;
	}

	$values = array();

	if ( ! empty( $mods['industrypress_primary_color'] ) && sanitize_hex_color( $mods['industrypress_primary_color'] ) ) {
		$values['primary_color'] = sanitize_hex_color( $mods['industrypress_primary_color'] );
		$values['link_color']    = $values['primary_color'];
	}

	$sections = industrypress_homepage_default_sections();
	foreach ( $sections as $index => $section ) {
		if ( 'breaking' === $section['type'] && isset( $mods['industrypress_breaking_news'] ) ) {
			$sections[ $index ]['enabled'] = (bool) $mods['industrypress_breaking_news'];
		}
		if ( 'featured' === $section['type'] && ! empty( $mods['industrypress_featured_category'] ) ) {
			$sections[ $index ]['category'] = absint( $mods['industrypress_featured_category'] );
		}
		if ( 'latest' === $section['type'] && ! empty( $mods['industrypress_post_count'] ) ) {
			$sections[ $index ]['count'] = min( 24, max( 1, absint( $mods['industrypress_post_count'] ) ) );
		}
	}
	$values['homepage_sections'] = $sections;

	// Version 1.0 printed a header advertisement from a Customizer textarea.
	// Keep showing it: place the Advertisement element in the main header row.
	// The content stays in its theme mod (see industrypress_legacy_header_ad()).
	if ( ! empty( $mods['industrypress_header_ad'] ) ) {
		$layout = industrypress_get_defaults();
		$layout = $layout['header_layout'];
		array_unshift(
			$layout['main']['right'],
			array(
				'id'      => 'ad',
				'desktop' => true,
				'tablet'  => true,
				'mobile'  => false,
			)
		);
		$values['header_layout'] = $layout;
	}

	update_option( INDUSTRYPRESS_OPTION, $values, true );
}
add_action( 'admin_init', 'industrypress_maybe_migrate_settings', 5 );
add_action( 'after_switch_theme', 'industrypress_maybe_migrate_settings' );
