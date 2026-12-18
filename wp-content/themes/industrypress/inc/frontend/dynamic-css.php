<?php
/**
 * Design tokens: settings → CSS custom properties.
 *
 * Every value printed here is a number, a validated hex color or an entry
 * from a fixed list (font stacks, keywords), so no user-supplied text reaches
 * the stylesheet.
 *
 * Token names keep the IndustryPress 1.0 names (`--industrypress-accent`
 * is the primary brand color) so child-theme CSS keeps working.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Color tokens from a set of color values.
 *
 * @param array $c Color settings.
 * @return array
 */
function industrypress_color_tokens( $c ) {
	$hex = static function ( $value, $fallback = '' ) {
		$value = sanitize_hex_color( (string) $value );
		return $value ? $value : $fallback;
	};

	$text    = $hex( $c['text_color'], '#1d1d1f' );
	$content = $hex( $c['content_background'], '#ffffff' );
	$header  = $hex( $c['header_background'], $content );

	return array(
		'--industrypress-accent'      => $hex( $c['primary_color'], '#b42318' ),
		'--industrypress-secondary'   => $hex( $c['secondary_color'], $text ),
		'--industrypress-highlight'   => $hex( $c['accent_color'], '#2563eb' ),
		'--industrypress-ink'         => $text,
		'--industrypress-muted'       => $hex( $c['muted_color'], '#64646a' ),
		'--industrypress-line'        => $hex( $c['border_color'], '#dedee3' ),
		'--industrypress-paper'       => $content,
		'--industrypress-body-bg'     => $hex( $c['body_background'], '#ffffff' ),
		'--industrypress-soft'        => $hex( $c['surface_color'], '#f4f4f6' ),
		'--industrypress-link'        => $hex( $c['link_color'], $text ),
		'--industrypress-link-hover'  => $hex( $c['link_hover_color'], $text ),
		'--industrypress-header-bg'   => $header,
		'--industrypress-footer-bg'   => $hex( $c['footer_background'], '#17171a' ),
		'--industrypress-footer-text' => $hex( $c['footer_text_color'], '#e4e4e7' ),
	);
}

/**
 * Build the inline stylesheet.
 *
 * @return string
 */
