<?php
/**
 * Colors & Styling schema and color presets.
 *
 * Every color becomes a CSS custom property (design token) in
 * inc/frontend/dynamic-css.php.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preset color schemes. Each preset sets the color fields it lists.
 *
 * @return array id => array( label, dark, colors )
 */
function industrypress_color_presets() {
	return array(
		'newsroom' => array(
			'label'  => __( 'Newsroom red', 'industrypress' ),
			'dark'   => false,
			'colors' => array(
				'primary_color'      => '#b42318',
				'secondary_color'    => '#1d1d1f',
				'accent_color'       => '#2563eb',
				'body_background'    => '#ffffff',
				'content_background' => '#ffffff',
				'surface_color'      => '#f4f4f6',
				'header_background'  => '#ffffff',
				'footer_background'  => '#17171a',
				'footer_text_color'  => '#e4e4e7',
				'text_color'         => '#1d1d1f',
				'muted_color'        => '#64646a',
				'link_color'         => '#b42318',
				'link_hover_color'   => '#7a1710',
				'border_color'       => '#dedee3',
			),
		),
		'ocean'    => array(
			'label'  => __( 'Ocean blue', 'industrypress' ),
			'dark'   => false,
			'colors' => array(
				'primary_color'      => '#0b5cad',
				'secondary_color'    => '#0f2742',
				'accent_color'       => '#f59e0b',
				'body_background'    => '#ffffff',
				'content_background' => '#ffffff',
				'surface_color'      => '#eef4fb',
				'header_background'  => '#ffffff',
				'footer_background'  => '#0f2742',
				'footer_text_color'  => '#dbe7f5',
				'text_color'         => '#13202f',
				'muted_color'        => '#5b6b7d',
				'link_color'         => '#0b5cad',
				'link_hover_color'   => '#073f78',
				'border_color'       => '#d5dfea',
			),
		),
		'forest'   => array(
			'label'  => __( 'Forest green', 'industrypress' ),
			'dark'   => false,
			'colors' => array(
				'primary_color'      => '#1f7a4d',
				'secondary_color'    => '#16302a',
				'accent_color'       => '#c2410c',
				'body_background'    => '#fbfaf7',
				'content_background' => '#ffffff',
				'surface_color'      => '#eff3ee',
				'header_background'  => '#ffffff',
				'footer_background'  => '#16302a',
				'footer_text_color'  => '#dce8e1',
				'text_color'         => '#1b2420',
				'muted_color'        => '#5e6b64',
				'link_color'         => '#1f7a4d',
				'link_hover_color'   => '#145235',
				'border_color'       => '#dbe2dc',
			),
		),
		'graphite' => array(
			'label'  => __( 'Graphite', 'industrypress' ),
			'dark'   => false,
			'colors' => array(
				'primary_color'      => '#111111',
				'secondary_color'    => '#333333',
				'accent_color'       => '#e11d48',
				'body_background'    => '#ffffff',
				'content_background' => '#ffffff',
				'surface_color'      => '#f3f3f3',
				'header_background'  => '#ffffff',
				'footer_background'  => '#111111',
				'footer_text_color'  => '#d4d4d4',
				'text_color'         => '#111111',
				'muted_color'        => '#666666',
				'link_color'         => '#111111',
				'link_hover_color'   => '#e11d48',
				'border_color'       => '#e2e2e2',
			),
		),
		'midnight' => array(
			'label'  => __( 'Midnight (dark)', 'industrypress' ),
			'dark'   => true,
			'colors' => industrypress_dark_palette(),
		),
		'ink'      => array(
			'label'  => __( 'Ink (dark)', 'industrypress' ),
			'dark'   => true,
			'colors' => array(
				'primary_color'      => '#ff5a4e',
				'secondary_color'    => '#f1f1f1',
				'accent_color'       => '#facc15',
				'body_background'    => '#0c0c0d',
				'content_background' => '#141416',
				'surface_color'      => '#1d1d20',
				'header_background'  => '#141416',
				'footer_background'  => '#000000',
				'footer_text_color'  => '#bdbdc2',
				'text_color'         => '#ececee',
				'muted_color'        => '#a1a1aa',
				'link_color'         => '#ff7b70',
				'link_hover_color'   => '#ffffff',
				'border_color'       => '#2c2c30',
			),
		),
	);
}

