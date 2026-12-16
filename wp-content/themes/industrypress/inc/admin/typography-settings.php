<?php
/**
 * Typography schema and font registry.
 *
 * IndustryPress makes no requests to font providers. It offers system font
 * stacks, plus any font installed through the WordPress Font Library
 * (Appearance › Editor › Typography), which WordPress hosts locally and loads
 * itself.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * System font stacks.
 *
 * @return array key => array( label, CSS stack )
 */
function industrypress_system_fonts() {
	return array(
		'system'    => array( __( 'System UI (sans-serif)', 'industrypress' ), '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif' ),
		'helvetica' => array( __( 'Helvetica / Arial', 'industrypress' ), '"Helvetica Neue", Helvetica, Arial, sans-serif' ),
		'verdana'   => array( __( 'Verdana', 'industrypress' ), 'Verdana, Geneva, sans-serif' ),
		'trebuchet' => array( __( 'Trebuchet', 'industrypress' ), '"Trebuchet MS", "Lucida Grande", sans-serif' ),
		'tahoma'    => array( __( 'Tahoma', 'industrypress' ), 'Tahoma, Geneva, sans-serif' ),
		'georgia'   => array( __( 'Georgia (serif)', 'industrypress' ), 'Georgia, "Times New Roman", serif' ),
		'times'     => array( __( 'Times', 'industrypress' ), '"Times New Roman", Times, serif' ),
		'palatino'  => array( __( 'Palatino', 'industrypress' ), '"Palatino Linotype", Palatino, "Book Antiqua", serif' ),
		'garamond'  => array( __( 'Garamond', 'industrypress' ), 'Garamond, Baskerville, "Baskerville Old Face", "Hoefler Text", serif' ),
		'mono'      => array( __( 'Monospace', 'industrypress' ), 'ui-monospace, SFMono-Regular, Menlo, Consolas, monospace' ),
	);
}

/**
 * Fonts installed through the Font Library (custom origin).
 *
 * @return array slug => name
 */
function industrypress_font_library_fonts() {
	if ( ! function_exists( 'wp_get_global_settings' ) ) {
		return array();
	}
	$families = wp_get_global_settings( array( 'typography', 'fontFamilies' ) );
	$fonts    = array();
	if ( ! empty( $families['custom'] ) && is_array( $families['custom'] ) ) {
		foreach ( $families['custom'] as $family ) {
			if ( ! empty( $family['slug'] ) && ! empty( $family['name'] ) ) {
				$fonts[ sanitize_title( $family['slug'] ) ] = $family['name'];
			}
		}
	}
	return $fonts;
}

/**
 * Font choices for selects.
 *
 * @return array key => label
 */
function industrypress_get_font_choices() {
	static $choices = null;
	if ( null !== $choices && did_action( 'init' ) ) {
		return $choices;
	}
	$list = array( 'inherit' => __( 'Inherit from body', 'industrypress' ) );
	foreach ( industrypress_system_fonts() as $key => $font ) {
		$list[ $key ] = $font[0];
	}
	foreach ( industrypress_font_library_fonts() as $slug => $name ) {
		/* translators: %s: font name. */
		$list[ 'preset:' . $slug ] = sprintf( __( '%s (Font Library)', 'industrypress' ), $name );
	}
	if ( did_action( 'init' ) ) {
		$choices = $list;
	}
	return $list;
}

/**
 * CSS value for a font key.
 *
 * @param string $key Font key.
 * @return string Empty string for "inherit".
 */
function industrypress_font_stack( $key ) {
	$fonts = industrypress_system_fonts();
	if ( isset( $fonts[ $key ] ) ) {
		return $fonts[ $key ][1];
	}
	if ( 0 === strpos( (string) $key, 'preset:' ) ) {
		$slug = sanitize_title( substr( $key, 7 ) );
		return 'var(--wp--preset--font-family--' . $slug . ')';
	}
	return '';
}

/**
 * Font weight choices.
 *
 * @return array
 */
function industrypress_font_weight_choices() {
	return array(
		'300' => __( 'Light (300)', 'industrypress' ),
		'400' => __( 'Regular (400)', 'industrypress' ),
		'500' => __( 'Medium (500)', 'industrypress' ),
		'600' => __( 'Semibold (600)', 'industrypress' ),
		'700' => __( 'Bold (700)', 'industrypress' ),
		'800' => __( 'Extra bold (800)', 'industrypress' ),
		'900' => __( 'Black (900)', 'industrypress' ),
	);
}

/**
 * Text transform choices.
 *
 * @return array
 */
