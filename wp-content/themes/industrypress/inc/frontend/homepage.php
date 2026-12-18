<?php
/**
 * Homepage Builder rendering.
 *
 * Each enabled section runs one WP_Query with no_found_rows (no pagination
 * count) and primes the featured image cache for its results. Disabled
 * sections, and expensive ones skipped by the Performance settings, run no
 * query at all.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render every enabled homepage section.
 */
function industrypress_render_homepage() {
	$s        = industrypress_get_settings();
	$sections = (array) $s['homepage_sections'];
	$types    = industrypress_homepage_section_types();
	$index    = 0;

	industrypress_ad_slot( 'homepage_top' );

	foreach ( $sections as $section ) {
		if ( empty( $section['enabled'] ) || ! isset( $types[ $section['type'] ] ) ) {
			continue;
		}
		if ( $s['perf_skip_expensive'] && ! empty( $types[ $section['type'] ]['expensive'] ) ) {
			continue;
		}

		$rendered = industrypress_render_homepage_section( $section );
		if ( $rendered ) {
			/**
			 * Fires after each rendered homepage section.
			 *
			 * @param int   $index   Zero-based index of rendered sections.
			 * @param array $section Section settings.
			 */
			do_action( 'industrypress_homepage_after_section', $index, $section );
			industrypress_ad_slot(
				'homepage_between',
				array(
					'index'   => $index,
					'section' => $section['id'],
				)
			);
			++$index;
		}
	}
}

/**
 * IDs of posts already shown on the homepage.
 *
 * @param int[]|null $add IDs to add.
 * @return int[]
 */
function industrypress_homepage_shown_ids( $add = null ) {
	static $ids = array();
	if ( is_array( $add ) ) {
		$ids = array_values( array_unique( array_merge( $ids, array_map( 'absint', $add ) ) ) );
	}
	return $ids;
}

/**
 * Query arguments for a section.
 *
 * @param array $section Section settings.
 * @return array
 */
function industrypress_homepage_query_args( $section ) {
	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => absint( $section['count'] ),
		'offset'              => absint( $section['offset'] ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( $section['category'] ) {
		$args['cat'] = absint( $section['category'] );
	}
	if ( $section['tag'] ) {
		$args['tag'] = sanitize_title( $section['tag'] );
	}

	switch ( $section['order'] ) {
		case 'date_asc':
			$args['orderby'] = 'date';
			$args['order']   = 'ASC';
			break;
		case 'modified':
		case 'comment_count':
		case 'title':
		case 'rand':
			$args['orderby'] = $section['order'];
			$args['order']   = 'title' === $section['order'] ? 'ASC' : 'DESC';
			break;
	}

	switch ( $section['type'] ) {
		case 'featured':
			$sticky = get_option( 'sticky_posts' );
			if ( $sticky && ! $section['offset'] ) {
				$args['ignore_sticky_posts'] = false;
			}
			break;
		case 'trending':
			$args['orderby']    = array(
				'comment_count' => 'DESC',
				'date'          => 'DESC',
			);
			$args['date_query'] = array(
				array(
					'after'     => absint( $section['days'] ) . ' days ago',
					'inclusive' => true,
				),
			);
			break;
		case 'popular':
		case 'most_commented':
			$args['orderby'] = array(
				'comment_count' => 'DESC',
				'date'          => 'DESC',
			);
			break;
		case 'gallery':
		case 'video':
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Single indexed taxonomy lookup.
				array(
					'taxonomy' => 'post_format',
					'field'    => 'slug',
					'terms'    => array( 'post-format-' . $section['type'] ),
				),
			);
			break;
	}

	// Headline tickers neither skip nor use up posts: they repeat headlines by design.
	if ( industrypress_get_setting( 'homepage_unique_posts' ) && 'ticker' !== $section['layout'] ) {
		$shown = industrypress_homepage_shown_ids();
		if ( $shown ) {
			$args['post__not_in'] = $shown; // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Bounded list of posts already on the page.
		}
	}

	/**
	 * Filters the query arguments of a homepage section.
	 *
	 * @param array $args    WP_Query arguments.
	 * @param array $section Section settings.
	 */
	return apply_filters( 'industrypress_homepage_query_args', $args, $section );
}

