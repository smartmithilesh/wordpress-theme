<?php
/**
 * Additional design controls shared by the dashboard and settings API.
 *
 * @package IndustryPress
 */

defined( 'ABSPATH' ) || exit;

function industrypress_design_sections( $sections ) {
	$color = static function ( $label, $default = '' ) {
		return array(
			'type'        => 'color',
			'label'       => $label,
			'default'     => $default,
			'allow_empty' => '' === $default,
		);
	};
	$pixels = static function ( $label, $default, $min, $max ) {
		return array(
			'type'    => 'number',
			'label'   => $label,
			'default' => $default,
			'min'     => $min,
			'max'     => $max,
			'unit'    => 'px',
		);
	};
	$sections['menu_design'] = array(
		'page'        => 'header',
		'title'       => __( 'Primary navigation', 'industrypress' ),
		'description' => __( 'Leave colors empty to follow the current palette. Use contrasting text and background colors for active and hovered links.', 'industrypress' ),
		'priority'    => 75,
		'fields'      => array(
			'nav_hover_color'    => $color( __( 'Hover and focus text', 'industrypress' ) ),
			'nav_hover_bg'       => $color( __( 'Hover and focus background', 'industrypress' ) ),
			'nav_active_color'   => $color( __( 'Current item text', 'industrypress' ) ),
			'nav_active_bg'      => $color( __( 'Current item background', 'industrypress' ) ),
			'nav_item_spacing'   => $pixels( __( 'Horizontal padding per link', 'industrypress' ), 14, 0, 48 ),
			'nav_dropdown_bg'    => $color( __( 'Dropdown background', 'industrypress' ) ),
			'nav_dropdown_color' => $color( __( 'Dropdown text', 'industrypress' ) ),
			'nav_dropdown_width' => $pixels( __( 'Dropdown minimum width', 'industrypress' ), 220, 150, 400 ),
		),
	);
	$sections['category_previews'] = array(
		'page'        => 'header',
		'title'       => __( 'Category post previews', 'industrypress' ),
		'description' => __( 'Show the latest posts when visitors hover over a top-level category in the desktop primary menu. Categories with submenus keep their existing dropdowns.', 'industrypress' ),
		'priority'    => 77,
		'fields'      => array(
			'nav_category_posts'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'Show category posts on hover', 'industrypress' ),
				'default' => false,
			),
			'nav_category_count'  => array(
				'type'    => 'number',
				'label'   => __( 'Number of posts', 'industrypress' ),
				'default' => 3,
				'min'     => 2,
				'max'     => 5,
				'show_if' => array( 'nav_category_posts', true ),
			),
			'nav_category_images' => array(
				'type'    => 'checkbox',
				'label'   => __( 'Show featured images', 'industrypress' ),
				'default' => true,
				'show_if' => array( 'nav_category_posts', true ),
			),
		),
	);
	$sections['mobile_design'] = array(
		'page'     => 'header',
		'title'    => __( 'Mobile menu appearance', 'industrypress' ),
		'priority' => 80,
		'fields'   => array(
			'mobile_panel_bg'     => $color( __( 'Menu background', 'industrypress' ) ),
			'mobile_panel_color'  => $color( __( 'Menu text', 'industrypress' ) ),
			'mobile_active_color' => $color( __( 'Current link color', 'industrypress' ) ),
			'mobile_item_padding' => $pixels( __( 'Vertical link padding', 'industrypress' ), 11, 6, 28 ),
		),
	);
	$sections['footer_design'] = array(
		'page'     => 'footer',
		'title'    => __( 'Widget and link styles', 'industrypress' ),
		'priority' => 70,
		'fields'   => array(
			'footer_column_gap'   => $pixels( __( 'Column gap', 'industrypress' ), 32, 0, 96 ),
			'footer_heading_size' => $pixels( __( 'Widget heading size', 'industrypress' ), 20, 12, 48 ),
			'footer_heading_case' => array(
				'type'    => 'select',
				'label'   => __( 'Widget heading capitalization', 'industrypress' ),
				'default' => 'inherit',
				'choices' => array( 'inherit' => __( 'Use heading settings', 'industrypress' ) ) + industrypress_text_transform_choices(),
			),
			'footer_hover_color'  => $color( __( 'Link hover and focus color', 'industrypress' ) ),
		),
	);
	$sections['article_extras'] = array(
		'page'     => 'single',
		'title'    => __( 'Reading progress and author details', 'industrypress' ),
		'priority' => 75,
		'fields'   => array(
			'reading_progress' => array(
				'type'    => 'checkbox',
				'label'   => __( 'Show reading progress above the article', 'industrypress' ),
				'default' => false,
			),
			'progress_color'   => $color( __( 'Progress bar color', 'industrypress' ) ),
			'progress_height'  => $pixels( __( 'Progress bar height', 'industrypress' ), 4, 2, 12 ),
			'author_avatar'    => array(
				'type'    => 'checkbox',
				'label'   => __( 'Show avatar in the author box', 'industrypress' ),
				'default' => true,
			),
			'author_more'      => array(
				'type'        => 'checkbox',
				'label'       => __( 'Show more articles by this author', 'industrypress' ),
				'description' => __( 'When Author biography is enabled, show the author box even without a biography and link to the author archive.', 'industrypress' ),
				'default'     => false,
			),
		),
	);
	$fields = array();
	foreach ( industrypress_dark_palette() as $key => $default ) {
		foreach ( $sections as $section ) {
			if ( isset( $section['fields'][ $key ] ) ) {
				$fields[ 'dark_' . $key ] = $color( $section['fields'][ $key ]['label'], $default );
				break;
			}
		}
	}
	$sections['device_dark_palette'] = array(
		'page'        => 'colors',
		'title'       => __( 'Dark palette', 'industrypress' ),
		'description' => __( 'Used when Follow device setting is on and the device requests dark mode.', 'industrypress' ),
		'priority'    => 95,
		'fields'      => $fields,
	);
	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_design_sections', 100 );