function industrypress_text_transform_choices() {
	return array(
		'none'       => __( 'None', 'industrypress' ),
		'uppercase'  => __( 'UPPERCASE', 'industrypress' ),
		'lowercase'  => __( 'lowercase', 'industrypress' ),
		'capitalize' => __( 'Capitalize', 'industrypress' ),
	);
}

/**
 * Typography roles: field key => array( label, description, CSS selector, defaults ).
 *
 * @return array
 */
function industrypress_typography_roles() {
	$base = array(
		'size_tablet'    => '',
		'size_mobile'    => '',
		'letter_spacing' => 0,
		'transform'      => 'none',
	);

	return array(
		'typo_body'           => array(
			'label'       => __( 'Body font', 'industrypress' ),
			'description' => __( 'Base text across the site.', 'industrypress' ),
			'selector'    => 'body',
			'default'     => array_merge(
				$base,
				array(
					'family'      => 'system',
					'size'        => 16,
					'weight'      => '400',
					'line_height' => 1.65,
				)
			),
		),
		'typo_headings'       => array(
			'label'       => __( 'Heading font', 'industrypress' ),
			'description' => __( 'All headings, card titles and the site title. Size sets H2 in content; other levels scale from it.', 'industrypress' ),
			'selector'    => 'h1, h2, h3, h4, h5, h6, .site-title, .ip-card-title',
			'size_target' => '.entry-content h2, .page-content h2',
			'default'     => array_merge(
				$base,
				array(
					'family'      => 'georgia',
					'size'        => 30,
					'size_mobile' => 24,
					'weight'      => '700',
					'line_height' => 1.2,
				)
			),
		),
		'typo_nav'            => array(
			'label'       => __( 'Navigation font', 'industrypress' ),
			'description' => __( 'Header menus.', 'industrypress' ),
			'selector'    => '.ip-menu a',
			'default'     => array_merge(
				$base,
				array(
					'family'      => 'inherit',
					'size'        => 14.5,
					'weight'      => '800',
					'line_height' => 1.4,
				)
			),
		),
		'typo_article_title'  => array(
			'label'       => __( 'Article title font', 'industrypress' ),
			'description' => __( 'The title on single posts and pages.', 'industrypress' ),
			'selector'    => '.entry-header .entry-title',
			'default'     => array_merge(
				$base,
				array(
					'family'         => 'georgia',
					'size'           => 56,
					'size_tablet'    => 44,
					'size_mobile'    => 34,
					'weight'         => '700',
					'line_height'    => 1.05,
					'letter_spacing' => -0.01,
				)
			),
		),
		'typo_article_body'   => array(
			'label'       => __( 'Article body font', 'industrypress' ),
			'description' => __( 'Text inside posts and pages.', 'industrypress' ),
			'selector'    => '.entry-content',
			'default'     => array_merge(
				$base,
				array(
					'family'      => 'georgia',
					'size'        => 18,
					'size_mobile' => 17,
					'weight'      => '400',
					'line_height' => 1.7,
				)
			),
		),
		'typo_category_title' => array(
			'label'       => __( 'Category title font', 'industrypress' ),
			'description' => __( 'Archive page titles and homepage section headings.', 'industrypress' ),
			'selector'    => '.page-header .page-title, .ip-section-title',
			'default'     => array_merge(
				$base,
				array(
					'family'      => 'georgia',
					'size'        => 22,
					'weight'      => '700',
					'line_height' => 1.2,
				)
			),
		),
		'typo_footer'         => array(
			'label'       => __( 'Footer font', 'industrypress' ),
			'description' => __( 'Footer widgets and copyright bar.', 'industrypress' ),
			'selector'    => '.site-footer',
			'default'     => array_merge(
				$base,
				array(
					'family'      => 'inherit',
					'size'        => 15,
					'weight'      => '400',
					'line_height' => 1.6,
				)
			),
		),
	);
}

/**
 * Register the Typography sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_typography_settings_sections( $sections ) {
	$fields = array();
	foreach ( industrypress_typography_roles() as $key => $role ) {
		$fields[ $key ] = array(
			'type'        => 'typography',
			'label'       => $role['label'],
			'description' => $role['description'],
			'default'     => $role['default'],
		);
	}

	$sections['typography'] = array(
		'title'       => __( 'Text roles', 'industrypress' ),
		'description' => __( 'Sizes are in pixels. Leave tablet and mobile sizes empty to keep the desktop size. To add web fonts, install them locally with the Font Library in Appearance › Editor › Typography; they then appear in these lists.', 'industrypress' ),
		'page'        => 'typography',
		'priority'    => 10,
		'fields'      => $fields,
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_typography_settings_sections' );
