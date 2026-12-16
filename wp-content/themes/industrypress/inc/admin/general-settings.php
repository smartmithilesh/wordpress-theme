<?php
/**
 * General settings schema.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the General Settings sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_general_settings_sections( $sections ) {
	$sections['general_layout'] = array(
		'title'       => __( 'Site layout', 'industrypress' ),
		'description' => __( 'Overall page frame and widths. Widths are in pixels.', 'industrypress' ),
		'page'        => 'general',
		'priority'    => 10,
		'fields'      => array(
			'site_layout'      => array(
				'type'        => 'radio_image',
				'label'       => __( 'Site layout', 'industrypress' ),
				'description' => __( 'Boxed places the whole site in a centered frame on a background color.', 'industrypress' ),
				'default'     => 'full',
				'choices'     => array(
					'full'  => __( 'Full width', 'industrypress' ),
					'boxed' => __( 'Boxed', 'industrypress' ),
				),
				'customizer'  => true,
			),
			'boxed_background' => array(
				'type'       => 'color',
				'label'      => __( 'Boxed layout background', 'industrypress' ),
				'default'    => '#eef0f3',
				'show_if'    => array( 'site_layout', 'boxed' ),
				'customizer' => true,
			),
			'website_width'    => array(
				'type'        => 'number',
				'label'       => __( 'Website maximum width', 'industrypress' ),
				'description' => __( 'Maximum width of the content container.', 'industrypress' ),
				'default'     => 1180,
				'min'         => 800,
				'max'         => 1920,
				'unit'        => 'px',
				'customizer'  => true,
			),
			'content_width'    => array(
				'type'        => 'number',
				'label'       => __( 'Main content width', 'industrypress' ),
				'description' => __( 'Maximum width of article text, for comfortable reading. Also sets the block editor content width.', 'industrypress' ),
				'default'     => 820,
				'min'         => 560,
				'max'         => 1400,
				'unit'        => 'px',
				'customizer'  => true,
			),
			'sidebar_width'    => array(
				'type'       => 'number',
				'label'      => __( 'Sidebar width', 'industrypress' ),
				'default'    => 300,
				'min'        => 220,
				'max'        => 480,
				'unit'       => 'px',
				'customizer' => true,
			),
			'sidebar_position' => array(
				'type'        => 'radio',
				'label'       => __( 'Default sidebar position', 'industrypress' ),
				'description' => __( 'Used by pages, and by blog, archive and single posts when they are set to "Use general setting".', 'industrypress' ),
				'default'     => 'right',
				'choices'     => industrypress_choices( 'sidebar' ),
				'customizer'  => true,
			),
		),
	);

	$sections['general_spacing'] = array(
		'title'       => __( 'Spacing & shape', 'industrypress' ),
		'description' => __( 'Global design tokens shared by every component.', 'industrypress' ),
		'page'        => 'general',
		'priority'    => 20,
		'fields'      => array(
			'container_spacing' => array(
				'type'        => 'number',
				'label'       => __( 'Main container spacing', 'industrypress' ),
				'description' => __( 'Inner padding on the left and right of the container on desktop.', 'industrypress' ),
				'default'     => 16,
				'min'         => 0,
				'max'         => 80,
				'unit'        => 'px',
			),
			'global_spacing'    => array(
				'type'        => 'number',
				'label'       => __( 'Global spacing', 'industrypress' ),
				'description' => __( 'Base gap between cards, sections and widgets.', 'industrypress' ),
				'default'     => 24,
				'min'         => 8,
				'max'         => 64,
				'unit'        => 'px',
				'customizer'  => true,
			),
			'border_radius'     => array(
				'type'       => 'number',
				'label'      => __( 'Global border radius', 'industrypress' ),
				'default'    => 2,
				'min'        => 0,
				'max'        => 24,
				'unit'       => 'px',
				'customizer' => true,
			),
		),
	);

	$sections['general_behavior'] = array(
		'title'       => __( 'Behavior', 'industrypress' ),
		'description' => __( 'Site-wide interface behavior.', 'industrypress' ),
		'page'        => 'general',
		'priority'    => 30,
		'fields'      => array(
			'back_to_top'       => array(
				'type'        => 'checkbox',
				'label'       => __( 'Back-to-top button', 'industrypress' ),
				'description' => __( 'A button in the lower corner that returns to the top of the page after scrolling.', 'industrypress' ),
				'default'     => true,
			),
			'sticky_sidebar'    => array(
				'type'        => 'checkbox',
				'label'       => __( 'Sticky sidebar', 'industrypress' ),
				'description' => __( 'Keep the sidebar in view while scrolling long articles (desktop only). The sticky header is configured in the Header Builder.', 'industrypress' ),
				'default'     => false,
			),
			'responsive_layout' => array(
				'type'        => 'select',
				'label'       => __( 'Responsive layout behavior', 'industrypress' ),
				'description' => __( 'When the sidebar moves below the content.', 'industrypress' ),
				'default'     => 'tablet',
				'choices'     => array(
					'tablet' => __( 'On tablets and phones (below 1025px)', 'industrypress' ),
					'mobile' => __( 'On phones only (below 768px)', 'industrypress' ),
				),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_general_settings_sections' );
