<?php
/**
 * Central settings schema registry.
 *
 * Every IndustryPress option is declared exactly once, in one of the
 * `inc/admin/*-settings.php` files, through the `industrypress_settings_sections`
 * filter. Defaults, sanitization, the dashboard UI, settings search, the
 * Customizer bridge and import/export are all derived from that declaration.
 *
 * Section shape:
 *   'section_id' => array(
 *       'title'       => string,
 *       'description' => string,
 *       'page'        => dashboard page slug the section is shown on,
 *       'option'      => option name the values are stored in (default INDUSTRYPRESS_OPTION),
 *       'priority'    => int, order within the page,
 *       'fields'      => array( field_key => field ),
 *   )
 *
 * Field shape (only `type` is required):
 *   type         text|textarea|html|code|url|number|select|radio|radio_image|checkbox|
 *                multicheck|color|media|category|font|typography|info|
 *                header_builder|homepage_builder|color_presets
 *   label        string
 *   description  string
 *   default      mixed
 *   choices      array value => label (select, radio, radio_image, multicheck)
 *   min/max/step number limits; `unit` is a display suffix
 *   show_if      array( other_field_key, value|array(values) ) client-side visibility
 *   customizer   bool, also expose the field in the Customizer for live preview
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'INDUSTRYPRESS_OPTION' ) ) {
	define( 'INDUSTRYPRESS_OPTION', 'industrypress_options' );
}

/**
 * Dashboard pages in navigation order.
 *
 * Pages without sections use a `render` callback. Pages with sections are
 * rendered by the generic settings page renderer.
 *
 * @return array
 */
function industrypress_admin_pages() {
	$pages = array(
		'dashboard'     => array(
			'title'  => __( 'Dashboard', 'industrypress' ),
			'icon'   => 'dashicons-dashboard',
			'render' => 'industrypress_render_overview_page',
		),
		'general'       => array(
			'title'       => __( 'General Settings', 'industrypress' ),
			'icon'        => 'dashicons-admin-generic',
			'description' => __( 'Global layout, width, spacing and site-wide behavior.', 'industrypress' ),
		),
		'header'        => array(
			'title'       => __( 'Header Builder', 'industrypress' ),
			'icon'        => 'dashicons-table-row-before',
			'description' => __( 'Arrange header elements, then configure the top bar, main header, sticky and mobile header.', 'industrypress' ),
		),
		'footer'        => array(
			'title'       => __( 'Footer Builder', 'industrypress' ),
			'icon'        => 'dashicons-table-row-after',
			'description' => __( 'Footer columns, widget areas, navigation, copyright and colors.', 'industrypress' ),
		),
		'homepage'      => array(
			'title'       => __( 'Homepage Builder', 'industrypress' ),
			'icon'        => 'dashicons-layout',
			'description' => __( 'Build the front page from reorderable news sections.', 'industrypress' ),
		),
		'layout'        => array(
			'title'       => __( 'Layout Settings', 'industrypress' ),
			'icon'        => 'dashicons-grid-view',
			'description' => __( 'Default article card style, grid columns and post information shown on cards.', 'industrypress' ),
		),
		'typography'    => array(
			'title'       => __( 'Typography', 'industrypress' ),
			'icon'        => 'dashicons-editor-textcolor',
			'description' => __( 'Font families, sizes and spacing for each text role, with tablet and mobile sizes.', 'industrypress' ),
		),
		'colors'        => array(
			'title'       => __( 'Colors & Styling', 'industrypress' ),
			'icon'        => 'dashicons-art',
			'description' => __( 'Color scheme, design tokens, buttons and links.', 'industrypress' ),
		),
		'blog'          => array(
			'title'       => __( 'Blog Settings', 'industrypress' ),
			'icon'        => 'dashicons-admin-post',
			'description' => __( 'The posts page: listing layout, sidebar, pagination and post information.', 'industrypress' ),
		),
		'single'        => array(
			'title'       => __( 'Single Post Settings', 'industrypress' ),
			'icon'        => 'dashicons-media-document',
			'description' => __( 'Article layout and the elements shown around article content.', 'industrypress' ),
		),
		'archive'       => array(
			'title'       => __( 'Archive Settings', 'industrypress' ),
			'icon'        => 'dashicons-category',
			'description' => __( 'Category, tag, author, date and search result pages.', 'industrypress' ),
		),
		'advertisement' => array(
			'title'       => __( 'Advertisement Manager', 'industrypress' ),
			'icon'        => 'dashicons-megaphone',
			'description' => __( 'Advertisement placements across the site.', 'industrypress' ),
			'render'      => 'industrypress_render_advertisement_placeholder',
		),
		'social'        => array(
			'title'       => __( 'Social Media', 'industrypress' ),
			'icon'        => 'dashicons-share',
			'description' => __( 'Social profile links and where they appear.', 'industrypress' ),
		),
		'performance'   => array(
			'title'       => __( 'Performance', 'industrypress' ),
			'icon'        => 'dashicons-performance',
			'description' => __( 'Optional features you can turn off to reduce work per page view.', 'industrypress' ),
		),
		'import'        => array(
			'title'  => __( 'Import / Export', 'industrypress' ),
			'icon'   => 'dashicons-migrate',
			'render' => 'industrypress_render_import_export_page',
		),
		'tools'         => array(
			'title'  => __( 'Tools', 'industrypress' ),
			'icon'   => 'dashicons-admin-tools',
			'render' => 'industrypress_render_tools_page',
		),
		'documentation' => array(
			'title'  => __( 'Documentation', 'industrypress' ),
			'icon'   => 'dashicons-book',
			'render' => 'industrypress_render_documentation_page',
		),
	);

	/**
	 * Filters the IndustryPress dashboard pages.
	 *
	 * @param array $pages Page slug => page definition.
	 */
	return apply_filters( 'industrypress_admin_pages', $pages );
}

