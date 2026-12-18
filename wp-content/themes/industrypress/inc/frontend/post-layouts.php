<?php
/**
 * Reusable post cards, metadata, post lists and pagination.
 *
 * Card markup lives in template-parts/cards/card-{style}.php. Each card
 * receives its options through the $args array of get_template_part().
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Card display flags from a meta list.
 *
 * @param array $meta Enabled items (see industrypress_choices( 'meta' )).
 * @return array flag => bool
 */
function industrypress_display_flags( $meta ) {
	$flags = array();
	foreach ( array_keys( industrypress_choices( 'meta' ) ) as $flag ) {
		$flags[ $flag ] = in_array( $flag, (array) $meta, true );
	}
	return $flags;
}

/**
 * Normalize card arguments.
 *
 * @param array $args Arguments.
 * @return array
 */
function industrypress_card_args( $args = array() ) {
	$s = industrypress_get_settings();
	return wp_parse_args(
		$args,
		array(
			'style'      => $s['card_style'],
			'show'       => industrypress_display_flags( $s['card_meta'] ),
			'image_size' => 'industrypress-card',
			'sizes'      => '',
			'heading'    => 'h3',
			'badge'      => '',
			'video'      => false,
			'number'     => 0,
			'show_tags'  => false,
			'read_more'  => $s['read_more_text'],
		)
	);
}

/**
 * Render a card for the current post in the loop.
 *
 * @param array $args Card arguments.
 */
function industrypress_render_card( $args = array() ) {
	$args   = industrypress_card_args( $args );
	$styles = industrypress_choices( 'card_style' );
	$style  = isset( $styles[ $args['style'] ] ) ? $args['style'] : 'standard';
	get_template_part( 'template-parts/cards/card', $style, $args );
}

/**
 * Whether a card shows an item.
 *
 * @param array  $args Card arguments.
 * @param string $flag Display flag.
 * @return bool
 */
function industrypress_card_shows( $args, $flag ) {
	return ! empty( $args['show'][ $flag ] );
}

/**
 * Card classes for post_class().
 *
 * @param array  $args  Card arguments.
 * @param string $style Card style.
 * @return array
 */
function industrypress_card_classes( $args, $style ) {
	$classes = array( 'ip-card', 'ip-card--' . $style, 'post-card' );
	if ( industrypress_card_shows( $args, 'image' ) && has_post_thumbnail() ) {
		$classes[] = 'has-image';
	}
	return $classes;
}

/**
 * Card image link.
 *
 * The first priority image of the page loads eagerly with high fetch priority
 * when Performance › Lazy-loading compatibility is on. Later images are left
 * to WordPress, which lazy-loads them.
 *
 * @param array $args Card arguments.
 */
