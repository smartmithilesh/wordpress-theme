<?php
/**
 * Layout resolution: sidebars, body classes, main query and excerpts.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a stored setting without loading the schema.
 *
 * For hooks that run before `init`, when translated schema labels must not
 * be built yet. Returns the default when the setting was never saved.
 *
 * @param string $key     Field key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function industrypress_get_raw_setting( $key, $default ) {
	$stored = get_option( INDUSTRYPRESS_OPTION, array() );
	return is_array( $stored ) && array_key_exists( $key, $stored ) ? $stored[ $key ] : $default;
}

/**
 * Whether the current view uses the homepage builder.
 *
 * @return bool
 */
function industrypress_is_homepage_builder() {
	return is_front_page() && ! is_paged() && industrypress_get_setting( 'homepage_builder_enabled' );
}

/**
 * Article layout for the current post: per-post override, then the setting.
 *
 * @param int|null $post_id Post ID.
 * @return string standard|centered|hero
 */
function industrypress_get_article_layout( $post_id = null ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$override = $post_id && 'post' === get_post_type( $post_id ) ? get_post_meta( $post_id, '_industrypress_layout', true ) : '';
	$layouts  = industrypress_article_layout_choices();
	if ( $override && isset( $layouts[ $override ] ) ) {
		return $override;
	}
	$layout = industrypress_get_setting( 'article_layout' );
	return isset( $layouts[ $layout ] ) ? $layout : 'standard';
}

/**
 * Sidebar position for the current view.
 *
 * @return string left|right|none
 */
function industrypress_get_sidebar_position() {
	static $position = null;
	if ( null !== $position ) {
		return $position;
	}

	$s        = industrypress_get_settings();
	$specific = 'default';

	if ( is_404() || industrypress_is_homepage_builder() || is_page_template( 'page-full-width.php' ) ) {
		$specific = 'none';
	} elseif ( is_singular( 'post' ) ) {
		$override = get_post_meta( get_queried_object_id(), '_industrypress_sidebar', true );
		$specific = $override && 'default' !== $override ? $override : $s['single_sidebar'];
	} elseif ( is_home() ) {
		$specific = $s['blog_sidebar'];
	} elseif ( is_archive() || is_search() ) {
		$specific = $s['archive_sidebar'];
	}

	$resolved = 'default' === $specific ? $s['sidebar_position'] : $specific;
	if ( ! in_array( $resolved, array( 'left', 'right', 'none' ), true ) ) {
		$resolved = 'right';
	}

	/**
	 * Filters whether the sidebar has anything to show. The IndustryPress
	 * Toolkit uses this to show a sidebar that only holds an advertisement.
	 *
	 * @param bool $has_content Whether the Main Sidebar has widgets.
	 */
	if ( 'none' !== $resolved && ! apply_filters( 'industrypress_has_sidebar_content', is_active_sidebar( 'sidebar-1' ) ) ) {
		$resolved = 'none';
	}

	if ( did_action( 'wp' ) ) {
		$position = $resolved;
	}
	return $resolved;
}

/**
 * Classes for the content + sidebar wrapper.
 *
 * @return string
 */
function industrypress_layout_classes() {
	$position = industrypress_get_sidebar_position();
	return 'site-width content-layout ' . ( 'none' === $position ? 'no-sidebar' : 'has-sidebar sidebar-' . $position );
}

/**
 * Body classes from settings.
 *
 * @param array $classes Classes.
 * @return array
 */