/**
 * All registered settings sections, normalized.
 *
 * @return array
 */
function industrypress_settings_sections() {
	static $cache = null;

	if ( null !== $cache && did_action( 'init' ) ) {
		return $cache;
	}

	/**
	 * Filters the IndustryPress settings sections.
	 *
	 * The section files in inc/admin add their sections through this filter.
	 * A companion plugin may add sections stored in its own option by setting
	 * the section's `option` key.
	 *
	 * @param array $sections Section id => section definition.
	 */
	$sections   = apply_filters( 'industrypress_settings_sections', array() );
	$normalized = array();

	foreach ( (array) $sections as $id => $section ) {
		$section = wp_parse_args(
			$section,
			array(
				'title'       => '',
				'description' => '',
				'page'        => 'general',
				'option'      => INDUSTRYPRESS_OPTION,
				'priority'    => 10,
				'fields'      => array(),
			)
		);

		foreach ( $section['fields'] as $key => $field ) {
			$section['fields'][ $key ] = wp_parse_args(
				$field,
				array(
					'type'        => 'text',
					'label'       => '',
					'description' => '',
					'default'     => '',
				)
			);
		}

		$normalized[ sanitize_key( $id ) ] = $section;
	}

	uasort(
		$normalized,
		static function ( $a, $b ) {
			return (int) $a['priority'] - (int) $b['priority'];
		}
	);

	if ( did_action( 'init' ) ) {
		$cache = $normalized;
	}

	return $normalized;
}

/**
 * Sections shown on a dashboard page.
 *
 * @param string $page Page slug.
 * @return array
 */
function industrypress_get_page_sections( $page ) {
	$sections = array();
	foreach ( industrypress_settings_sections() as $id => $section ) {
		if ( $section['page'] === $page ) {
			$sections[ $id ] = $section;
		}
	}
	return $sections;
}

/**
 * Flat list of fields stored in an option, keyed by field key.
 *
 * Each field gains a `section` key naming the section it belongs to.
 *
 * @param string $option Option name.
 * @return array
 */
function industrypress_get_fields( $option = INDUSTRYPRESS_OPTION ) {
	$fields = array();
	foreach ( industrypress_settings_sections() as $section_id => $section ) {
		if ( $section['option'] !== $option ) {
			continue;
		}
		foreach ( $section['fields'] as $key => $field ) {
			if ( 'info' === $field['type'] || 'color_presets' === $field['type'] ) {
				continue;
			}
			$field['section'] = $section_id;
			$fields[ $key ]   = $field;
		}
	}
	return $fields;
}

/**
 * Options that hold IndustryPress settings (the theme's own plus any added by
 * a companion plugin).
 *
 * @return string[]
 */
