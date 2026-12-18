<?php
/**
 * Homepage Builder: section types, defaults, sanitization and builder field.
 *
 * Sections are stored in order in the `homepage_sections` setting and rendered
 * by front-page.php through inc/frontend/homepage.php.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Homepage section types.
 *
 * `query` types load posts. `defaults` are applied when a section of that type
 * is added.
 *
 * @return array type => array( label, description, query, defaults )
 */
function industrypress_homepage_section_types() {
	$types = array(
		'breaking'       => array(
			'label'       => __( 'Breaking News', 'industrypress' ),
			'description' => __( 'A bar of the newest headlines.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => __( 'Breaking', 'industrypress' ),
				'layout' => 'ticker',
				'count'  => 5,
			),
		),
		'featured'       => array(
			'label'       => __( 'Featured News', 'industrypress' ),
			'description' => __( 'A lead-story layout. Without a category or tag, sticky posts come first.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => __( 'Top Stories', 'industrypress' ),
				'layout' => 'hero',
				'count'  => 5,
			),
		),
		'hero'           => array(
			'label'       => __( 'Hero Section', 'industrypress' ),
			'description' => __( 'Large image-led mosaic of top stories.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => '',
				'layout' => 'mosaic',
				'count'  => 5,
			),
		),
		'latest'         => array(
			'label'       => __( 'Latest News', 'industrypress' ),
			'description' => __( 'The newest posts.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => __( 'Latest News', 'industrypress' ),
				'layout' => 'grid',
				'count'  => 6,
			),
		),
		'category'       => array(
			'label'       => __( 'Category News', 'industrypress' ),
			'description' => __( 'Posts from one category, with a link to the category.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => __( 'Category News', 'industrypress' ),
				'layout' => 'grid',
				'count'  => 4,
			),
		),
		'trending'       => array(
			'label'       => __( 'Trending News', 'industrypress' ),
			'description' => __( 'Most-discussed recent posts: ranked by comment count within the last few days.', 'industrypress' ),
			'query'       => true,
			'expensive'   => true,
			'defaults'    => array(
				'title'  => __( 'Trending', 'industrypress' ),
				'layout' => 'compact',
				'count'  => 5,
				'days'   => 7,
			),
		),
		'popular'        => array(
			'label'       => __( 'Popular Posts', 'industrypress' ),
			'description' => __( 'All-time most-discussed posts, ranked by comment count. The theme does not track page views.', 'industrypress' ),
			'query'       => true,
			'expensive'   => true,
			'defaults'    => array(
				'title'  => __( 'Popular', 'industrypress' ),
				'layout' => 'list',
				'count'  => 4,
			),
		),
		'most_commented' => array(
			'label'       => __( 'Most Commented', 'industrypress' ),
			'description' => __( 'Posts with the most comments, showing the count.', 'industrypress' ),
			'query'       => true,
			'expensive'   => true,
			'defaults'    => array(
				'title'  => __( 'Most Commented', 'industrypress' ),
				'layout' => 'compact',
				'count'  => 5,
			),
		),
		'editors'        => array(
			'label'       => __( "Editor's Picks", 'industrypress' ),
			'description' => __( 'Posts tagged with the tag below (editors-pick by default).', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => __( "Editor's Picks", 'industrypress' ),
				'layout' => 'grid',
				'count'  => 4,
				'tag'    => 'editors-pick',
			),
		),
		'gallery' => array(
			'label'       => __( 'Photo galleries', 'industrypress' ),
			'description' => __( 'Posts with the Gallery format.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array( 'title' => __( 'Photo galleries', 'industrypress' ), 'layout' => 'slider', 'count' => 5 ),
		),
		'video'          => array(
			'label'       => __( 'Video News', 'industrypress' ),
			'description' => __( 'Posts using the Video post format.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'      => __( 'Video', 'industrypress' ),
				'layout'     => 'grid',
				'count'      => 3,
				'card_style' => 'overlay',
			),
		),
		'sponsored'      => array(
			'label'       => __( 'Sponsored Articles', 'industrypress' ),
			'description' => __( 'Posts tagged with the tag below (sponsored by default), labelled as sponsored.', 'industrypress' ),
			'query'       => true,
			'defaults'    => array(
				'title'  => __( 'Sponsored', 'industrypress' ),
				'layout' => 'grid',
				'count'  => 3,
				'tag'    => 'sponsored',
			),
		),
		'advertisement'  => array(
			'label'       => __( 'Advertisement', 'industrypress' ),
			'description' => __( 'An advertisement block: your HTML (for example a linked banner image) and the "homepage section" placement of the Advertisement Manager.', 'industrypress' ),
			'query'       => false,
			'defaults'    => array(
				'title'  => '',
				'layout' => 'grid',
			),
		),
		'custom_html'    => array(
			'label'       => __( 'Custom HTML Section', 'industrypress' ),
			'description' => __( 'Your own HTML. Scripts are removed; use blocks or widgets for embeds.', 'industrypress' ),
			'query'       => false,
			'defaults'    => array(
				'title'  => '',
				'layout' => 'grid',
			),
		),
	);

	/**
	 * Filters homepage section types. Custom types are rendered with the
	 * `industrypress_homepage_section_{type}` action.
	 *
	 * @param array $types Section types.
	 */
	return apply_filters( 'industrypress_homepage_section_types', $types );
}

/**
 * Homepage section layouts.
 *
 * @return array
 */
function industrypress_homepage_layouts() {
	return array(
		'grid'    => __( 'Grid', 'industrypress' ),
		'list'    => __( 'List', 'industrypress' ),
		'hero'    => __( 'Lead story + side list', 'industrypress' ),
		'mosaic'  => __( 'Mosaic (one large, four small)', 'industrypress' ),
		'compact' => __( 'Numbered compact list', 'industrypress' ),
		'ticker'  => __( 'Headline ticker', 'industrypress' ),
		'slider'  => __( 'Featured carousel', 'industrypress' ),
		'masonry' => __( 'Masonry', 'industrypress' ),
	);
}

/**
 * Post ordering choices.
 *
 * @return array
 */
function industrypress_homepage_orders() {
	return array(
		'date'          => __( 'Newest first', 'industrypress' ),
		'date_asc'      => __( 'Oldest first', 'industrypress' ),
		'modified'      => __( 'Recently updated', 'industrypress' ),
		'comment_count' => __( 'Most comments', 'industrypress' ),
		'title'         => __( 'Title A–Z', 'industrypress' ),
		'rand'          => __( 'Random', 'industrypress' ),
	);
}

/**
 * Blank section with every key at its base default.
 *
 * @param string $type Section type.
 * @return array
 */
function industrypress_homepage_section_base( $type = 'latest' ) {
	$types = industrypress_homepage_section_types();
	$base  = array(
		'id'           => '',
		'type'         => $type,
		'enabled'      => true,
		'title'        => '',
		'subtitle'     => '',
		'category'     => 0,
		'tag'          => '',
		'count'        => 6,
		'offset'       => 0,
		'order'        => 'date',
		'layout'       => 'grid',
		'card_style'   => 'default',
		'card_surface' => 'default',
		'image_size'   => 'default',
		'section_gap'  => '',
		'columns'      => 'default',
		'days'         => 7,
		'show_image'   => true,
		'show_excerpt' => true,
		'show_meta'    => true,
		'read_more'    => true,
		'html'         => '',
		'background'   => '',
		'text_color'   => '',
		'desktop'      => true,
		'mobile'       => true,
	);
	if ( isset( $types[ $type ]['defaults'] ) ) {
		$base = array_merge( $base, $types[ $type ]['defaults'] );
	}
	return $base;
}

/**
 * Sections used on a new site: the same front page IndustryPress 1.0 had.
 *
 * @return array
 */
function industrypress_homepage_default_sections() {
	$sections = array();
	foreach ( array( 'breaking', 'featured', 'latest' ) as $type ) {
		$section       = industrypress_homepage_section_base( $type );
		$section['id'] = 'default-' . $type;
		$sections[]    = $section;
	}
	return $sections;
}

/**
 * Sanitize the homepage sections list.
 *
 * @param mixed $sections Raw sections, keyed by section id or a list.
 * @return array
 */
function industrypress_sanitize_homepage_sections( $sections ) {
	if ( ! is_array( $sections ) ) {
		return array();
	}

	$types   = industrypress_homepage_section_types();
	$layouts = industrypress_homepage_layouts();
	$orders  = industrypress_homepage_orders();
	$styles  = industrypress_card_style_choices_with_default();
	$columns = industrypress_column_choices_with_default();
	$clean   = array();
	$ids     = array();

	foreach ( $sections as $key => $section ) {
		if ( ! is_array( $section ) || count( $clean ) >= 40 ) {
			continue;
		}

		$type = isset( $section['type'] ) && is_string( $section['type'] ) ? sanitize_key( $section['type'] ) : '';
		if ( ! isset( $types[ $type ] ) ) {
			continue;
		}

		$base = industrypress_homepage_section_base( $type );
		$id   = isset( $section['id'] ) && is_string( $section['id'] ) ? sanitize_key( $section['id'] ) : '';
		if ( '' === $id || isset( $ids[ $id ] ) ) {
			$id = 'section-' . substr( md5( $type . $key . count( $clean ) . wp_json_encode( $section ) ), 0, 8 );
		}
		$ids[ $id ] = true;

		$text  = static function ( $field ) use ( $section, $base ) {
			return isset( $section[ $field ] ) && is_scalar( $section[ $field ] ) ? sanitize_text_field( (string) $section[ $field ] ) : $base[ $field ];
		};
		$pick  = static function ( $field, $choices ) use ( $section, $base ) {
			$value = isset( $section[ $field ] ) && is_scalar( $section[ $field ] ) ? (string) $section[ $field ] : '';
			return array_key_exists( $value, $choices ) ? $value : $base[ $field ];
		};
		$flag  = static function ( $field ) use ( $section ) {
			return ! empty( $section[ $field ] ) && 'false' !== $section[ $field ];
		};
		$color = static function ( $field ) use ( $section ) {
			$value = isset( $section[ $field ] ) && is_string( $section[ $field ] ) ? sanitize_hex_color( $section[ $field ] ) : '';
			return $value ? $value : '';
		};

		$category = isset( $section['category'] ) ? absint( $section['category'] ) : 0;
		if ( $category && ! term_exists( $category, 'category' ) ) {
			$category = 0;
		}

		$clean[] = array(
			'id'           => $id,
			'type'         => $type,
			'enabled'      => $flag( 'enabled' ),
			'title'        => $text( 'title' ),
			'subtitle'     => $text( 'subtitle' ),
			'category'     => $category,
			'tag'          => isset( $section['tag'] ) && is_string( $section['tag'] ) ? sanitize_title( $section['tag'] ) : $base['tag'],
			'count'        => isset( $section['count'] ) ? min( 24, max( 1, absint( $section['count'] ) ) ) : $base['count'],
			'offset'       => isset( $section['offset'] ) ? min( 50, absint( $section['offset'] ) ) : 0,
			'order'        => $pick( 'order', $orders ),
			'layout'       => $pick( 'layout', $layouts ),
			'card_style'   => $pick( 'card_style', $styles ),
			'card_surface' => $pick( 'card_surface', industrypress_homepage_card_surfaces() ),
			'image_size'   => $pick( 'image_size', industrypress_homepage_image_sizes() ),
			'section_gap'  => isset( $section['section_gap'] ) && is_numeric( $section['section_gap'] ) ? max( 0, min( 160, (int) $section['section_gap'] ) ) : '',
			'columns'      => $pick( 'columns', $columns ),
			'days'         => isset( $section['days'] ) ? min( 365, max( 1, absint( $section['days'] ) ) ) : $base['days'],
			'show_image'   => $flag( 'show_image' ),
			'show_excerpt' => $flag( 'show_excerpt' ),
			'show_meta'    => $flag( 'show_meta' ),
			'read_more'    => $flag( 'read_more' ),
			'html'         => isset( $section['html'] ) && is_string( $section['html'] ) ? wp_kses_post( $section['html'] ) : '',
			'background'   => $color( 'background' ),
			'text_color'   => $color( 'text_color' ),
			'desktop'      => $flag( 'desktop' ),
			'mobile'       => $flag( 'mobile' ),
		);
	}

	return $clean;
}

/**
 * Register the Homepage Builder sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_homepage_settings_sections( $sections ) {
	$sections['homepage_builder'] = array(
		'title'       => __( 'Homepage sections', 'industrypress' ),
		'description' => __( 'Sections appear on the front page in this order. Drag the handle (or use the arrow buttons) to reorder, and expand a section to edit it.', 'industrypress' ),
		'page'        => 'homepage',
		'priority'    => 10,
		'fields'      => array(
			'homepage_sections' => array(
				'type'    => 'homepage_builder',
				'label'   => __( 'Sections', 'industrypress' ),
				'default' => industrypress_homepage_default_sections(),
			),
		),
	);

	$sections['homepage_options'] = array(
		'title'    => __( 'Homepage options', 'industrypress' ),
		'page'     => 'homepage',
		'priority' => 20,
		'fields'   => array(
			'homepage_builder_enabled' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Use the homepage builder', 'industrypress' ),
				'description' => __( 'When off, the front page shows what Settings › Reading selects: your latest posts or a static page.', 'industrypress' ),
				'default'     => true,
				'customizer'  => true,
			),
			'homepage_unique_posts'    => array(
				'type'        => 'checkbox',
				'label'       => __( 'Do not repeat posts', 'industrypress' ),
				'description' => __( 'Skip posts already shown in an earlier section. Headline tickers are not counted.', 'industrypress' ),
				'default'     => true,
			),
			'homepage_page_content'    => array(
				'type'        => 'select',
				'label'       => __( 'Static front page content', 'industrypress' ),
				'description' => __( 'When Settings › Reading uses a static page as the homepage, its own content can appear with the sections.', 'industrypress' ),
				'default'     => 'hide',
				'choices'     => array(
					'hide'   => __( 'Do not show', 'industrypress' ),
					'before' => __( 'Before the sections', 'industrypress' ),
					'after'  => __( 'After the sections', 'industrypress' ),
				),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_homepage_settings_sections' );

/**
 * Render the homepage builder control.
 *
 * Rows are posted as `{name}[{section id}][{field}]`. PHP keeps them in the
 * order they appear in the form, which is the order shown after dragging.
 *
 * @param string $name     Input name.
 * @param array  $sections Current sections.
 */
function industrypress_render_homepage_builder_field( $name, $sections ) {
	$sections = industrypress_sanitize_homepage_sections( $sections );
	$types    = industrypress_homepage_section_types();
	?>
	<div class="ip-hpb" data-ip-homepage-builder data-name="<?php echo esc_attr( $name ); ?>">
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>[_present]" value="1">
		<div class="ip-hpb-toolbar">
			<label for="ip-hpb-new-type"><?php esc_html_e( 'Add a section:', 'industrypress' ); ?></label>
			<select id="ip-hpb-new-type" data-ip-hpb-type>
				<?php foreach ( $types as $type => $definition ) : ?>
					<option value="<?php echo esc_attr( $type ); ?>" data-description="<?php echo esc_attr( $definition['description'] ); ?>"><?php echo esc_html( $definition['label'] ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="button" class="button" data-ip-hpb-add><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e( 'Add section', 'industrypress' ); ?></button>
			<span class="ip-hpb-toolbar-spacer"></span>
			<button type="button" class="button-link" data-ip-hpb-expand="1"><?php esc_html_e( 'Expand all', 'industrypress' ); ?></button>
			<button type="button" class="button-link" data-ip-hpb-expand="0"><?php esc_html_e( 'Collapse all', 'industrypress' ); ?></button>
		</div>
		<ol class="ip-hpb-list" data-ip-hpb-list>
			<?php
			foreach ( $sections as $section ) {
				industrypress_render_homepage_section_row( $name, $section );
			}
			?>
		</ol>
		<p class="ip-hpb-empty" data-ip-hpb-empty<?php echo $sections ? ' hidden' : ''; ?>><?php esc_html_e( 'No sections yet. Add one above.', 'industrypress' ); ?></p>
		<template data-ip-hpb-template>
			<?php industrypress_render_homepage_section_row( $name, array_merge( industrypress_homepage_section_base( 'latest' ), array( 'id' => '__ID__' ) ), true ); ?>
		</template>
		<script type="application/json" data-ip-hpb-defaults><?php echo wp_json_encode( array_map( 'industrypress_homepage_section_base', array_combine( array_keys( $types ), array_keys( $types ) ) ) ); ?></script>
	</div>
	<?php
}

/**
 * Render one homepage section row.
 *
 * @param string $name     Base input name.
 * @param array  $section  Section values.
 * @param bool   $is_new   Whether this is the template for new rows.
 */
function industrypress_render_homepage_section_row( $name, $section, $is_new = false ) {
	$types      = industrypress_homepage_section_types();
	$type       = $section['type'];
	$section    = wp_parse_args( $section, industrypress_homepage_section_base( $type ) );
	$base       = $name . '[' . $section['id'] . ']';
	$uid        = 'ip-hps-' . $section['id'];
	$queried    = array_keys(
		array_filter(
			$types,
			static function ( $definition ) {
				return ! empty( $definition['query'] );
			}
		)
	);
	$html_types = array( 'advertisement', 'custom_html' );

	$label = isset( $types[ $type ] ) ? $types[ $type ]['label'] : $type;
	?>
	<li class="ip-hps<?php echo $section['enabled'] ? '' : ' is-disabled'; ?><?php echo $is_new ? ' is-open' : ''; ?>" data-ip-hps data-type="<?php echo esc_attr( $type ); ?>">
		<div class="ip-hps-head">
			<span class="ip-hps-handle dashicons dashicons-move" aria-hidden="true" title="<?php esc_attr_e( 'Drag to reorder', 'industrypress' ); ?>"></span>
			<span class="ip-hps-type" data-ip-hps-type-label><?php echo esc_html( $label ); ?></span>
			<strong class="ip-hps-title" data-ip-hps-title><?php echo esc_html( '' !== $section['title'] ? $section['title'] : __( '(no title)', 'industrypress' ) ); ?></strong>
			<span class="ip-hps-actions">
				<label class="ip-toggle ip-toggle-small" title="<?php esc_attr_e( 'Enable / disable', 'industrypress' ); ?>">
					<input type="checkbox" name="<?php echo esc_attr( $base ); ?>[enabled]" value="1" <?php checked( $section['enabled'] ); ?> data-ip-hps-enabled>
					<span aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Enabled', 'industrypress' ); ?></span>
				</label>
				<button type="button" class="ip-icon-button" data-ip-hps-move="-1"><span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Move up', 'industrypress' ); ?></span></button>
				<button type="button" class="ip-icon-button" data-ip-hps-move="1"><span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Move down', 'industrypress' ); ?></span></button>
				<button type="button" class="ip-icon-button" data-ip-hps-duplicate><span class="dashicons dashicons-admin-page" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Duplicate', 'industrypress' ); ?></span></button>
				<button type="button" class="ip-icon-button ip-icon-button-danger" data-ip-hps-remove><span class="dashicons dashicons-trash" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'industrypress' ); ?></span></button>
				<button type="button" class="ip-icon-button" data-ip-hps-toggle aria-expanded="<?php echo $is_new ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $uid ); ?>"><span class="dashicons dashicons-arrow-down" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Edit section', 'industrypress' ); ?></span></button>
			</span>
		</div>
		<div class="ip-hps-body" id="<?php echo esc_attr( $uid ); ?>">
			<input type="hidden" name="<?php echo esc_attr( $base ); ?>[id]" value="<?php echo esc_attr( $section['id'] ); ?>">
			<input type="hidden" name="<?php echo esc_attr( $base ); ?>[type]" value="<?php echo esc_attr( $type ); ?>" data-ip-hps-type>
			<p class="ip-hps-description description" data-ip-hps-description><?php echo esc_html( isset( $types[ $type ] ) ? $types[ $type ]['description'] : '' ); ?></p>
			<div class="ip-hps-grid">
				<?php
				industrypress_hps_text( $base, 'title', __( 'Section title', 'industrypress' ), $section, array( 'data-ip-hps-title-input' => '1' ) );
				industrypress_hps_text( $base, 'subtitle', __( 'Section subtitle', 'industrypress' ), $section );
				?>
				<p class="ip-hps-field" data-types="<?php echo esc_attr( implode( ' ', $queried ) ); ?>">
					<label for="<?php echo esc_attr( $uid . '-category' ); ?>"><?php esc_html_e( 'Category', 'industrypress' ); ?></label>
					<?php
					wp_dropdown_categories(
						array(
							'name'              => $base . '[category]',
							'id'                => $uid . '-category',
							'selected'          => $section['category'],
							'show_option_none'  => __( 'All categories', 'industrypress' ),
							'option_none_value' => '0',
							'hide_empty'        => false,
							'hierarchical'      => true,
							'orderby'           => 'name',
						)
					);
					?>
				</p>
				<?php
				industrypress_hps_text( $base, 'tag', __( 'Tag slug (optional)', 'industrypress' ), $section, array( 'data-types' => implode( ' ', $queried ) ) );
				industrypress_hps_number( $base, 'count', __( 'Number of posts', 'industrypress' ), $section, 1, 24, $queried );
				industrypress_hps_number( $base, 'offset', __( 'Skip first posts', 'industrypress' ), $section, 0, 50, $queried );
				industrypress_hps_number( $base, 'days', __( 'Look back (days)', 'industrypress' ), $section, 1, 365, array( 'trending' ) );
				industrypress_hps_select( $base, 'order', __( 'Post ordering', 'industrypress' ), $section, industrypress_homepage_orders(), array_diff( $queried, array( 'trending', 'popular', 'most_commented' ) ) );
				industrypress_hps_select( $base, 'layout', __( 'Layout', 'industrypress' ), $section, industrypress_homepage_layouts(), $queried );
				industrypress_hps_select( $base, 'card_style', __( 'Card style', 'industrypress' ), $section, industrypress_card_style_choices_with_default(), $queried );
				industrypress_hps_select( $base, 'card_surface', __( 'Card appearance', 'industrypress' ), $section, industrypress_homepage_card_surfaces(), $queried );
				industrypress_hps_select( $base, 'image_size', __( 'Featured image size', 'industrypress' ), $section, industrypress_homepage_image_sizes(), $queried );
				industrypress_hps_number( $base, 'section_gap', __( 'Space above section (px, blank for default)', 'industrypress' ), $section, 0, 160, array_keys( $types ) );
				industrypress_hps_select( $base, 'columns', __( 'Columns', 'industrypress' ), $section, industrypress_column_choices_with_default(), $queried );
				?>
				<fieldset class="ip-hps-field ip-hps-checks" data-types="<?php echo esc_attr( implode( ' ', $queried ) ); ?>">
					<legend><?php esc_html_e( 'Display', 'industrypress' ); ?></legend>
					<?php
					industrypress_hps_check( $base, 'show_image', __( 'Featured image', 'industrypress' ), $section );
					industrypress_hps_check( $base, 'show_excerpt', __( 'Excerpt', 'industrypress' ), $section );
					industrypress_hps_check( $base, 'show_meta', __( 'Date & author', 'industrypress' ), $section );
					industrypress_hps_check( $base, 'read_more', __( 'Read more / view all link', 'industrypress' ), $section );
					?>
				</fieldset>
				<p class="ip-hps-field ip-hps-wide" data-types="<?php echo esc_attr( implode( ' ', $html_types ) ); ?>">
					<label for="<?php echo esc_attr( $uid . '-html' ); ?>"><?php esc_html_e( 'HTML content', 'industrypress' ); ?></label>
					<textarea id="<?php echo esc_attr( $uid . '-html' ); ?>" name="<?php echo esc_attr( $base ); ?>[html]" rows="5" class="code"><?php echo esc_textarea( $section['html'] ); ?></textarea>
				</p>
				<?php
				industrypress_hps_color( $base, 'background', __( 'Background color', 'industrypress' ), $section );
				industrypress_hps_color( $base, 'text_color', __( 'Text color', 'industrypress' ), $section );
				?>
				<fieldset class="ip-hps-field ip-hps-checks">
					<legend><?php esc_html_e( 'Visibility', 'industrypress' ); ?></legend>
					<?php
					industrypress_hps_check( $base, 'desktop', __( 'Desktop & tablet', 'industrypress' ), $section );
					industrypress_hps_check( $base, 'mobile', __( 'Mobile', 'industrypress' ), $section );
					?>
				</fieldset>
			</div>
		</div>
	</li>
	<?php
}

/**
 * Homepage section text input.
 *
 * @param string $base    Base name.
 * @param string $key     Field key.
 * @param string $label   Label.
 * @param array  $section Section values.
 * @param array  $attrs   Extra attributes; `data-types` applies to the wrapper.
 */
function industrypress_hps_text( $base, $key, $label, $section, $attrs = array() ) {
	$id    = 'ip-hps-' . $section['id'] . '-' . $key;
	$types = isset( $attrs['data-types'] ) ? $attrs['data-types'] : '';
	unset( $attrs['data-types'] );
	?>
	<p class="ip-hps-field"<?php echo $types ? ' data-types="' . esc_attr( $types ) . '"' : ''; ?>>
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $base . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $section[ $key ] ); ?>"
			<?php
			foreach ( $attrs as $attr => $value ) {
				echo ' ' . esc_attr( $attr ) . '="' . esc_attr( $value ) . '"';
			}
			?>
		>
	</p>
	<?php
}

