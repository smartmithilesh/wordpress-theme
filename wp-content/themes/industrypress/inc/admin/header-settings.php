<?php
/**
 * Header Builder schema, element registry, presets and builder field.
 *
 * The visual builder places elements into three rows (top bar, main header,
 * navigation bar), each with left, center and right zones. Drag-and-drop uses
 * jQuery UI Sortable, which ships with WordPress, so no new dependency is added.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Header elements that can be placed in the builder.
 *
 * @return array id => array( label, icon, description )
 */
function industrypress_header_elements() {
	$elements = array(
		'logo'          => array(
			'label'       => __( 'Logo', 'industrypress' ),
			'icon'        => 'dashicons-format-image',
			'description' => __( 'Custom logo, site title and tagline.', 'industrypress' ),
		),
		'primary_nav'   => array(
			'label'       => __( 'Navigation', 'industrypress' ),
			'icon'        => 'dashicons-menu',
			'description' => __( 'The Primary Navigation menu.', 'industrypress' ),
		),
		'secondary_nav' => array(
			'label'       => __( 'Secondary navigation', 'industrypress' ),
			'icon'        => 'dashicons-menu-alt3',
			'description' => __( 'The Secondary Navigation menu, usually in the top bar.', 'industrypress' ),
		),
		'search'        => array(
			'label'       => __( 'Search', 'industrypress' ),
			'icon'        => 'dashicons-search',
			'description' => __( 'Search form or search icon.', 'industrypress' ),
		),
		'social'        => array(
			'label'       => __( 'Social icons', 'industrypress' ),
			'icon'        => 'dashicons-share',
			'description' => __( 'Profiles from Social Media settings.', 'industrypress' ),
		),
		'date'          => array(
			'label'       => __( 'Date', 'industrypress' ),
			'icon'        => 'dashicons-calendar-alt',
			'description' => __( "Today's date.", 'industrypress' ),
		),
		'html'          => array(
			'label'       => __( 'Custom HTML / text', 'industrypress' ),
			'icon'        => 'dashicons-editor-code',
			'description' => __( 'Content set in Element settings below.', 'industrypress' ),
		),
		'ad'            => array(
			'label'       => __( 'Advertisement', 'industrypress' ),
			'icon'        => 'dashicons-megaphone',
			'description' => __( 'Header Banner widget area and the header advertisement placement.', 'industrypress' ),
		),
		'spacer'        => array(
			'label'       => __( 'Spacer', 'industrypress' ),
			'icon'        => 'dashicons-image-flip-horizontal',
			'description' => __( 'Empty space of a set width.', 'industrypress' ),
		),
	);

	/**
	 * Filters the header builder elements. Each added element needs a matching
	 * `industrypress_header_element_{id}` action to render it.
	 *
	 * @param array $elements Element definitions.
	 */
	return apply_filters( 'industrypress_header_elements', $elements );
}

/**
 * Header builder rows.
 *
 * @return array
 */
function industrypress_header_rows() {
	return array(
		'top'    => __( 'Top bar', 'industrypress' ),
		'main'   => __( 'Main header', 'industrypress' ),
		'bottom' => __( 'Navigation bar', 'industrypress' ),
	);
}

/**
 * Zones inside each row.
 *
 * @return array
 */
function industrypress_header_zones() {
	return array(
		'left'   => __( 'Left', 'industrypress' ),
		'center' => __( 'Center', 'industrypress' ),
		'right'  => __( 'Right', 'industrypress' ),
	);
}

/**
 * Build a layout array from a compact description.
 *
 * @param array $map row => zone => element ids.
 * @return array
 */
function industrypress_header_layout_from_map( $map ) {
	$layout = array();
	foreach ( array_keys( industrypress_header_rows() ) as $row ) {
		foreach ( array_keys( industrypress_header_zones() ) as $zone ) {
			$layout[ $row ][ $zone ] = array();
			if ( empty( $map[ $row ][ $zone ] ) ) {
				continue;
			}
			foreach ( $map[ $row ][ $zone ] as $id ) {
				$layout[ $row ][ $zone ][] = array(
					'id'      => $id,
					'desktop' => true,
					'tablet'  => true,
					'mobile'  => true,
				);
			}
		}
	}
	return $layout;
}

