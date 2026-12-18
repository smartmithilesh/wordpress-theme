<?php
/**
 * Read-only public search suggestions for the theme search form.
 *
 * @package IndustryPress
 */

defined( 'ABSPATH' ) || exit;

function industrypress_search_suggestions() {
	// All visitors get the same published, unprotected content. No state changes.
	$term = isset( $_GET['term'] ) && is_string( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';
	if ( ! industrypress_get_setting( 'live_search' ) || strlen( $term ) > 400 || ! preg_match( '/^.{2,100}$/u', $term ) ) {
		wp_send_json_success( array() );
	}

	$query = new WP_Query(
		array(
			's'                   => $term,
			'post_type'           => apply_filters( 'industrypress_search_types', array( 'post', 'page' ) ),
			'post_status'         => 'publish',
			'has_password'        => false,
			'posts_per_page'      => 5,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		)
	);
	$results = array();
	foreach ( $query->posts as $item ) {
		$categories = get_the_category( $item->ID );
		$label      = $categories ? $categories[0]->name : get_post_type_object( $item->post_type )->labels->singular_name;
		$results[]  = array(
			'title' => wp_specialchars_decode( wp_strip_all_tags( get_the_title( $item ) ), ENT_QUOTES ) ?: __( 'Untitled', 'industrypress' ),
			'url'   => esc_url_raw( get_permalink( $item ) ),
			'image' => esc_url_raw( get_the_post_thumbnail_url( $item, 'thumbnail' ) ?: '' ),
			'label' => wp_specialchars_decode( $label, ENT_QUOTES ),
			'date'  => get_the_date( '', $item ),
		);
	}
	wp_send_json_success( $results );
}
add_action( 'wp_ajax_industrypress_search', 'industrypress_search_suggestions' );
add_action( 'wp_ajax_nopriv_industrypress_search', 'industrypress_search_suggestions' );

/** Match the theme's form while keeping block IDs, query filters and custom labels. */
function industrypress_search_block_defaults( $block ) {
	if ( 'core/search' !== ( $block['blockName'] ?? '' ) || is_admin() || ! industrypress_get_setting( 'live_search' ) ) {
		return $block;
	}
	$attrs = $block['attrs'] ?? array();
	if ( empty( $attrs['placeholder'] ) ) {
		$attrs['placeholder'] = _x( 'Search articles and pages…', 'placeholder', 'industrypress' );
	}
	if ( empty( $attrs['buttonText'] ) || __( 'Search' ) === $attrs['buttonText'] ) {
		$attrs['buttonUseIcon'] = true;
	}
	if ( empty( $attrs['label'] ) || __( 'Search' ) === $attrs['label'] ) {
		$attrs['showLabel'] = false;
	}
	$block['attrs'] = $attrs;
	return $block;
}
add_filter( 'render_block_data', 'industrypress_search_block_defaults' );
