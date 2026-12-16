<?php
/**
 * Layout Settings schema: reusable article card styles and grid defaults.
 *
 * These are the defaults for every post list. Blog, archive and homepage
 * sections can override the card style and columns.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Layout Settings sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_layout_settings_sections( $sections ) {
	$sections['layout_cards'] = array(
		'title'       => __( 'Article cards', 'industrypress' ),
		'description' => __( 'The default look of posts in lists and grids.', 'industrypress' ),
		'page'        => 'layout',
		'priority'    => 10,
		'fields'      => array(
			'card_style'     => array(
				'type'       => 'radio_image',
				'label'      => __( 'Default card style', 'industrypress' ),
				'default'    => 'standard',
				'choices'    => industrypress_choices( 'card_style' ),
				'customizer' => true,
			),
			'image_ratio'    => array(
				'type'        => 'select',
				'label'       => __( 'Card image ratio', 'industrypress' ),
				'description' => __( 'Images are cropped visually to this shape; the file itself is not changed.', 'industrypress' ),
				'default'     => '16-10',
				'choices'     => industrypress_choices( 'image_ratio' ),
			),
			'category_style' => array(
				'type'    => 'radio',
				'label'   => __( 'Category label style', 'industrypress' ),
				'default' => 'text',
				'choices' => array(
					'text'  => __( 'Colored text', 'industrypress' ),
					'badge' => __( 'Filled badge', 'industrypress' ),
				),
			),
			'read_more_text' => array(
				'type'    => 'text',
				'label'   => __( 'Read more link text', 'industrypress' ),
				'default' => __( 'Read more', 'industrypress' ),
			),
		),
	);

	$sections['layout_grid'] = array(
		'title'       => __( 'Grid columns', 'industrypress' ),
		'description' => __( 'Columns used by grid layouts on each screen size.', 'industrypress' ),
		'page'        => 'layout',
		'priority'    => 20,
		'fields'      => array(
			'grid_columns'        => array(
				'type'       => 'radio',
				'label'      => __( 'Desktop columns', 'industrypress' ),
				'default'    => '3',
				'choices'    => industrypress_choices( 'columns' ),
				'customizer' => true,
			),
			'grid_columns_tablet' => array(
				'type'    => 'radio',
				'label'   => __( 'Tablet columns', 'industrypress' ),
				'default' => '2',
				'choices' => industrypress_choices( 'columns' ),
			),
			'grid_columns_mobile' => array(
				'type'    => 'radio',
				'label'   => __( 'Mobile columns', 'industrypress' ),
				'default' => '1',
				'choices' => array(
					'1' => '1',
					'2' => '2',
				),
			),
		),
	);

	$sections['layout_display'] = array(
		'title'       => __( 'Display controls', 'industrypress' ),
		'description' => __( 'Post information shown on cards on the homepage and in related posts. Blog and archive pages have their own controls.', 'industrypress' ),
		'page'        => 'layout',
		'priority'    => 30,
		'fields'      => array(
			'card_meta' => array(
				'type'    => 'multicheck',
				'label'   => __( 'Show on cards', 'industrypress' ),
				'default' => array( 'image', 'category', 'author', 'date', 'excerpt' ),
				'choices' => industrypress_choices( 'meta' ),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_layout_settings_sections' );