function industrypress_card_image( $args ) {
	if ( ! industrypress_card_shows( $args, 'image' ) || ! has_post_thumbnail() ) {
		return;
	}
	// An explicit builder selection takes precedence over layout-specific defaults.
	if ( ! empty( $args['section_image_size'] ) && 'default' !== $args['section_image_size'] ) {
		$args['image_size'] = $args['section_image_size'];
	}
	$attributes = array( 'class' => 'ip-card-img' );
	if ( $args['sizes'] && industrypress_get_setting( 'perf_responsive_sizes' ) ) {
		$attributes['sizes'] = $args['sizes'];
	}
	if ( industrypress_claim_priority_image() ) {
		$attributes['loading']       = 'eager';
		$attributes['fetchpriority'] = 'high';
	}
	?>
	<a class="ip-card-media post-card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php the_post_thumbnail( $args['image_size'], $attributes ); ?>
		<?php if ( $args['video'] ) : ?>
			<span class="ip-card-play"><?php industrypress_icon( 'play' ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Whether the next image should be the page's priority image. Returns true
 * once per request.
 *
 * @return bool
 */
function industrypress_claim_priority_image() {
	static $claimed = false;
	if ( $claimed || ! industrypress_get_setting( 'perf_priority_image' ) || is_singular() ) {
		return false;
	}
	$claimed = true;
	return true;
}

/**
 * Category label.
 *
 * @param array $args Card arguments.
 */
function industrypress_card_category( $args ) {
	$args['badge'] = apply_filters( 'industrypress_story_badge', $args['badge'], get_the_ID() );
	if ( $args['badge'] ) {
		echo '<span class="post-category ip-badge">' . esc_html( $args['badge'] ) . '</span>';
		return;
	}
	if ( industrypress_card_shows( $args, 'category' ) ) {
		industrypress_the_category();
	}
}

/**
 * Card title.
 *
 * @param array $args Card arguments.
 */
function industrypress_card_title( $args ) {
	$tag = in_array( $args['heading'], array( 'h2', 'h3', 'h4' ), true ) ? $args['heading'] : 'h3';
	printf(
		'<%1$s class="ip-card-title entry-title"><a href="%2$s" rel="bookmark">%3$s</a></%1$s>',
		esc_attr( $tag ),
		esc_url( get_permalink() ),
		esc_html( get_the_title() )
	);
}

/**
 * Card meta line.
 *
 * @param array $args Card arguments.
 */
function industrypress_card_meta( $args ) {
	industrypress_post_meta(
		array(
			'author'   => industrypress_card_shows( $args, 'author' ),
			'date'     => industrypress_card_shows( $args, 'date' ),
			'modified' => industrypress_card_shows( $args, 'modified' ),
			'comments' => industrypress_card_shows( $args, 'comments' ),
		)
	);
}

/**
 * Card excerpt, read more link and tags.
 *
 * @param array $args Card arguments.
 */
function industrypress_card_footer( $args ) {
	if ( industrypress_card_shows( $args, 'excerpt' ) ) {
		echo '<div class="entry-summary">';
		the_excerpt();
		echo '</div>';
	}
	if ( $args['show_tags'] ) {
		$tags = get_the_tag_list( '<div class="ip-card-tags">', ' ', '</div>' );
		if ( $tags && ! is_wp_error( $tags ) ) {
			echo wp_kses_post( $tags );
		}
	}
	if ( industrypress_card_shows( $args, 'read_more' ) && $args['read_more'] ) {
		printf(
			'<a class="ip-read-more" href="%1$s">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( get_permalink() ),
			esc_html( $args['read_more'] ),
			/* translators: Hidden context for the read more link. */
			esc_html( sprintf( __( 'about %s', 'industrypress' ), get_the_title() ) )
		);
	}
}

/**
 * Post meta line: author, dates, comments, reading time.
 *
 * @param array $show Items to show.
 */
function industrypress_post_meta( $show ) {
	$show  = wp_parse_args(
		$show,
		array(
			'author'       => false,
			'avatar'       => false,
			'date'         => false,
			'modified'     => false,
			'comments'     => false,
			'reading_time' => false,
		)
	);
	$items = array();

	if ( $show['author'] ) {
		$avatar  = $show['avatar'] ? get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'ip-meta-avatar' ) ) : '';
		$items[] = '<span class="byline">' . $avatar . esc_html__( 'By', 'industrypress' ) . ' <a class="author" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
	}
	if ( $show['date'] ) {
		$items[] = '<span class="posted-on"><time class="entry-date published" datetime="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . esc_html( get_the_date() ) . '</time></span>';
	}
	if ( $show['modified'] && get_the_modified_time( 'U' ) > get_the_time( 'U' ) + DAY_IN_SECONDS / 24 ) {
		$items[] = '<span class="updated-on">' . esc_html__( 'Updated', 'industrypress' ) . ' <time class="updated" datetime="' . esc_attr( get_the_modified_date( DATE_W3C ) ) . '">' . esc_html( get_the_modified_date() ) . '</time></span>';
	}
	if ( $show['comments'] && ( comments_open() || get_comments_number() ) ) {
		$number  = get_comments_number();
		$items[] = '<span class="comments-link"><a href="' . esc_url( get_comments_link() ) . '">' . esc_html(
			/* translators: %s: number of comments. */
			sprintf( _n( '%s comment', '%s comments', $number, 'industrypress' ), number_format_i18n( $number ) )
		) . '</a></span>';
	}
	if ( $show['reading_time'] ) {
		$minutes = industrypress_reading_time();
		/* translators: %s: minutes. */
		$items[] = '<span class="reading-time">' . esc_html( sprintf( _n( '%s min read', '%s min read', $minutes, 'industrypress' ), number_format_i18n( $minutes ) ) ) . '</span>';
	}

	if ( $items ) {
		echo '<div class="entry-meta">' . implode( '<span class="ip-meta-sep" aria-hidden="true"></span>', $items ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each item is escaped above.
	}
}

/**
 * Estimated reading time of the current post in minutes.
 *
 * @return int
 */
function industrypress_reading_time() {
	$text  = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) );
	$words = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
	$speed = max( 100, absint( industrypress_get_setting( 'reading_speed', 220 ) ) );
	return max( 1, (int) ceil( count( (array) $words ) / $speed ) );
}

/**
 * Responsive `sizes` attribute for a grid.
 *
 * @param int $cols        Desktop columns.
 * @param int $cols_tablet Tablet columns.
 * @param int $cols_mobile Mobile columns.
 * @param int $fraction    Share of the container the grid uses (percent).
 * @return string
 */
function industrypress_grid_sizes( $cols, $cols_tablet, $cols_mobile, $fraction = 100 ) {
	$width = absint( industrypress_get_setting( 'website_width', 1180 ) ) * $fraction / 100;
	return sprintf(
		'(max-width: 767px) %1$dvw, (max-width: 1024px) %2$dvw, %3$dpx',
		round( 100 / max( 1, $cols_mobile ) ),
		round( 100 / max( 1, $cols_tablet ) ),
		round( $width / max( 1, $cols ) )
	);
}

