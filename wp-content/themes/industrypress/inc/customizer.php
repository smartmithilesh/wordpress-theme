<?php
/**
 * Customizer bridge.
 *
 * Fields declared with `'customizer' => true` in the settings schema are also
 * exposed in Appearance › Customize › IndustryPress, so they can be previewed
 * live before publishing. They are stored in the same `industrypress_options`
 * array (as `industrypress_options[key]`), so the dashboard and the Customizer
 * always show the same values.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the IndustryPress Customizer panel.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function industrypress_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'industrypress',
		array(
			'title'       => __( 'IndustryPress', 'industrypress' ),
			'description' => __( 'Live preview of the main IndustryPress options. Every option is available in Appearance › IndustryPress.', 'industrypress' ),
			'priority'    => 30,
		)
	);

	$pages    = industrypress_admin_pages();
	$priority = 10;

	foreach ( industrypress_settings_sections() as $section_id => $section ) {
		if ( INDUSTRYPRESS_OPTION !== $section['option'] ) {
			continue;
		}

		$fields = array_filter(
			$section['fields'],
			static function ( $field ) {
				return ! empty( $field['customizer'] );
			}
		);
		if ( ! $fields ) {
			continue;
		}

		$customizer_section = 'industrypress_' . $section_id;
		$page_title         = isset( $pages[ $section['page'] ] ) ? $pages[ $section['page'] ]['title'] : '';
		$wp_customize->add_section(
			$customizer_section,
			array(
				'title'    => $page_title && $page_title !== $section['title'] ? $page_title . ': ' . $section['title'] : $section['title'],
				'panel'    => 'industrypress',
				'priority' => $priority++,
			)
		);

		foreach ( $fields as $key => $field ) {
			industrypress_customize_add_field( $wp_customize, $customizer_section, $key, $field );
		}
	}
}
add_action( 'customize_register', 'industrypress_customize_register' );

/**
 * Add one schema field to the Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $section      Customizer section id.
 * @param string               $key          Field key.
 * @param array                $field        Field definition.
 */
function industrypress_customize_add_field( $wp_customize, $section, $key, $field ) {
	$setting_id = INDUSTRYPRESS_OPTION . '[' . $key . ']';

	$wp_customize->add_setting(
		$setting_id,
		array(
			'type'              => 'option',
			'capability'        => 'edit_theme_options',
			'default'           => $field['default'],
			'transport'         => 'refresh',
			'sanitize_callback' => static function ( $value ) use ( $field ) {
				return industrypress_sanitize_field( $value, $field );
			},
		)
	);

	$args = array(
		'label'       => $field['label'],
		'description' => $field['description'],
		'section'     => $section,
		'settings'    => $setting_id,
	);

	switch ( $field['type'] ) {
		case 'color':
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting_id, $args ) );
			return;
		case 'checkbox':
			$args['type'] = 'checkbox';
			break;
		case 'number':
			$args['type']        = 'number';
			$args['input_attrs'] = array(
				'min'  => isset( $field['min'] ) ? $field['min'] : '',
				'max'  => isset( $field['max'] ) ? $field['max'] : '',
				'step' => isset( $field['step'] ) ? $field['step'] : 1,
			);
			break;
		case 'select':
			$args['type']    = 'select';
			$args['choices'] = $field['choices'];
			break;
		case 'radio':
		case 'radio_image':
			$args['type']    = 'radio';
			$args['choices'] = $field['choices'];
			break;
		default:
			$args['type'] = 'text';
	}

	$wp_customize->add_control( $setting_id, $args );
}