/**
 * Header layout presets.
 *
 * @return array id => array( label, layout )
 */
function industrypress_header_presets() {
	$top = array(
		'left'  => array( 'date' ),
		'right' => array( 'secondary_nav', 'social' ),
	);

	return array(
		'classic'    => array(
			'label'  => __( 'Logo left, navigation below', 'industrypress' ),
			'layout' => industrypress_header_layout_from_map(
				array(
					'top'    => $top,
					'main'   => array(
						'left'  => array( 'logo' ),
						'right' => array( 'search' ),
					),
					'bottom' => array( 'left' => array( 'primary_nav' ) ),
				)
			),
		),
		'centered'   => array(
			'label'  => __( 'Centered header', 'industrypress' ),
			'layout' => industrypress_header_layout_from_map(
				array(
					'top'    => $top,
					'main'   => array( 'center' => array( 'logo' ) ),
					'bottom' => array(
						'center' => array( 'primary_nav' ),
						'right'  => array( 'search' ),
					),
				)
			),
		),
		'logo_right' => array(
			'label'  => __( 'Logo right', 'industrypress' ),
			'layout' => industrypress_header_layout_from_map(
				array(
					'top'    => $top,
					'main'   => array(
						'left'  => array( 'search' ),
						'right' => array( 'logo' ),
					),
					'bottom' => array( 'right' => array( 'primary_nav' ) ),
				)
			),
		),
		'inline'     => array(
			'label'  => __( 'Navigation beside logo', 'industrypress' ),
			'layout' => industrypress_header_layout_from_map(
				array(
					'top'  => $top,
					'main' => array(
						'left'   => array( 'logo' ),
						'center' => array( 'primary_nav' ),
						'right'  => array( 'search' ),
					),
				)
			),
		),
		'compact'    => array(
			'label'  => __( 'Compact (single row)', 'industrypress' ),
			'layout' => industrypress_header_layout_from_map(
				array(
					'main' => array(
						'left'  => array( 'logo', 'primary_nav' ),
						'right' => array( 'social', 'search' ),
					),
				)
			),
		),
		'banner'     => array(
			'label'  => __( 'Logo with banner', 'industrypress' ),
			'layout' => industrypress_header_layout_from_map(
				array(
					'top'    => $top,
					'main'   => array(
						'left'  => array( 'logo' ),
						'right' => array( 'ad' ),
					),
					'bottom' => array(
						'left'  => array( 'primary_nav' ),
						'right' => array( 'search' ),
					),
				)
			),
		),
	);
}

/**
 * Sanitize a header builder layout.
 *
 * Accepts the array shape or the JSON string the builder UI posts. Unknown
 * rows, zones and elements are dropped and each element is used at most once.
 *
 * @param mixed $value   Raw value.
 * @param array $default Default layout.
 * @return array
 */
function industrypress_sanitize_header_builder( $value, $default ) {
	if ( is_string( $value ) ) {
		$value = json_decode( $value, true );
	}
	if ( ! is_array( $value ) ) {
		return $default;
	}

	$elements = industrypress_header_elements();
	$used     = array();
	$clean    = array();

	foreach ( array_keys( industrypress_header_rows() ) as $row ) {
		foreach ( array_keys( industrypress_header_zones() ) as $zone ) {
			$clean[ $row ][ $zone ] = array();
			if ( empty( $value[ $row ][ $zone ] ) || ! is_array( $value[ $row ][ $zone ] ) ) {
				continue;
			}
			foreach ( $value[ $row ][ $zone ] as $item ) {
				$id = is_array( $item ) && isset( $item['id'] ) && is_string( $item['id'] ) ? sanitize_key( $item['id'] ) : '';
				if ( ! isset( $elements[ $id ] ) || isset( $used[ $id ] ) ) {
					continue;
				}
				$used[ $id ]              = true;
				$clean[ $row ][ $zone ][] = array(
					'id'      => $id,
					'desktop' => ! isset( $item['desktop'] ) || ! empty( $item['desktop'] ),
					'tablet'  => ! isset( $item['tablet'] ) || ! empty( $item['tablet'] ),
					'mobile'  => ! isset( $item['mobile'] ) || ! empty( $item['mobile'] ),
				);
			}
		}
	}

	return $clean;
}