/**
 * Inline style with column tokens for a grid.
 *
 * @param int $cols Desktop columns.
 * @return array( style attribute value, tablet columns, mobile columns )
 */
function industrypress_grid_columns( $cols ) {
	$s           = industrypress_get_settings();
	$cols        = max( 1, min( 4, absint( $cols ) ) );
	$cols_tablet = min( $cols, max( 1, absint( $s['grid_columns_tablet'] ) ) );
	$cols_mobile = min( $cols, max( 1, absint( $s['grid_columns_mobile'] ) ) );
	return array(
		sprintf( '--ip-cols:%1$d;--ip-cols-tablet:%2$d;--ip-cols-mobile:%3$d', $cols, $cols_tablet, $cols_mobile ),
		$cols_tablet,
		$cols_mobile,
	);
}

/**
 * Render the main query as a blog or archive listing.
 *
 * @param string $context blog|archive.
 */
function industrypress_render_listing( $context = 'archive' ) {
	$s       = industrypress_get_settings();
	$prefix  = 'blog' === $context ? 'blog' : 'archive';
	$layout  = $s[ $prefix . '_layout' ];
	$style   = $s[ $prefix . '_card_style' ];
	$style   = 'default' === $style ? $s['card_style'] : $style;
	$cols    = $s[ $prefix . '_columns' ];
	$cols    = 'default' === $cols ? $s['grid_columns'] : $cols;
	$meta    = $s[ $prefix . '_meta' ];
	$sidebar = 'none' !== industrypress_get_sidebar_position();

	if ( 'list' === $layout ) {
		$cols  = 1;
		$style = 'horizontal';
	}

	$grid = industrypress_grid_columns( $cols );
	$card = array(
		'style'      => $style,
		'show'       => industrypress_display_flags( $meta ),
		'heading'    => 'h2',
		'image_size' => 'blog' === $context ? $s['blog_image_size'] : 'industrypress-card',
		'sizes'      => industrypress_grid_sizes( absint( $cols ), $grid[1], $grid[2], $sidebar ? 72 : 100 ),
		'show_tags'  => 'blog' === $context && $s['blog_show_tags'],
	);

	echo '<div class="ip-posts ip-posts--' . esc_attr( $layout ) . ' archive-grid" style="' . esc_attr( $grid[0] ) . '" data-ip-posts>';
	$index = 0;
	while ( have_posts() ) {
		the_post();
		if ( 0 === $index && 'featured_grid' === $layout && ! is_paged() ) {
			industrypress_render_card(
				array_merge(
					$card,
					array(
						'style'      => 'featured',
						'image_size' => 'industrypress-wide',
						'sizes'      => industrypress_grid_sizes( 1, 1, 1, $sidebar ? 72 : 100 ),
					)
				)
			);
		} else {
			industrypress_render_card( $card );
		}
		++$index;
	}
	echo '</div>';

	industrypress_pagination( $s[ $prefix . '_pagination' ] );
}

/**
 * Pagination for the main query.
 *
 * @param string $style numbered|prev_next|load_more.
 */
function industrypress_pagination( $style = 'numbered' ) {
	global $wp_query;

	if ( $wp_query->max_num_pages < 2 ) {
		return;
	}

	if ( in_array( $style, array( 'load_more', 'infinite' ), true ) ) {
		$next = get_next_posts_page_link( $wp_query->max_num_pages );
		if ( get_query_var( 'paged' ) < $wp_query->max_num_pages && $next ) {
			printf(
				'<nav class="ip-load-more-wrap" aria-label="%1$s"><a class="ip-button ip-load-more" href="%2$s" data-ip-load-more data-mode="%5$s" data-loading="%3$s">%4$s</a></nav>',
				esc_attr__( 'Posts navigation', 'industrypress' ),
				esc_url( $next ),
				esc_attr__( 'Loading…', 'industrypress' ),
				esc_html__( 'Load more', 'industrypress' ),
				esc_attr( $style )
			);
		}
		return;
	}

	if ( 'prev_next' === $style ) {
		the_posts_navigation(
			array(
				'prev_text'          => __( 'Older posts', 'industrypress' ),
				'next_text'          => __( 'Newer posts', 'industrypress' ),
				'screen_reader_text' => __( 'Posts navigation', 'industrypress' ),
			)
		);
		return;
	}

	the_posts_pagination(
		array(
			'mid_size'           => 2,
			'prev_text'          => __( 'Previous', 'industrypress' ),
			'next_text'          => __( 'Next', 'industrypress' ),
			'screen_reader_text' => __( 'Posts navigation', 'industrypress' ),
		)
	);
}