function industrypress_dynamic_css() {
	$s   = industrypress_get_settings();
	$px  = static function ( $value ) {
		return round( (float) $value, 2 ) . 'px';
	};
	$hex = static function ( $value, $fallback ) {
		$value = sanitize_hex_color( (string) $value );
		return $value ? $value : $fallback;
	};

	$ratios = array(
		'16-10'    => '16 / 10',
		'16-9'     => '16 / 9',
		'4-3'      => '4 / 3',
		'1-1'      => '1 / 1',
		'original' => 'auto',
	);

	$vars = industrypress_color_tokens( $s );

	$vars += array(
		'--industrypress-width'            => $px( $s['website_width'] ),
		'--industrypress-content-width'    => $px( $s['content_width'] ),
		'--industrypress-sidebar-width'    => $px( $s['sidebar_width'] ),
		'--industrypress-gutter'           => $px( $s['container_spacing'] ),
		'--industrypress-spacing'          => $px( $s['global_spacing'] ),
		'--industrypress-radius'           => $px( $s['border_radius'] ),
		'--industrypress-boxed-bg'         => $hex( $s['boxed_background'], '#eef0f3' ),
		'--industrypress-header-text'      => $hex( $s['header_text_color'], 'var(--industrypress-ink)' ),
		'--industrypress-header-height'    => $px( $s['header_height'] ),
		'--industrypress-header-gap'       => $px( $s['header_gap'] ),
		'--industrypress-logo-height'      => $px( $s['logo_max_height'] ),
		'--industrypress-topbar-bg'        => $hex( $s['top_bar_background'], 'var(--industrypress-header-bg)' ),
		'--industrypress-topbar-text'      => $hex( $s['top_bar_color'], 'var(--industrypress-header-text)' ),
		'--industrypress-nav-bg'           => $hex( $s['nav_background'], 'var(--industrypress-header-bg)' ),
		'--industrypress-nav-text'         => $hex( $s['nav_text_color'], 'var(--industrypress-header-text)' ),
		'--industrypress-sticky-bg'        => $hex( $s['sticky_background'], 'var(--industrypress-header-bg)' ),
		'--industrypress-spacer'           => $px( $s['header_spacer_width'] ),
		'--industrypress-footer-heading'   => $hex( $s['footer_heading_color'], '#ffffff' ),
		'--industrypress-footer-link'      => $hex( $s['footer_link_color'], '#ffffff' ),
		'--industrypress-footer-bottom-bg' => $hex( $s['footer_bottom_bg'], 'var(--industrypress-footer-bg)' ),
		'--industrypress-footer-padding'   => $px( $s['footer_padding'] ),
		'--industrypress-button-bg'        => $hex( $s['button_background'], 'var(--industrypress-secondary)' ),
		'--industrypress-button-text'      => $hex( $s['button_text_color'], '#ffffff' ),
		'--industrypress-button-radius'    => $px( $s['button_radius'] ),
		'--industrypress-cols'             => absint( $s['grid_columns'] ),
		'--industrypress-cols-tablet'      => absint( $s['grid_columns_tablet'] ),
		'--industrypress-cols-mobile'      => absint( $s['grid_columns_mobile'] ),
		'--industrypress-image-ratio'      => isset( $ratios[ $s['image_ratio'] ] ) ? $ratios[ $s['image_ratio'] ] : '16 / 10',
	);

	// Empty color overrides inherit the active palette, including in dark mode.
	foreach ( array(
		'nav_hover_color', 'nav_hover_bg', 'nav_active_color', 'nav_active_bg',
		'nav_dropdown_bg', 'nav_dropdown_color', 'mobile_panel_bg', 'mobile_panel_color',
		'mobile_active_color', 'footer_hover_color', 'progress_color',
	) as $key ) {
		$vars[ '--ip-' . str_replace( '_', '-', $key ) ] = $hex( $s[ $key ], '' );
	}
	foreach ( array( 'nav_item_spacing', 'nav_dropdown_width', 'mobile_item_padding', 'footer_column_gap', 'footer_heading_size', 'progress_height', 'card_padding', 'button_padding' ) as $key ) {
		$vars[ '--ip-' . str_replace( '_', '-', $key ) ] = $px( $s[ $key ] );
	}
	$heading_case = 'inherit' === $s['footer_heading_case'] ? $s['typo_headings']['transform'] : $s['footer_heading_case'];
	$vars['--ip-footer-heading-case'] = isset( industrypress_text_transform_choices()[ $heading_case ] ) ? $heading_case : 'none';

	$css = ':root{' . industrypress_css_declarations( $vars ) . '}';

	if ( 'auto' === $s['color_scheme'] || $s['reader_theme'] ) {
		$palette = industrypress_dark_palette();
		foreach ( $palette as $key => $default ) {
			$palette[ $key ] = $hex( $s[ 'dark_' . $key ] ?? '', $default );
		}
		$dark = industrypress_color_tokens( $palette );
		if ( empty( $s['button_background'] ) ) {
			$dark['--industrypress-button-bg'] = $dark['--industrypress-accent'];
			$dark['--industrypress-button-text'] = $dark['--industrypress-paper'];
		}
		$dark_css = industrypress_css_declarations( $dark ) . 'color-scheme:dark;';
		if ( 'auto' === $s['color_scheme'] ) {
			$css .= '@media (prefers-color-scheme: dark){:root:not([data-ip-mode="light"]){' . $dark_css . '}}';
		}
		if ( $s['reader_theme'] ) {
			$css .= ':root[data-ip-mode="dark"]{' . $dark_css . '}';
		}
	} elseif ( industrypress_is_dark_color( $vars['--industrypress-paper'] ) ) {
		$css .= ':root{color-scheme:dark}';
	}

	$presets = array(
		'editorial' => array( 'georgia', 'system' ),
		'modern'    => array( 'helvetica', 'system' ),
		'journal'   => array( 'palatino', 'georgia' ),
	);
	if ( isset( $presets[ $s['publication_type'] ] ) ) {
		list( $title, $body ) = $presets[ $s['publication_type'] ];
		foreach ( array( 'typo_headings', 'typo_article_title', 'typo_category_title' ) as $role ) {
			$s[ $role ]['family'] = $title;
		}
		$s['typo_article_body']['family'] = $body;
		$s['typo_body']['family'] = $body;
	}
	if ( is_category() ) {
		$accent = sanitize_hex_color( get_term_meta( get_queried_object_id(), 'industrypress_accent', true ) );
		if ( $accent ) {
			$css .= '.category .site-main{--industrypress-accent:' . $accent . '}';
		}
	}
	$css .= industrypress_typography_css( $s );
	$css .= '@media(max-width:1024px){:root{--industrypress-gutter:' . $px( $s['tablet_gutter'] ) . '}}';
	$css .= '@media(max-width:767px){:root{--industrypress-gutter:' . $px( $s['mobile_gutter'] ) . '}}';

	/**
	 * Filters the IndustryPress inline CSS.
	 *
	 * @param string $css      CSS.
	 * @param array  $settings Theme settings.
	 */
	return apply_filters( 'industrypress_dynamic_css', $css, $s );
}

/**
 * Join property => value pairs into declarations.
 *
 * @param array $declarations Declarations.
 * @return string
 */
function industrypress_css_declarations( $declarations ) {
	$css = '';
	foreach ( $declarations as $property => $value ) {
		if ( '' === $value || null === $value ) {
			continue;
		}
		$css .= $property . ':' . $value . ';';
	}
	return $css;
}

