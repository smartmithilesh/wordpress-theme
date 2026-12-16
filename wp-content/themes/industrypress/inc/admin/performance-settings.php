<?php
/**
 * Performance schema.
 *
 * Every option here only reduces or tunes what the theme itself does. Nothing
 * disables WordPress core features, and nothing caches pages, so caching,
 * CDN and optimization plugins keep working as they normally do.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Performance sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_performance_settings_sections( $sections ) {
	$sections['performance_frontend'] = array(
		'title'       => __( 'Presentation', 'industrypress' ),
		'description' => __( 'Optional visual effects.', 'industrypress' ),
		'page'        => 'performance',
		'priority'    => 10,
		'fields'      => array(
			'animations_enabled' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Optional theme animations', 'industrypress' ),
				'description' => __( 'Image zoom on hover, smooth scrolling and header transitions. Visitors who ask their device to reduce motion never see them.', 'industrypress' ),
				'default'     => true,
			),
		),
	);

	$sections['performance_images'] = array(
		'title'       => __( 'Images', 'industrypress' ),
		'description' => __( 'WordPress already adds lazy loading and responsive image sets. These options help WordPress choose better for the theme\'s layouts.', 'industrypress' ),
		'page'        => 'performance',
		'priority'    => 20,
		'fields'      => array(
			'perf_priority_image'   => array(
				'type'        => 'checkbox',
				'label'       => __( 'Lazy-loading compatibility', 'industrypress' ),
				'description' => __( 'Load the first image of the homepage, archives and articles immediately with high priority instead of lazily, which improves Largest Contentful Paint. Later images stay lazy.', 'industrypress' ),
				'default'     => true,
			),
			'perf_responsive_sizes' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Responsive image support', 'industrypress' ),
				'description' => __( 'Give card images a "sizes" attribute that matches their real grid width, so browsers download smaller files.', 'industrypress' ),
				'default'     => true,
			),
		),
	);

	$sections['performance_queries'] = array(
		'title'       => __( 'Queries', 'industrypress' ),
		'description' => __( 'Optional features that run extra database queries.', 'industrypress' ),
		'page'        => 'performance',
		'priority'    => 30,
		'fields'      => array(
			'perf_skip_expensive' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Skip expensive homepage sections', 'industrypress' ),
				'description' => __( 'Do not render Trending, Popular and Most Commented sections. They sort every post by comment count, which is slow on very large sites.', 'industrypress' ),
				'default'     => false,
			),
			'perf_related_note'   => array(
				'type'        => 'info',
				'label'       => __( 'Related post query', 'industrypress' ),
				'description' => __( 'Related posts add one query per article. Turn them off in Single Post Settings › After the article.', 'industrypress' ),
				'link'        => array( 'single', __( 'Open Single Post Settings', 'industrypress' ) ),
			),
		),
	);

	$sections['performance_assets'] = array(
		'title'       => __( 'Asset loading', 'industrypress' ),
		'description' => __( 'Theme scripts for the sticky header and "load more" pagination are only loaded when those features are switched on.', 'industrypress' ),
		'page'        => 'performance',
		'priority'    => 40,
		'fields'      => array(
			'perf_defer_scripts'         => array(
				'type'        => 'checkbox',
				'label'       => __( 'Defer theme scripts', 'industrypress' ),
				'description' => __( 'Load the theme\'s own scripts with the "defer" strategy so they never block rendering.', 'industrypress' ),
				'default'     => true,
			),
			'perf_separate_block_assets' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Load block styles only when used', 'industrypress' ),
				'description' => __( 'Ask WordPress to load each block\'s stylesheet only on pages containing that block, instead of the combined stylesheet.', 'industrypress' ),
				'default'     => false,
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_performance_settings_sections' );