/**
 * Register the Header Builder sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_header_settings_sections( $sections ) {
	$presets = industrypress_header_presets();

	$sections['header_builder'] = array(
		'title'       => __( 'Visual header builder', 'industrypress' ),
		'description' => __( 'Drag elements between zones, or start from a preset. Use the device icons on an element to hide it on desktop, tablet or mobile.', 'industrypress' ),
		'page'        => 'header',
		'priority'    => 5,
		'fields'      => array(
			'header_layout' => array(
				'type'    => 'header_builder',
				'label'   => __( 'Header layout', 'industrypress' ),
				'default' => $presets['classic']['layout'],
			),
		),
	);

	$sections['header_top'] = array(
		'title'       => __( 'Top bar', 'industrypress' ),
		'description' => __( 'The thin row above the main header. Place the date, custom text, social links and secondary navigation in it with the builder.', 'industrypress' ),
		'page'        => 'header',
		'priority'    => 10,
		'fields'      => array(
			'top_bar_enabled'    => array(
				'type'       => 'checkbox',
				'label'      => __( 'Enable top bar', 'industrypress' ),
				'default'    => true,
				'customizer' => true,
			),
			'top_bar_background' => array(
				'type'        => 'color',
				'label'       => __( 'Top bar background', 'industrypress' ),
				'description' => __( 'Leave empty to use the header background.', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
				'show_if'     => array( 'top_bar_enabled', true ),
			),
			'top_bar_color'      => array(
				'type'        => 'color',
				'label'       => __( 'Top bar text color', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
				'show_if'     => array( 'top_bar_enabled', true ),
			),
			'date_format'        => array(
				'type'        => 'text',
				'label'       => __( 'Date format', 'industrypress' ),
				'description' => __( 'PHP date format for the Date element. Leave empty to use the format from Settings › General.', 'industrypress' ),
				'default'     => 'l, F j, Y',
			),
		),
	);

	$sections['header_main'] = array(
		'title'       => __( 'Main header', 'industrypress' ),
		'description' => __( 'Branding, colors and size of the main header and navigation bar. The logo itself is set in Appearance › Customize › Site Identity.', 'industrypress' ),
		'page'        => 'header',
		'priority'    => 20,
		'fields'      => array(
			'show_site_title'   => array(
				'type'        => 'checkbox',
				'label'       => __( 'Site title', 'industrypress' ),
				'description' => __( 'Show the site title next to (or instead of) the logo.', 'industrypress' ),
				'default'     => true,
				'customizer'  => true,
			),
			'show_tagline'      => array(
				'type'       => 'checkbox',
				'label'      => __( 'Tagline', 'industrypress' ),
				'default'    => true,
				'customizer' => true,
			),
			'logo_max_height'   => array(
				'type'    => 'number',
				'label'   => __( 'Logo maximum height', 'industrypress' ),
				'default' => 72,
				'min'     => 24,
				'max'     => 200,
				'unit'    => 'px',
			),
			'header_background' => array(
				'type'       => 'color',
				'label'      => __( 'Header background', 'industrypress' ),
				'default'    => '#ffffff',
				'customizer' => true,
			),
			'header_text_color' => array(
				'type'        => 'color',
				'label'       => __( 'Header text color', 'industrypress' ),
				'description' => __( 'Leave empty to use the global text color.', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
			),
			'header_height'     => array(
				'type'       => 'number',
				'label'      => __( 'Header height', 'industrypress' ),
				'default'    => 110,
				'min'        => 50,
				'max'        => 260,
				'unit'       => 'px',
				'customizer' => true,
			),
			'header_gap'        => array(
				'type'    => 'number',
				'label'   => __( 'Custom spacing between elements', 'industrypress' ),
				'default' => 20,
				'min'     => 0,
				'max'     => 64,
				'unit'    => 'px',
			),
			'live_search'       => array(
				'type'        => 'checkbox',
				'label'       => __( 'Live search suggestions', 'industrypress' ),
				'description' => __( 'Show up to five published articles and pages after two characters. Enter still opens the full search page.', 'industrypress' ),
				'default'     => true,
			),
			'search_style'      => array(
				'type'    => 'radio',
				'label'   => __( 'Search button style', 'industrypress' ),
				'default' => 'form',
				'choices' => array(
					'form' => __( 'Search field', 'industrypress' ),
					'icon' => __( 'Icon that opens a field', 'industrypress' ),
				),
			),
			'nav_background'    => array(
				'type'        => 'color',
				'label'       => __( 'Navigation bar background', 'industrypress' ),
				'description' => __( 'Leave empty to use the header background.', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
			),
			'nav_text_color'    => array(
				'type'        => 'color',
				'label'       => __( 'Navigation text color', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
			),
			'nav_border'        => array(
				'type'        => 'checkbox',
				'label'       => __( 'Navigation bar bottom rule', 'industrypress' ),
				'description' => __( 'A strong line under the navigation bar.', 'industrypress' ),
				'default'     => true,
			),
		),
	);

	$sections['header_sticky'] = array(
		'title'       => __( 'Sticky header', 'industrypress' ),
		'description' => __( 'Keep the header or the navigation bar at the top of the screen while scrolling.', 'industrypress' ),
		'page'        => 'header',
		'priority'    => 30,
		'fields'      => array(
			'header_sticky'     => array(
				'type'       => 'select',
				'label'      => __( 'Sticky header', 'industrypress' ),
				'default'    => 'off',
				'choices'    => array(
					'off'    => __( 'Disabled', 'industrypress' ),
					'header' => __( 'Whole header (sticky logo and navigation)', 'industrypress' ),
					'nav'    => __( 'Navigation bar only (sticky navigation)', 'industrypress' ),
				),
				'customizer' => true,
			),
			'sticky_behavior'   => array(
				'type'    => 'radio',
				'label'   => __( 'Scroll behavior', 'industrypress' ),
				'default' => 'always',
				'choices' => array(
					'always'    => __( 'Always visible', 'industrypress' ),
					'scroll_up' => __( 'Hide when scrolling down, show when scrolling up', 'industrypress' ),
				),
				'show_if' => array( 'header_sticky', array( 'header', 'nav' ) ),
			),
			'sticky_logo'       => array(
				'type'        => 'media',
				'label'       => __( 'Sticky logo', 'industrypress' ),
				'description' => __( 'Optional smaller logo shown while the header is stuck.', 'industrypress' ),
				'default'     => 0,
				'show_if'     => array( 'header_sticky', 'header' ),
			),
			'sticky_background' => array(
				'type'        => 'color',
				'label'       => __( 'Sticky background color', 'industrypress' ),
				'description' => __( 'Leave empty to keep the normal background.', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
				'show_if'     => array( 'header_sticky', array( 'header', 'nav' ) ),
			),
			'sticky_shadow'     => array(
				'type'    => 'checkbox',
				'label'   => __( 'Shadow while stuck', 'industrypress' ),
				'default' => true,
				'show_if' => array( 'header_sticky', array( 'header', 'nav' ) ),
			),
		),
	);

	$sections['header_mobile'] = array(
		'title'       => __( 'Mobile header', 'industrypress' ),
		'description' => __( 'Applies to screens narrower than 768px.', 'industrypress' ),
		'page'        => 'header',
		'priority'    => 40,
		'fields'      => array(
			'mobile_header_layout' => array(
				'type'        => 'radio_image',
				'label'       => __( 'Mobile header layout', 'industrypress' ),
				'description' => __( '"Builder rows" keeps your builder layout, using each element\'s mobile visibility.', 'industrypress' ),
				'default'     => 'compact',
				'choices'     => array(
					'compact'  => __( 'Logo left, menu right', 'industrypress' ),
					'centered' => __( 'Menu left, logo centered', 'industrypress' ),
					'builder'  => __( 'Builder rows', 'industrypress' ),
				),
				'customizer'  => true,
			),
			'mobile_logo'          => array(
				'type'        => 'media',
				'label'       => __( 'Mobile logo', 'industrypress' ),
				'description' => __( 'Optional logo used on phones instead of the main logo.', 'industrypress' ),
				'default'     => 0,
			),
			'mobile_hamburger'     => array(
				'type'        => 'checkbox',
				'label'       => __( 'Hamburger menu', 'industrypress' ),
				'description' => __( 'Collapse navigation behind a menu button. When off, the menu scrolls horizontally.', 'industrypress' ),
				'default'     => true,
			),
			'mobile_search'        => array(
				'type'    => 'checkbox',
				'label'   => __( 'Search on mobile', 'industrypress' ),
				'default' => true,
			),
			'mobile_secondary_nav' => array(
				'type'    => 'checkbox',
				'label'   => __( 'Include secondary navigation in the mobile menu', 'industrypress' ),
				'default' => true,
				'show_if' => array( 'mobile_header_layout', array( 'compact', 'centered' ) ),
			),
			'mobile_social'        => array(
				'type'    => 'checkbox',
				'label'   => __( 'Social icons in the mobile menu', 'industrypress' ),
				'default' => true,
				'show_if' => array( 'mobile_header_layout', array( 'compact', 'centered' ) ),
			),
		),
	);

	$sections['header_elements'] = array(
		'title'       => __( 'Element settings', 'industrypress' ),
		'description' => __( 'Options for builder elements that have their own content.', 'industrypress' ),
		'page'        => 'header',
		'priority'    => 50,
		'fields'      => array(
			'header_html'         => array(
				'type'        => 'html',
				'label'       => __( 'Custom HTML / text', 'industrypress' ),
				'description' => __( 'Shown by the Custom HTML / text element. Basic HTML such as links and emphasis is allowed; scripts are removed.', 'industrypress' ),
				'default'     => '',
			),
			'header_spacer_width' => array(
				'type'    => 'number',
				'label'   => __( 'Spacer width', 'industrypress' ),
				'default' => 24,
				'min'     => 4,
				'max'     => 400,
				'unit'    => 'px',
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_header_settings_sections' );

/**
 * Render the header builder control.
 *
 * The control posts its layout as JSON in a single hidden input, which the
 * builder script keeps in sync after every drag, drop or visibility change.
 *
 * @param string $name  Input name.
 * @param array  $value Current layout.
 * @param array  $field Field definition.
 */
