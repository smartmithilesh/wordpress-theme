<?php
/**
 * Template tags.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrypress_the_category() {
	$categories = get_the_category();
	if ( empty( $categories ) ) {
		return;
	}
	printf(
		'<a class="post-category" href="%1$s">%2$s</a>',
		esc_url( get_category_link( $categories[0]->term_id ) ),
		esc_html( $categories[0]->name )
	);
}

function industrypress_posted_on( $with_modified = false ) {
	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	printf( '<span class="posted-on">%s</span>', wp_kses_post( $time_string ) );

	if ( $with_modified && get_the_modified_time( 'U' ) > get_the_time( 'U' ) ) {
		printf(
			' <span class="updated-on">%1$s <time datetime="%2$s">%3$s</time></span>',
			esc_html__( 'Updated', 'industrypress' ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);
	}
}

function industrypress_posted_by() {
	printf(
		'<span class="byline">%1$s <a href="%2$s">%3$s</a></span>',
		esc_html__( 'By', 'industrypress' ),
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

function industrypress_pagination() {
	the_posts_pagination( array(
		'mid_size'           => 2,
		'prev_text'          => __( 'Previous', 'industrypress' ),
		'next_text'          => __( 'Next', 'industrypress' ),
		'screen_reader_text' => __( 'Posts navigation', 'industrypress' ),
	) );
}