function industrypress_body_classes( $classes ) {
	$s = industrypress_get_settings();

	$classes[] = 'ip-layout-' . ( 'boxed' === $s['site_layout'] ? 'boxed' : 'full' );
	$classes[] = 'ip-stack-' . ( 'mobile' === $s['responsive_layout'] ? 'mobile' : 'tablet' );
	$classes[] = 'ip-mobile-header-' . sanitize_html_class( $s['mobile_header_layout'] );
	$classes[] = 'ip-links-' . sanitize_html_class( $s['link_underline'] );
	$classes[] = 'ip-buttons-' . sanitize_html_class( $s['button_style'] );
	$classes[] = 'ip-category-' . sanitize_html_class( $s['category_style'] );

	if ( 'none' === industrypress_get_sidebar_position() ) {
		$classes[] = 'industrypress-no-sidebar';
	}
	if ( is_singular() && ! is_front_page() ) {
		$classes[] = 'industrypress-singular';
	}
	if ( is_singular( 'post' ) ) {
		$classes[] = 'ip-single-' . industrypress_get_article_layout( get_queried_object_id() );
	}
	if ( ! $s['animations_enabled'] ) {
		$classes[] = 'ip-no-animations';
	}
	if ( $s['sticky_sidebar'] ) {
		$classes[] = 'ip-sticky-sidebar';
	}
	if ( 'off' !== $s['header_sticky'] ) {
		$classes[] = 'ip-sticky-' . sanitize_html_class( $s['header_sticky'] );
	}
	if ( ! $s['mobile_hamburger'] ) {
		$classes[] = 'ip-no-hamburger';
	}

	return $classes;
}
add_filter( 'body_class', 'industrypress_body_classes' );

/**
 * Apply posts-per-page settings to the main blog and archive queries.
 *
 * @param WP_Query $query Query.
 */
function industrypress_main_query_settings( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() ) {
		$per_page = absint( industrypress_get_setting( 'blog_posts_per_page' ) );
	} elseif ( $query->is_archive() || $query->is_search() ) {
		$per_page = absint( industrypress_get_setting( 'archive_posts_per_page' ) );
	} else {
		return;
	}
	if ( $per_page ) {
		$query->set( 'posts_per_page', $per_page );
	}
}
add_action( 'pre_get_posts', 'industrypress_main_query_settings' );

/**
 * Excerpt length setting.
 *
 * @return int
 */
function industrypress_excerpt_length() {
	return absint( industrypress_get_setting( 'excerpt_length', 26 ) );
}
add_filter( 'excerpt_length', 'industrypress_excerpt_length', 20 );

/**
 * Plain ellipsis after automatic excerpts.
 *
 * @return string
 */
function industrypress_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'industrypress_excerpt_more' );

/**
 * Set $content_width from the settings once they can be read.
 */
function industrypress_apply_content_width() {
	$GLOBALS['content_width'] = absint( industrypress_get_setting( 'content_width', 820 ) );
}
add_action( 'template_redirect', 'industrypress_apply_content_width' );

/**
 * Remove "Category:" style prefixes when the setting is off.
 *
 * @param string $prefix Prefix.
 * @return string
 */
function industrypress_archive_title_prefix( $prefix ) {
	return industrypress_get_setting( 'archive_title_prefix' ) ? $prefix : '';
}
add_filter( 'get_the_archive_title_prefix', 'industrypress_archive_title_prefix' );

/**
 * Load block styles separately when enabled in Performance.
 *
 * Runs before `init`, so it reads the stored value directly.
 *
 * @param bool $load Whether to load separately.
 * @return bool
 */
function industrypress_separate_block_assets( $load ) {
	return industrypress_get_raw_setting( 'perf_separate_block_assets', false ) ? true : $load;
}
add_filter( 'should_load_separate_core_block_assets', 'industrypress_separate_block_assets' );

/**
 * Fallback for menu locations with no menu: top-level categories.
 *
 * @param array $args wp_nav_menu() arguments.
 * @return string|void
 */
function industrypress_fallback_menu( $args ) {
	$items = wp_list_categories(
		array(
			'echo'     => false,
			'title_li' => '',
			'depth'    => 1,
			'number'   => 8,
			'orderby'  => 'count',
			'order'    => 'DESC',
		)
	);
	if ( ! $items || false !== strpos( $items, 'cat-item-none' ) ) {
		return '';
	}
	$html = sprintf(
		'<ul id="%1$s" class="%2$s">%3$s</ul>',
		esc_attr( $args['menu_id'] ),
		esc_attr( $args['menu_class'] ),
		$items
	);
	if ( ! empty( $args['echo'] ) ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_list_categories() escapes its output.
		return;
	}
	return $html;
}