function industrypress_render_header_builder_field( $name, $value, $field ) {
	$elements = industrypress_header_elements();
	$rows     = industrypress_header_rows();
	$zones    = industrypress_header_zones();
	$value    = industrypress_sanitize_header_builder( $value, $field['default'] );
	$used     = array();

	foreach ( $value as $row ) {
		foreach ( $row as $items ) {
			foreach ( $items as $item ) {
				$used[ $item['id'] ] = true;
			}
		}
	}

	$presets = array();
	foreach ( industrypress_header_presets() as $id => $preset ) {
		$presets[ $id ] = $preset['layout'];
	}
	?>
	<div class="ip-hb" data-ip-header-builder data-presets="<?php echo esc_attr( wp_json_encode( $presets ) ); ?>">
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( wp_json_encode( $value ) ); ?>" data-ip-hb-value>
		<div class="ip-hb-presets" role="group" aria-label="<?php esc_attr_e( 'Header presets', 'industrypress' ); ?>">
			<span class="ip-hb-presets-label"><?php esc_html_e( 'Start from a preset:', 'industrypress' ); ?></span>
			<?php foreach ( industrypress_header_presets() as $id => $preset ) : ?>
				<button type="button" class="button" data-ip-hb-preset="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $preset['label'] ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="ip-hb-canvas">
			<?php foreach ( $rows as $row_id => $row_label ) : ?>
				<div class="ip-hb-row" data-row="<?php echo esc_attr( $row_id ); ?>">
					<div class="ip-hb-row-label"><?php echo esc_html( $row_label ); ?></div>
					<div class="ip-hb-zones">
						<?php foreach ( $zones as $zone_id => $zone_label ) : ?>
							<ul class="ip-hb-zone" data-zone="<?php echo esc_attr( $zone_id ); ?>" aria-label="<?php echo esc_attr( $row_label . ' – ' . $zone_label ); ?>">
								<?php
								foreach ( $value[ $row_id ][ $zone_id ] as $item ) {
									industrypress_render_header_builder_item( $item, $elements[ $item['id'] ] );
								}
								?>
							</ul>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="ip-hb-pool">
			<p class="ip-hb-pool-label"><strong><?php esc_html_e( 'Available elements', 'industrypress' ); ?></strong> <?php esc_html_e( 'Drag into a zone to add. Drag back here to remove.', 'industrypress' ); ?></p>
			<ul class="ip-hb-zone ip-hb-zone-pool" data-zone="pool" aria-label="<?php esc_attr_e( 'Available elements', 'industrypress' ); ?>">
				<?php
				foreach ( $elements as $id => $element ) {
					if ( ! isset( $used[ $id ] ) ) {
						industrypress_render_header_builder_item(
							array(
								'id'      => $id,
								'desktop' => true,
								'tablet'  => true,
								'mobile'  => true,
							),
							$element
						);
					}
				}
				?>
			</ul>
		</div>
		<p class="description ip-hb-keyboard-help"><?php esc_html_e( 'Keyboard: focus an element and use the move menu to place it in a row and zone.', 'industrypress' ); ?></p>
	</div>
	<?php
}

