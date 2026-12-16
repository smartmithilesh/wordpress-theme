<?php
/**
 * Widget areas.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register widget areas.
 */
function industrypress_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$shared,
			array(
				'name'        => __( 'Main Sidebar', 'industrypress' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Appears beside posts, pages and archives when a sidebar position is selected in IndustryPress settings.', 'industrypress' ),
			)
		)
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		register_sidebar(
			array_merge(
				$shared,
				array(
					/* translators: %d: footer column number. */
					'name'        => sprintf( __( 'Footer Column %d', 'industrypress' ), $i ),
					'id'          => 'footer-' . $i,
					'description' => __( 'Used when the footer layout in IndustryPress › Footer Builder has this many columns.', 'industrypress' ),
				)
			)
		);
	}

	register_sidebar(
		array(
			'name'          => __( 'Header Banner', 'industrypress' ),
			'id'            => 'header-banner',
			'description'   => __( 'Shown by the Advertisement element of the Header Builder. Add an Image or Custom HTML widget for a banner.', 'industrypress' ),
			'before_widget' => '<div id="%1$s" class="widget-banner %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<span class="screen-reader-text">',
			'after_title'   => '</span>',
		)
	);
}
add_action( 'widgets_init', 'industrypress_widgets_init' );