/**
 * Render one section.
 *
 * @param array $section Section settings.
 * @return bool Whether anything was rendered.
 */
function industrypress_render_homepage_section( $section ) {
	$types   = industrypress_homepage_section_types();
	$type    = $section['type'];
	$classes = array( 'ip-section', 'ip-section--' . $type, 'ip-section--layout-' . $section['layout'] );
	$style   = '';

	if ( empty( $section['desktop'] ) ) {
		$classes[] = 'ip-hide-desktop';
		$classes[] = 'ip-hide-tablet';
	}
	if ( empty( $section['mobile'] ) ) {
		$classes[] = 'ip-hide-mobile';
	}
	if ( ! empty( $section['card_surface'] ) && in_array( $section['card_surface'], array( 'outlined', 'soft' ), true ) ) {
		$classes[] = 'ip-cards-' . $section['card_surface'];
	}
	if ( isset( $section['section_gap'] ) && is_numeric( $section['section_gap'] ) ) {
		$classes[] = 'ip-section--spaced';
		$style    .= '--ip-section-gap:' . max( 0, min( 160, (int) $section['section_gap'] ) ) . 'px;';
	}
	if ( $section['background'] ) {
		$classes[] = 'has-background';
		$style    .= '--ip-section-bg:' . sanitize_hex_color( $section['background'] ) . ';';
	}
	if ( $section['text_color'] ) {
		$classes[] = 'has-text-color';
		$style    .= '--ip-section-text:' . sanitize_hex_color( $section['text_color'] ) . ';';
	}

	if ( empty( $types[ $type ]['query'] ) ) {
		ob_start();
		if ( 'advertisement' === $type ) {
			if ( $section['html'] ) {
				echo '<div class="ip-section-html">' . wp_kses_post( $section['html'] ) . '</div>';
			}
			industrypress_ad_slot( 'homepage_section', array( 'section' => $section['id'] ) );
		} elseif ( 'custom_html' === $type ) {
			if ( $section['html'] ) {
				echo '<div class="ip-section-html">' . wp_kses_post( $section['html'] ) . '</div>';
			}
		} else {
			/**
			 * Renders a custom homepage section type.
			 *
			 * @param array $section Section settings.
			 */
			do_action( 'industrypress_homepage_section_' . $type, $section );
		}
		$body = trim( ob_get_clean() );
		if ( '' === $body ) {
			return false;
		}
		industrypress_homepage_section_open( $section, $classes, $style );
		echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while buffered above.
		echo '</div></section>';
		return true;
	}

	$query = new WP_Query( industrypress_homepage_query_args( $section ) );
	if ( ! $query->have_posts() ) {
		return false;
	}
	// Sticky posts are prepended by WordPress and can exceed the count.
	if ( count( $query->posts ) > absint( $section['count'] ) ) {
		$query->posts      = array_slice( $query->posts, 0, absint( $section['count'] ) );
		$query->post_count = count( $query->posts );
	}
	update_post_thumbnail_cache( $query );
	if ( 'ticker' !== $section['layout'] ) {
		industrypress_homepage_shown_ids( wp_list_pluck( $query->posts, 'ID' ) );
	}

	industrypress_homepage_section_open( $section, $classes, $style );
	get_template_part(
		'template-parts/homepage/layout',
		$section['layout'],
		array(
			'query'   => $query,
			'section' => $section,
			'card'    => industrypress_homepage_card_args( $section ),
		)
	);
	industrypress_homepage_section_footer( $section );
	echo '</div></section>';

	wp_reset_postdata();
	return true;
}