/**
 * Whether a hex color is dark (relative luminance below 0.4).
 *
 * @param string $hex Hex color.
 * @return bool
 */
function industrypress_is_dark_color( $hex ) {
	$hex = ltrim( (string) sanitize_hex_color( $hex ), '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return false;
	}
	$rgb = array_map( 'hexdec', str_split( $hex, 2 ) );
	return ( 0.2126 * $rgb[0] + 0.7152 * $rgb[1] + 0.0722 * $rgb[2] ) / 255 < 0.4;
}

/**
 * Typography rules with tablet and mobile sizes.
 *
 * @param array $s Settings.
 * @return string
 */
function industrypress_typography_css( $s ) {
	$css        = '';
	$tablet     = '';
	$mobile     = '';
	$transforms = array_keys( industrypress_text_transform_choices() );

	foreach ( industrypress_typography_roles() as $key => $role ) {
		$t = wp_parse_args( (array) $s[ $key ], $role['default'] );

		$rules  = array();
		$family = industrypress_font_stack( $t['family'] );
		if ( $family ) {
			$rules['font-family'] = $family;
		}
		$rules['font-weight']    = absint( $t['weight'] );
		$rules['line-height']    = (float) $t['line_height'];
		$rules['letter-spacing'] = (float) $t['letter_spacing'] . 'em';
		$rules['text-transform'] = in_array( $t['transform'], $transforms, true ) ? $t['transform'] : 'none';

		$size_selector = isset( $role['size_target'] ) ? $role['size_target'] : $role['selector'];
		$size_rules    = array( 'font-size' => (float) $t['size'] . 'px' );

		if ( 'typo_headings' === $key ) {
			// Headings share family and weight; only content H2 uses the size,
			// and the other levels scale from it.
			$css .= $role['selector'] . '{' . industrypress_css_declarations( $rules ) . '}';
			$css .= ':root{--industrypress-h2:' . (float) $t['size'] . 'px}';
			if ( '' !== $t['size_tablet'] ) {
				$tablet .= ':root{--industrypress-h2:' . (float) $t['size_tablet'] . 'px}';
			}
			if ( '' !== $t['size_mobile'] ) {
				$mobile .= ':root{--industrypress-h2:' . (float) $t['size_mobile'] . 'px}';
			}
			continue;
		}

		$css .= $role['selector'] . '{' . industrypress_css_declarations( array_merge( $rules, $size_selector === $role['selector'] ? $size_rules : array() ) ) . '}';

		if ( '' !== $t['size_tablet'] ) {
			$tablet .= $size_selector . '{font-size:' . (float) $t['size_tablet'] . 'px}';
		}
		if ( '' !== $t['size_mobile'] ) {
			$mobile .= $size_selector . '{font-size:' . (float) $t['size_mobile'] . 'px}';
		}
	}

	if ( $tablet ) {
		$css .= '@media (max-width:1024px){' . $tablet . '}';
	}
	if ( $mobile ) {
		$css .= '@media (max-width:767px){' . $mobile . '}';
	}

	return $css;
}

/**
 * Attach the inline CSS to the theme stylesheet.
 */
function industrypress_output_dynamic_css() {
	wp_add_inline_style( 'industrypress-style', industrypress_dynamic_css() );
}
add_action( 'wp_enqueue_scripts', 'industrypress_output_dynamic_css', 20 );

/**
 * Match block editor colors and widths to the theme settings, so content
 * looks the same in the editor and on the site.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme JSON data.
 * @return WP_Theme_JSON_Data
 */
function industrypress_sync_theme_json( $theme_json ) {
	// The settings schema uses translated labels, which must not load before init.
	if ( ! did_action( 'init' ) ) {
		return $theme_json;
	}
	$s = industrypress_get_settings();
	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'layout' => array(
					'contentSize' => absint( $s['content_width'] ) . 'px',
					'wideSize'    => absint( $s['website_width'] ) . 'px',
				),
				'color'  => array(
					'palette' => array(
						array(
							'slug'  => 'primary',
							'name'  => __( 'Primary', 'industrypress' ),
							'color' => sanitize_hex_color( $s['primary_color'] ),
						),
						array(
							'slug'  => 'ink',
							'name'  => __( 'Ink', 'industrypress' ),
							'color' => sanitize_hex_color( $s['text_color'] ),
						),
						array(
							'slug'  => 'paper',
							'name'  => __( 'Paper', 'industrypress' ),
							'color' => sanitize_hex_color( $s['content_background'] ),
						),
						array(
							'slug'  => 'muted',
							'name'  => __( 'Muted', 'industrypress' ),
							'color' => sanitize_hex_color( $s['muted_color'] ),
						),
						array(
							'slug'  => 'accent',
							'name'  => __( 'Accent', 'industrypress' ),
							'color' => sanitize_hex_color( $s['accent_color'] ),
						),
					),
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', 'industrypress_sync_theme_json' );