/**
 * Render one builder element chip.
 *
 * @param array $item    Placed item.
 * @param array $element Element definition.
 */
function industrypress_render_header_builder_item( $item, $element ) {
	$devices = array(
		'desktop' => array( 'dashicons-desktop', __( 'Desktop', 'industrypress' ) ),
		'tablet'  => array( 'dashicons-tablet', __( 'Tablet', 'industrypress' ) ),
		'mobile'  => array( 'dashicons-smartphone', __( 'Mobile', 'industrypress' ) ),
	);
	?>
	<li class="ip-hb-item" data-id="<?php echo esc_attr( $item['id'] ); ?>" title="<?php echo esc_attr( $element['description'] ); ?>">
		<span class="dashicons <?php echo esc_attr( $element['icon'] ); ?>" aria-hidden="true"></span>
		<span class="ip-hb-item-label"><?php echo esc_html( $element['label'] ); ?></span>
		<span class="ip-hb-devices">
			<?php foreach ( $devices as $device => $meta ) : ?>
				<button type="button" class="ip-hb-device<?php echo $item[ $device ] ? '' : ' is-off'; ?>" data-device="<?php echo esc_attr( $device ); ?>" aria-pressed="<?php echo $item[ $device ] ? 'true' : 'false'; ?>">
					<span class="dashicons <?php echo esc_attr( $meta[0] ); ?>" aria-hidden="true"></span>
					<span class="screen-reader-text">
						<?php
						/* translators: 1: device name, 2: element name. */
						echo esc_html( sprintf( __( 'Show on %1$s: %2$s', 'industrypress' ), $meta[1], $element['label'] ) );
						?>
					</span>
				</button>
			<?php endforeach; ?>
		</span>
		<label class="screen-reader-text" for="ip-hb-move-<?php echo esc_attr( $item['id'] ); ?>">
			<?php
			/* translators: %s: element name. */
			echo esc_html( sprintf( __( 'Move %s to', 'industrypress' ), $element['label'] ) );
			?>
		</label>
		<select class="ip-hb-move" id="ip-hb-move-<?php echo esc_attr( $item['id'] ); ?>" data-ip-hb-move>
			<option value=""><?php esc_html_e( 'Move…', 'industrypress' ); ?></option>
			<?php foreach ( industrypress_header_rows() as $row_id => $row_label ) : ?>
				<?php foreach ( industrypress_header_zones() as $zone_id => $zone_label ) : ?>
					<option value="<?php echo esc_attr( $row_id . ':' . $zone_id ); ?>"><?php echo esc_html( $row_label . ' – ' . $zone_label ); ?></option>
				<?php endforeach; ?>
			<?php endforeach; ?>
			<option value="pool"><?php esc_html_e( 'Remove from header', 'industrypress' ); ?></option>
		</select>
	</li>
	<?php
}
