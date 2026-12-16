<?php
/**
 * Footer Builder schema.
 *
 * Footer columns are native widget areas (Footer Column 1–4) so any core or
 * plugin widget can be used in them.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Footer column layouts: id => fractions per column.
 *
 * @return array
 */
function industrypress_footer_layouts() {
	return array(
		'1'       => array( 1 ),
		'1-1'     => array( 1, 1 ),
		'2-1'     => array( 2, 1 ),
		'1-2'     => array( 1, 2 ),
		'1-1-1'   => array( 1, 1, 1 ),
		'2-1-1'   => array( 2, 1, 1 ),
		'1-1-2'   => array( 1, 1, 2 ),
		'1-2-1'   => array( 1, 2, 1 ),
		'1-1-1-1' => array( 1, 1, 1, 1 ),
	);
}

/**
 * Register the Footer Builder sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_footer_settings_sections( $sections ) {
	$layout_choices = array();
	foreach ( industrypress_footer_layouts() as $id => $columns ) {
		/* translators: 1: number of columns, 2: column proportions such as 2-1-1. */
		$layout_choices[ $id ] = sprintf( _n( '%1$d column (%2$s)', '%1$d columns (%2$s)', count( $columns ), 'industrypress' ), count( $columns ), str_replace( '-', ':', $id ) );
	}

	$sections['footer_layout'] = array(
		'title'       => __( 'Footer layout', 'industrypress' ),
		'description' => __( 'Choose the widget column layout. Each column is a widget area under Appearance › Widgets.', 'industrypress' ),
		'page'        => 'footer',
		'priority'    => 10,
		'fields'      => array(
			'footer_enabled'        => array(
				'type'        => 'checkbox',
				'label'       => __( 'Enable footer', 'industrypress' ),
				'description' => __( 'Turn off to hide the whole footer, including the copyright bar.', 'industrypress' ),
				'default'     => true,
				'customizer'  => true,
			),
			'footer_widgets'        => array(
				'type'        => 'checkbox',
				'label'       => __( 'Footer widget areas', 'industrypress' ),
				'description' => __( 'Show the widget columns. Empty columns keep their space so the layout stays aligned.', 'industrypress' ),
				'default'     => true,
				'show_if'     => array( 'footer_enabled', true ),
			),
			'footer_columns_layout' => array(
				'type'       => 'radio_image',
				'label'      => __( 'Footer columns', 'industrypress' ),
				'default'    => '1-1-1',
				'choices'    => $layout_choices,
				'show_if'    => array( 'footer_enabled', true ),
				'customizer' => true,
			),
			'footer_padding'        => array(
				'type'    => 'number',
				'label'   => __( 'Widget area vertical padding', 'industrypress' ),
				'default' => 48,
				'min'     => 0,
				'max'     => 160,
				'unit'    => 'px',
				'show_if' => array( 'footer_enabled', true ),
			),
		),
	);

	$sections['footer_bottom'] = array(
		'title'       => __( 'Copyright bar', 'industrypress' ),
		'description' => __( 'The bottom row with copyright text, footer navigation and social links.', 'industrypress' ),
		'page'        => 'footer',
		'priority'    => 20,
		'fields'      => array(
			'footer_copyright'     => array(
				'type'        => 'html',
				'label'       => __( 'Copyright text', 'industrypress' ),
				'description' => __( 'Use {year} for the current year and {site} for the site title. Links and basic formatting are allowed. Leave empty for "© {year} {site}".', 'industrypress' ),
				'default'     => '',
			),
			'footer_menu'          => array(
				'type'        => 'checkbox',
				'label'       => __( 'Footer navigation', 'industrypress' ),
				'description' => __( 'Show the menu assigned to the Footer Navigation location.', 'industrypress' ),
				'default'     => true,
			),
			'footer_bottom_layout' => array(
				'type'    => 'radio',
				'label'   => __( 'Copyright bar alignment', 'industrypress' ),
				'default' => 'split',
				'choices' => array(
					'split'    => __( 'Spread out', 'industrypress' ),
					'centered' => __( 'Centered', 'industrypress' ),
				),
			),
			'footer_social_note'   => array(
				'type'        => 'info',
				'label'       => __( 'Social media links', 'industrypress' ),
				'description' => __( 'Footer social icons are switched on in Social Media › Footer visibility.', 'industrypress' ),
				'link'        => array( 'social', __( 'Open Social Media settings', 'industrypress' ) ),
			),
			'footer_top_note'      => array(
				'type'        => 'info',
				'label'       => __( 'Back-to-top button', 'industrypress' ),
				'description' => __( 'The back-to-top button is site-wide and is set in General Settings › Behavior.', 'industrypress' ),
				'link'        => array( 'general', __( 'Open General Settings', 'industrypress' ) ),
			),
		),
	);

	$sections['footer_colors'] = array(
		'title'    => __( 'Footer colors', 'industrypress' ),
		'page'     => 'footer',
		'priority' => 30,
		'fields'   => array(
			'footer_background'    => array(
				'type'       => 'color',
				'label'      => __( 'Footer background', 'industrypress' ),
				'default'    => '#17171a',
				'customizer' => true,
			),
			'footer_text_color'    => array(
				'type'       => 'color',
				'label'      => __( 'Footer text color', 'industrypress' ),
				'default'    => '#e4e4e7',
				'customizer' => true,
			),
			'footer_heading_color' => array(
				'type'    => 'color',
				'label'   => __( 'Footer widget title color', 'industrypress' ),
				'default' => '#ffffff',
			),
			'footer_link_color'    => array(
				'type'    => 'color',
				'label'   => __( 'Footer link color', 'industrypress' ),
				'default' => '#ffffff',
			),
			'footer_bottom_bg'     => array(
				'type'        => 'color',
				'label'       => __( 'Copyright bar background', 'industrypress' ),
				'description' => __( 'Leave empty to use the footer background.', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_footer_settings_sections' );