/**
 * Homepage section number input.
 *
 * @param string $base    Base name.
 * @param string $key     Field key.
 * @param string $label   Label.
 * @param array  $section Section values.
 * @param int    $min     Minimum.
 * @param int    $max     Maximum.
 * @param array  $types   Types the field applies to.
 */
function industrypress_hps_number( $base, $key, $label, $section, $min, $max, $types ) {
	$id = 'ip-hps-' . $section['id'] . '-' . $key;
	?>
	<p class="ip-hps-field" data-types="<?php echo esc_attr( implode( ' ', $types ) ); ?>">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="number" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $base . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $section[ $key ] ); ?>" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>">
	</p>
	<?php
}

/**
 * Homepage section select.
 *
 * @param string $base    Base name.
 * @param string $key     Field key.
 * @param string $label   Label.
 * @param array  $section Section values.
 * @param array  $choices Choices.
 * @param array  $types   Types the field applies to.
 */
function industrypress_hps_select( $base, $key, $label, $section, $choices, $types ) {
	$id = 'ip-hps-' . $section['id'] . '-' . $key;
	?>
	<p class="ip-hps-field" data-types="<?php echo esc_attr( implode( ' ', $types ) ); ?>">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $base . '[' . $key . ']' ); ?>" data-ip-hps-key="<?php echo esc_attr( $key ); ?>">
			<?php foreach ( $choices as $value => $choice_label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( (string) $section[ $key ], (string) $value ); ?>><?php echo esc_html( $choice_label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

/**
 * Homepage section checkbox.
 *
 * @param string $base    Base name.
 * @param string $key     Field key.
 * @param string $label   Label.
 * @param array  $section Section values.
 */
function industrypress_hps_check( $base, $key, $label, $section ) {
	?>
	<label class="ip-check"><input type="checkbox" name="<?php echo esc_attr( $base . '[' . $key . ']' ); ?>" value="1" data-ip-hps-key="<?php echo esc_attr( $key ); ?>" <?php checked( ! empty( $section[ $key ] ) ); ?>> <?php echo esc_html( $label ); ?></label>
	<?php
}

/**
 * Homepage section color input.
 *
 * @param string $base    Base name.
 * @param string $key     Field key.
 * @param string $label   Label.
 * @param array  $section Section values.
 */
function industrypress_hps_color( $base, $key, $label, $section ) {
	$id = 'ip-hps-' . $section['id'] . '-' . $key;
	?>
	<p class="ip-hps-field">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
		<input type="text" class="ip-color-input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $base . '[' . $key . ']' ); ?>" value="<?php echo esc_attr( $section[ $key ] ); ?>" data-default-color="">
	</p>
	<?php
}

/** Registered image sources for homepage cards. */
function industrypress_homepage_image_sizes() {
	return array(
		'default'                => __( 'Layout default', 'industrypress' ),
		'industrypress-card'     => __( 'Card (640×420)', 'industrypress' ),
		'industrypress-wide'     => __( 'Wide (960×620)', 'industrypress' ),
		'industrypress-portrait' => __( 'Portrait (720×920)', 'industrypress' ),
		'medium_large'           => __( 'Medium large', 'industrypress' ),
		'large'                  => __( 'Large', 'industrypress' ),
	);
}

/** Card treatments independent of the section's layout. */
function industrypress_homepage_card_surfaces() {
	return array(
		'default'  => __( 'Layout default', 'industrypress' ),
		'outlined' => __( 'Outlined', 'industrypress' ),
		'soft'     => __( 'Tinted background', 'industrypress' ),
	);
}
