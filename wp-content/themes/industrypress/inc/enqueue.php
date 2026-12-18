<?php
/**
 * Front-end asset loading.
 *
 * Optional scripts load only when their feature is switched on, and theme
 * scripts use the "defer" strategy when Performance › Defer theme scripts is on.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue theme styles and scripts.
 */
function industrypress_enqueue_assets() {
	$s    = industrypress_get_settings();
	$uri  = get_template_directory_uri() . '/assets/js/';
	$args = array(
		'in_footer' => true,
		'strategy'  => $s['perf_defer_scripts'] ? 'defer' : null,
	);

	wp_enqueue_style( 'industrypress-style', get_template_directory_uri() . '/style.css', array(), INDUSTRYPRESS_VERSION );

	wp_enqueue_script( 'industrypress-navigation', $uri . 'navigation.js', array(), INDUSTRYPRESS_VERSION, $args );

	if ( $s['nav_category_posts'] && has_nav_menu( 'primary' ) ) {
		wp_enqueue_script( 'industrypress-category-previews', $uri . 'category-previews.js', array(), INDUSTRYPRESS_VERSION, $args );
		wp_localize_script(
			'industrypress-category-previews',
			'industrypressPreviews',
			array(
				'url'     => admin_url( 'admin-ajax.php' ),
				'loading' => __( 'Loading latest posts…', 'industrypress' ),
				'error'   => __( 'Preview unavailable. Select the category to see its posts.', 'industrypress' ),
			)
		);
	}

	if ( $s['live_search'] ) {
		wp_enqueue_script( 'industrypress-live-search', $uri . 'live-search.js', array(), INDUSTRYPRESS_VERSION, $args );
		wp_localize_script(
			'industrypress-live-search',
			'industrypressSearch',
			array(
				'url'     => admin_url( 'admin-ajax.php' ),
				'loading' => __( 'Searching…', 'industrypress' ),
				'heading' => __( 'Top matches', 'industrypress' ),
				'empty'   => __( 'No matches. Try a different keyword.', 'industrypress' ),
				'error'   => __( 'Suggestions unavailable. Press Enter to search.', 'industrypress' ),
				'all'     => __( 'View all results', 'industrypress' ),
			)
		);
	}

	if ( 'off' !== $s['header_sticky'] ) {
		wp_enqueue_script( 'industrypress-sticky-header', $uri . 'sticky-header.js', array(), INDUSTRYPRESS_VERSION, $args );
	}

	$pagination = '';
	if ( is_home() && ! industrypress_is_homepage_builder() ) {
		$pagination = $s['blog_pagination'];
	} elseif ( is_archive() || is_search() ) {
		$pagination = $s['archive_pagination'];
	}
	if ( in_array( $pagination, array( 'load_more', 'infinite' ), true ) ) {
		wp_enqueue_script( 'industrypress-load-more', $uri . 'load-more.js', array(), INDUSTRYPRESS_VERSION, $args );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && $s['single_comments'] ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'industrypress_enqueue_assets' );

/**
 * Mark the document as script-enabled before it renders, so collapsible
 * menus start closed only when JavaScript can open them.
 */
function industrypress_js_class() {
	wp_print_inline_script_tag( "document.documentElement.classList.add('js');" );
}
add_action( 'wp_head', 'industrypress_js_class', 1 );