function industrypress_get_registered_options() {
	$options = array( INDUSTRYPRESS_OPTION );
	foreach ( industrypress_settings_sections() as $section ) {
		$options[] = $section['option'];
	}
	return array_values( array_unique( $options ) );
}

/**
 * Searchable index of every field, used by the dashboard settings search.
 *
 * @return array[]
 */
function industrypress_get_search_index() {
	$pages = industrypress_admin_pages();
	$index = array();

	foreach ( $pages as $slug => $page ) {
		$index[] = array(
			'label'   => $page['title'],
			'context' => __( 'Page', 'industrypress' ),
			'url'     => industrypress_admin_url( $slug ),
		);
	}

	foreach ( industrypress_settings_sections() as $section ) {
		if ( ! isset( $pages[ $section['page'] ] ) ) {
			continue;
		}
		foreach ( $section['fields'] as $key => $field ) {
			if ( '' === $field['label'] ) {
				continue;
			}
			$index[] = array(
				'label'   => wp_strip_all_tags( $field['label'] ),
				'context' => $pages[ $section['page'] ]['title'] . ' › ' . $section['title'],
				'url'     => industrypress_admin_url( $section['page'] ) . '#ip-field-' . $key,
				'terms'   => wp_strip_all_tags( $field['description'] ),
			);
		}
	}

	return $index;
}

/**
 * URL of a dashboard page.
 *
 * @param string $page Page slug.
 * @param array  $args Extra query arguments.
 * @return string
 */
function industrypress_admin_url( $page = 'dashboard', $args = array() ) {
	$args = array_merge(
		array(
			'page' => 'industrypress',
			'tab'  => $page,
		),
		$args
	);
	if ( 'dashboard' === $page ) {
		unset( $args['tab'] );
	}
	return add_query_arg( $args, admin_url( 'themes.php' ) );
}

/**
 * Reusable choice lists.
 *
 * @param string $set Choice set name.
 * @return array
 */
function industrypress_choices( $set ) {
	switch ( $set ) {
		case 'sidebar':
			return array(
				'right' => __( 'Right', 'industrypress' ),
				'left'  => __( 'Left', 'industrypress' ),
				'none'  => __( 'No sidebar', 'industrypress' ),
			);
		case 'sidebar_default':
			return array(
				'default' => __( 'Use general setting', 'industrypress' ),
				'right'   => __( 'Right', 'industrypress' ),
				'left'    => __( 'Left', 'industrypress' ),
				'none'    => __( 'No sidebar', 'industrypress' ),
			);
		case 'card_style':
			return array(
				'standard'   => __( 'Standard card', 'industrypress' ),
				'horizontal' => __( 'Horizontal card', 'industrypress' ),
				'vertical'   => __( 'Vertical card', 'industrypress' ),
				'overlay'    => __( 'Overlay card', 'industrypress' ),
				'featured'   => __( 'Featured card', 'industrypress' ),
				'list'       => __( 'Compact list', 'industrypress' ),
				'grid'       => __( 'Grid card', 'industrypress' ),
			);
		case 'columns':
			return array(
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
			);
		case 'pagination':
			return array(
				'numbered'  => __( 'Numbered', 'industrypress' ),
				'prev_next' => __( 'Older / newer links', 'industrypress' ),
				'load_more' => __( 'Load more button', 'industrypress' ),
				'infinite'  => __( 'Infinite scroll with manual fallback', 'industrypress' ),
			);
		case 'image_ratio':
			return array(
				'16-10'    => '16:10',
				'16-9'     => '16:9',
				'4-3'      => '4:3',
				'1-1'      => '1:1',
				'original' => __( 'Original', 'industrypress' ),
			);
		case 'meta':
			return array(
				'image'     => __( 'Featured image', 'industrypress' ),
				'category'  => __( 'Category', 'industrypress' ),
				'author'    => __( 'Author', 'industrypress' ),
				'date'      => __( 'Published date', 'industrypress' ),
				'modified'  => __( 'Modified date', 'industrypress' ),
				'comments'  => __( 'Comment count', 'industrypress' ),
				'excerpt'   => __( 'Excerpt', 'industrypress' ),
				'read_more' => __( 'Read more link', 'industrypress' ),
			);
	}
	return array();
}