/**
 * Card arguments for a section.
 *
 * @param array $section Section settings.
 * @return array
 */
function industrypress_homepage_card_args( $section ) {
	$s     = industrypress_get_settings();
	$show  = industrypress_display_flags( $s['card_meta'] );
	$style = 'default' === $section['card_style'] ? $s['card_style'] : $section['card_style'];

	$show['image']     = $section['show_image'] && $show['image'];
	$show['excerpt']   = $section['show_excerpt'] && $show['excerpt'];
	$show['read_more'] = $section['read_more'] && $show['read_more'];
	if ( ! $section['show_meta'] ) {
		$show['author']   = false;
		$show['date']     = false;
		$show['modified'] = false;
		$show['comments'] = false;
	}
	if ( 'most_commented' === $section['type'] ) {
		$show['comments'] = true;
	}

	return array(
		'section_image_size' => $section['image_size'] ?? 'default',
		'style' => $style,
		'show'  => $show,
		'badge' => 'sponsored' === $section['type'] ? __( 'Sponsored', 'industrypress' ) : '',
		'video' => 'video' === $section['type'],
	);
}

/**
 * Columns for a section.
 *
 * @param array $section Section settings.
 * @return int
 */
function industrypress_homepage_columns( $section ) {
	return 'default' === $section['columns'] ? absint( industrypress_get_setting( 'grid_columns' ) ) : absint( $section['columns'] );
}

/**
 * Open a section and print its heading.
 *
 * @param array  $section Section settings.
 * @param array  $classes Classes.
 * @param string $style   Inline custom properties.
 */
function industrypress_homepage_section_open( $section, $classes, $style ) {
	$heading_id = 'ip-section-' . $section['id'] . '-title';
	$labelled   = '' !== $section['title'] && 'ticker' !== $section['layout'];
	printf(
		'<section id="%1$s" class="%2$s"%3$s%4$s>',
		esc_attr( 'ip-section-' . $section['id'] ),
		esc_attr( implode( ' ', $classes ) ),
		$style ? ' style="' . esc_attr( $style ) . '"' : '',
		$labelled ? ' aria-labelledby="' . esc_attr( $heading_id ) . '"' : ''
	);
	echo '<div class="site-width ip-section-inner">';

	if ( $labelled ) {
		echo '<header class="ip-section-header">';
		echo '<h2 class="ip-section-title section-heading" id="' . esc_attr( $heading_id ) . '">' . esc_html( $section['title'] ) . '</h2>';
		if ( '' !== $section['subtitle'] ) {
			echo '<p class="ip-section-subtitle">' . esc_html( $section['subtitle'] ) . '</p>';
		}
		echo '</header>';
	}
}

/**
 * "View all" link under a section.
 *
 * @param array $section Section settings.
 */
function industrypress_homepage_section_footer( $section ) {
	if ( empty( $section['read_more'] ) || in_array( $section['layout'], array( 'ticker', 'mosaic' ), true ) ) {
		return;
	}
	$url = '';
	if ( $section['category'] ) {
		$url = get_category_link( $section['category'] );
	} elseif ( $section['tag'] ) {
		$tag = get_term_by( 'slug', $section['tag'], 'post_tag' );
		$url = $tag ? get_term_link( $tag ) : '';
	} elseif ( in_array( $section['type'], array( 'video', 'gallery' ), true ) ) {
		$url = get_post_format_link( $section['type'] );
	} elseif ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_for_posts' ) ) {
		$url = get_permalink( get_option( 'page_for_posts' ) );
	}
	if ( ! $url || is_wp_error( $url ) ) {
		return;
	}
	printf(
		'<p class="ip-section-more"><a href="%1$s">%2$s<span class="screen-reader-text"> %3$s</span></a></p>',
		esc_url( $url ),
		esc_html__( 'View all', 'industrypress' ),
		esc_html( $section['title'] )
	);
}
