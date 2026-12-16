<?php
/**
 * Blog Settings schema (the posts page).
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Listing layouts shared by the blog and archives.
 *
 * @return array
 */
function industrypress_listing_layout_choices() {
	return array(
		'grid'          => __( 'Grid', 'industrypress' ),
		'list'          => __( 'List', 'industrypress' ),
		'featured_grid' => __( 'First post featured, then grid', 'industrypress' ),
	);
}

/**
 * Card style choices with an inherit option.
 *
 * @return array
 */
function industrypress_card_style_choices_with_default() {
	return array_merge( array( 'default' => __( 'Use Layout Settings default', 'industrypress' ) ), industrypress_choices( 'card_style' ) );
}

/**
 * Column choices with an inherit option.
 *
 * @return array
 */
function industrypress_column_choices_with_default() {
	// Union, not array_merge(): the numeric keys must be kept.
	return array( 'default' => __( 'Use Layout Settings default', 'industrypress' ) ) + industrypress_choices( 'columns' );
}

/**
 * Register the Blog Settings sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_blog_settings_sections( $sections ) {
	$sections['blog_layout'] = array(
		'title'       => __( 'Blog page layout', 'industrypress' ),
		'description' => __( 'Applies to the posts page set in Settings › Reading (or the front page when it shows latest posts and the homepage builder is off).', 'industrypress' ),
		'page'        => 'blog',
		'priority'    => 10,
		'fields'      => array(
			'blog_title'          => array(
				'type'        => 'text',
				'label'       => __( 'Blog page title', 'industrypress' ),
				'description' => __( 'Shown when the posts page has no page of its own. Leave empty to hide.', 'industrypress' ),
				'default'     => __( 'Latest News', 'industrypress' ),
			),
			'blog_layout'         => array(
				'type'       => 'radio_image',
				'label'      => __( 'Default post listing', 'industrypress' ),
				'default'    => 'grid',
				'choices'    => industrypress_listing_layout_choices(),
				'customizer' => true,
			),
			'blog_card_style'     => array(
				'type'    => 'select',
				'label'   => __( 'Card style', 'industrypress' ),
				'default' => 'default',
				'choices' => industrypress_card_style_choices_with_default(),
				'show_if' => array( 'blog_layout', array( 'grid', 'featured_grid' ) ),
			),
			'blog_columns'        => array(
				'type'    => 'select',
				'label'   => __( 'Number of columns', 'industrypress' ),
				'default' => '2',
				'choices' => industrypress_column_choices_with_default(),
				'show_if' => array( 'blog_layout', array( 'grid', 'featured_grid' ) ),
			),
			'blog_sidebar'        => array(
				'type'    => 'radio',
				'label'   => __( 'Sidebar position', 'industrypress' ),
				'default' => 'default',
				'choices' => industrypress_choices( 'sidebar_default' ),
			),
			'blog_posts_per_page' => array(
				'type'        => 'number',
				'label'       => __( 'Posts per page', 'industrypress' ),
				'description' => __( '0 uses "Blog pages show at most" from Settings › Reading.', 'industrypress' ),
				'default'     => 0,
				'min'         => 0,
				'max'         => 50,
			),
			'blog_pagination'     => array(
				'type'    => 'radio',
				'label'   => __( 'Pagination style', 'industrypress' ),
				'default' => 'numbered',
				'choices' => industrypress_choices( 'pagination' ),
			),
		),
	);

	$sections['blog_content'] = array(
		'title'    => __( 'Post information', 'industrypress' ),
		'page'     => 'blog',
		'priority' => 20,
		'fields'   => array(
			'blog_meta'       => array(
				'type'        => 'multicheck',
				'label'       => __( 'Metadata visibility', 'industrypress' ),
				'description' => __( 'Category display, dates, author and more on each post in the listing.', 'industrypress' ),
				'default'     => array( 'image', 'category', 'author', 'date', 'excerpt' ),
				'choices'     => industrypress_choices( 'meta' ),
			),
			'blog_show_tags'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'Tag display', 'industrypress' ),
				'default' => false,
			),
			'excerpt_length'  => array(
				'type'        => 'number',
				'label'       => __( 'Excerpt length', 'industrypress' ),
				'description' => __( 'Words in automatic excerpts, site-wide. Hand-written excerpts are not shortened.', 'industrypress' ),
				'default'     => 26,
				'min'         => 5,
				'max'         => 120,
				'unit'        => __( 'words', 'industrypress' ),
			),
			'blog_image_size' => array(
				'type'        => 'select',
				'label'       => __( 'Featured image size', 'industrypress' ),
				'description' => __( 'Which generated size is offered first. Browsers still pick the best size from the responsive set.', 'industrypress' ),
				'default'     => 'industrypress-card',
				'choices'     => array(
					'industrypress-card' => __( 'Card (640×420)', 'industrypress' ),
					'industrypress-wide' => __( 'Wide (960×620)', 'industrypress' ),
					'medium_large'       => __( 'Medium large', 'industrypress' ),
					'large'              => __( 'Large', 'industrypress' ),
				),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_blog_settings_sections' );
