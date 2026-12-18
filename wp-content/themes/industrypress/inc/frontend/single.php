<?php
/**
 * Single article helpers: related posts and heading anchors.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Related posts query for the current post.
 *
 * @return WP_Query|null
 */
function industrypress_related_query() {
	$s = industrypress_get_settings();
	if ( ! $s['related_posts'] ) {
		return null;
	}

	$post_id = get_the_ID();
	$args    = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => absint( $s['related_count'] ),
		'post__not_in'        => array( $post_id ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Excludes only the current post.
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( 'tag' === $s['related_by'] ) {
		$terms = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );
		if ( ! $terms ) {
			return null;
		}
		$args['tag__in'] = $terms;
	} else {
		$terms = wp_get_post_categories( $post_id, array( 'fields' => 'ids' ) );
		if ( ! $terms ) {
			return null;
		}
		$args['category__in'] = $terms;
	}

	/**
	 * Filters the related posts query arguments.
	 *
	 * @param array $args    WP_Query arguments.
	 * @param int   $post_id Current post ID.
	 */
	$query = new WP_Query( apply_filters( 'industrypress_related_query_args', $args, $post_id ) );
	if ( ! $query->have_posts() ) {
		return null;
	}
	update_post_thumbnail_cache( $query );
	return $query;
}

/**
 * Add anchor ids to H2–H4 headings without one, so table-of-contents blocks
 * and plugins can link to them.
 *
 * @param string $content Post content.
 * @return string
 */
function industrypress_heading_anchors( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() || ! industrypress_get_setting( 'heading_anchors' ) ) {
		return $content;
	}

	$used = array();
	return preg_replace_callback(
		'#<h([2-4])((?:\s[^>]*)?)>(.*?)</h\1>#is',
		static function ( $match ) use ( &$used ) {
			if ( preg_match( '/\sid\s*=/i', $match[2] ) ) {
				return $match[0];
			}
			$slug = sanitize_title( wp_strip_all_tags( $match[3] ) );
			if ( '' === $slug ) {
				return $match[0];
			}
			$id    = $slug;
			$count = 2;
			while ( isset( $used[ $id ] ) ) {
				$id = $slug . '-' . $count;
				++$count;
			}
			$used[ $id ] = true;
			return '<h' . $match[1] . ' id="' . esc_attr( $id ) . '"' . $match[2] . '>' . $match[3] . '</h' . $match[1] . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'industrypress_heading_anchors', 20 );

/** Only load the progress indicator for readable single posts. */
function industrypress_reading_progress() {
	if ( ! is_singular( 'post' ) || post_password_required() || ! industrypress_get_setting( 'reading_progress' ) ) {
		return;
	}
	wp_enqueue_script(
		'industrypress-reading-progress',
		get_template_directory_uri() . '/assets/js/reading-progress.js',
		array(),
		INDUSTRYPRESS_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	?>
	<progress class="ip-reading-progress" value="0" max="100" aria-label="<?php esc_attr_e( 'Reading progress', 'industrypress' ); ?>" hidden></progress>
	<?php
}
add_action( 'wp_body_open', 'industrypress_reading_progress' );

function industrypress_reader_toolbar() {
	if ( ! is_singular( 'post' ) || post_password_required() ) {
		return;
	}
	if ( industrypress_get_setting( 'reader_controls' ) ) {
		?>
		<div class="ip-reader" hidden>
			<button type="button" data-scale="-1" aria-label="<?php esc_attr_e( 'Smaller text', 'industrypress' ); ?>">A−</button>
			<button type="button" data-scale="0"><?php esc_html_e( 'Reset text', 'industrypress' ); ?></button>
			<button type="button" data-scale="1" aria-label="<?php esc_attr_e( 'Larger text', 'industrypress' ); ?>">A+</button>
			<button type="button" data-print><?php esc_html_e( 'Print', 'industrypress' ); ?></button>
		</div>
		<?php
	}
	if ( industrypress_get_setting( 'reader_contents' ) ) {
		?>
		<details class="ip-contents" hidden>
			<summary><?php esc_html_e( 'In this article', 'industrypress' ); ?></summary>
			<ol></ol>
		</details>
		<?php
	}
}
add_action( 'industrypress_before_entry_content', 'industrypress_reader_toolbar' );

function industrypress_inline_story( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || is_feed() || post_password_required() || ! industrypress_get_setting( 'reader_related' ) ) {
		return $content;
	}
	$parts = explode( '</p>', $content, 3 );
	if ( count( $parts ) < 3 || ! trim( wp_strip_all_tags( $parts[2] ) ) ) {
		return $content;
	}
	$matches = get_posts(
		array(
			'category__in' => wp_get_post_categories( get_the_ID() ),
			'exclude'      => array( get_the_ID() ),
			'has_password' => false,
			'numberposts'  => 1,
		)
	);
	if ( $matches ) {
		$parts[2] = sprintf(
			'<aside class="ip-inline-story"><strong>%s</strong> <a href="%s">%s</a></aside>',
			esc_html__( 'Read next', 'industrypress' ),
			esc_url( get_permalink( $matches[0] ) ),
			esc_html( get_the_title( $matches[0] ) )
		) . $parts[2];
	}
	return implode( '</p>', $parts );
}
add_filter( 'the_content', 'industrypress_inline_story', 19 );

function industrypress_adjacent_image( $html, $format, $link, $post ) {
	if ( $post && $html && is_singular( 'post' ) && industrypress_get_setting( 'reader_adjacent' ) ) {
		$thumb = get_the_post_thumbnail( $post, 'thumbnail', array( 'class' => 'ip-adjacent-thumb', 'alt' => '' ) );
		return str_replace( '<span class="ip-nav-direction">', $thumb . '<span class="ip-nav-direction">', $html );
	}
	return $html;
}
add_filter( 'previous_post_link', 'industrypress_adjacent_image', 10, 4 );
add_filter( 'next_post_link', 'industrypress_adjacent_image', 10, 4 );