/**
 * Dark palette used by the Midnight preset and by "Follow device setting".
 *
 * @return array
 */
function industrypress_dark_palette() {
	return array(
		'primary_color'      => '#f87171',
		'secondary_color'    => '#e5e7eb',
		'accent_color'       => '#60a5fa',
		'body_background'    => '#0f1419',
		'content_background' => '#151b22',
		'surface_color'      => '#1c242d',
		'header_background'  => '#151b22',
		'footer_background'  => '#0a0d11',
		'footer_text_color'  => '#c7ced6',
		'text_color'         => '#e6e9ed',
		'muted_color'        => '#9aa5b1',
		'link_color'         => '#fca5a5',
		'link_hover_color'   => '#ffffff',
		'border_color'       => '#2a3440',
	);
}

/**
 * Register the Colors & Styling sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_color_settings_sections( $sections ) {
	$light = industrypress_color_presets();
	$light = $light['newsroom']['colors'];

	$color = static function ( $label, $key, $description = '' ) use ( $light ) {
		return array(
			'type'        => 'color',
			'label'       => $label,
			'description' => $description,
			'default'     => $light[ $key ],
			'customizer'  => true,
		);
	};

	$sections['colors_scheme'] = array(
		'title'       => __( 'Color scheme', 'industrypress' ),
		'description' => __( 'Applying a preset immediately sets every color on this page plus the header and footer colors. Fine-tune afterwards.', 'industrypress' ),
		'page'        => 'colors',
		'priority'    => 10,
		'fields'      => array(
			'color_presets' => array(
				'type'  => 'color_presets',
				'label' => __( 'Preset color schemes', 'industrypress' ),
			),
			'color_scheme'  => array(
				'type'        => 'radio',
				'label'       => __( 'Light and dark mode', 'industrypress' ),
				'description' => __( '"Follow device setting" uses your colors normally and the configurable dark palette for visitors whose device is set to dark mode.', 'industrypress' ),
				'default'     => 'light',
				'choices'     => array(
					'light' => __( 'Always use the colors below', 'industrypress' ),
					'auto'  => __( 'Follow device setting (light / dark)', 'industrypress' ),
				),
				'customizer'  => true,
			),
		),
	);

	$sections['colors_brand'] = array(
		'title'    => __( 'Brand colors', 'industrypress' ),
		'page'     => 'colors',
		'priority' => 20,
		'fields'   => array(
			'primary_color'   => $color( __( 'Primary color', 'industrypress' ), 'primary_color', __( 'Category labels, highlights and active states.', 'industrypress' ) ),
			'secondary_color' => $color( __( 'Secondary color', 'industrypress' ), 'secondary_color', __( 'Strong rules, buttons and the breaking news bar.', 'industrypress' ) ),
			'accent_color'    => $color( __( 'Accent color', 'industrypress' ), 'accent_color', __( 'Secondary highlights such as badges.', 'industrypress' ) ),
		),
	);

	$sections['colors_surfaces'] = array(
		'title'    => __( 'Backgrounds & text', 'industrypress' ),
		'page'     => 'colors',
		'priority' => 30,
		'fields'   => array(
			'body_background'    => $color( __( 'Body background', 'industrypress' ), 'body_background' ),
			'content_background' => $color( __( 'Content background', 'industrypress' ), 'content_background', __( 'Behind articles, cards and widgets.', 'industrypress' ) ),
			'surface_color'      => $color( __( 'Soft surface', 'industrypress' ), 'surface_color', __( 'Subtle panels such as the author box and tags.', 'industrypress' ) ),
			'text_color'         => $color( __( 'Text color', 'industrypress' ), 'text_color' ),
			'muted_color'        => $color( __( 'Muted text color', 'industrypress' ), 'muted_color', __( 'Dates, captions and secondary text.', 'industrypress' ) ),
			'border_color'       => $color( __( 'Border color', 'industrypress' ), 'border_color' ),
			'colors_area_note'   => array(
				'type'        => 'info',
				'label'       => __( 'Header and footer background', 'industrypress' ),
				'description' => __( 'Header and footer colors are set in their builders.', 'industrypress' ),
				'link'        => array( 'header', __( 'Open Header Builder', 'industrypress' ) ),
			),
		),
	);

	$sections['colors_links'] = array(
		'title'    => __( 'Links & buttons', 'industrypress' ),
		'page'     => 'colors',
		'priority' => 40,
		'fields'   => array(
			'link_color'        => $color( __( 'Link color', 'industrypress' ), 'link_color', __( 'Links inside article text.', 'industrypress' ) ),
			'link_hover_color'  => $color( __( 'Link hover color', 'industrypress' ), 'link_hover_color' ),
			'link_underline'    => array(
				'type'    => 'radio',
				'label'   => __( 'Link hover styling', 'industrypress' ),
				'default' => 'underline',
				'choices' => array(
					'underline' => __( 'Always underlined', 'industrypress' ),
					'hover'     => __( 'Underline on hover', 'industrypress' ),
					'none'      => __( 'Color change only', 'industrypress' ),
				),
			),
			'button_background' => array(
				'type'        => 'color',
				'label'       => __( 'Button background', 'industrypress' ),
				'description' => __( 'Leave empty to use the secondary color.', 'industrypress' ),
				'default'     => '',
				'allow_empty' => true,
			),
			'button_text_color' => array(
				'type'    => 'color',
				'label'   => __( 'Button text color', 'industrypress' ),
				'default' => '#ffffff',
			),
			'button_style'      => array(
				'type'    => 'radio',
				'label'   => __( 'Button styling', 'industrypress' ),
				'default' => 'solid',
				'choices' => array(
					'solid'   => __( 'Solid', 'industrypress' ),
					'outline' => __( 'Outline', 'industrypress' ),
				),
			),
			'button_radius'     => array(
				'type'        => 'number',
				'label'       => __( 'Button corner radius', 'industrypress' ),
				'description' => __( '0 for square corners, 999 for pill buttons.', 'industrypress' ),
				'default'     => 2,
				'min'         => 0,
				'max'         => 999,
				'unit'        => 'px',
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_color_settings_sections' );

/**
 * Apply a color preset (posted from a button with formaction="admin-post.php").
 */
function industrypress_handle_apply_preset() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage theme settings.', 'industrypress' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'industrypress_apply_preset', 'ip_preset_nonce' );

	$presets = industrypress_color_presets();
	$preset  = isset( $_POST['ip_preset'] ) ? sanitize_key( wp_unslash( $_POST['ip_preset'] ) ) : '';
	if ( ! isset( $presets[ $preset ] ) ) {
		industrypress_redirect_with_notice( 'colors', 'preset-unknown' );
	}

	$values = industrypress_get_settings();
	foreach ( $presets[ $preset ]['colors'] as $key => $value ) {
		if ( array_key_exists( $key, $values ) ) {
			$values[ $key ] = $value;
		}
	}
	// Dark presets work best without the automatic dark-mode switch.
	if ( $presets[ $preset ]['dark'] ) {
		$values['color_scheme'] = 'light';
	}
	industrypress_ensure_option_exists();
	update_option( INDUSTRYPRESS_OPTION, $values );
	industrypress_redirect_with_notice( 'colors', 'preset-applied' );
}
add_action( 'admin_post_industrypress_apply_preset', 'industrypress_handle_apply_preset' );
