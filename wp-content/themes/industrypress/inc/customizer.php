<?php
/**
 * Customizer settings.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrypress_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true === $checked ) || '1' === $checked );
}

function industrypress_sanitize_category( $category_id ) {
	return absint( $category_id );
}

function industrypress_sanitize_post_count( $count ) {
	$count = absint( $count );
	return $count > 0 && $count <= 12 ? $count : 6;
}

function industrypress_sanitize_ad_html( $html ) {
	return wp_kses_post( $html );
}

function industrypress_customize_register( $wp_customize ) {
	$wp_customize->add_setting( 'industrypress_primary_color', array(
		'default'           => '#b42318',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'industrypress_primary_color', array(
		'label'    => __( 'Primary Color', 'industrypress' ),
		'section'  => 'colors',
		'settings' => 'industrypress_primary_color',
	) ) );

	$wp_customize->add_section( 'industrypress_editorial', array(
		'title'    => __( 'Editorial Settings', 'industrypress' ),
		'priority' => 40,
	) );

	$wp_customize->add_setting( 'industrypress_breaking_news', array(
		'default'           => true,
		'sanitize_callback' => 'industrypress_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'industrypress_breaking_news', array(
		'label'   => __( 'Show Breaking News Ticker', 'industrypress' ),
		'section' => 'industrypress_editorial',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'industrypress_featured_category', array(
		'default'           => 0,
		'sanitize_callback' => 'industrypress_sanitize_category',
	) );
	$wp_customize->add_control( 'industrypress_featured_category', array(
		'label'   => __( 'Featured Category', 'industrypress' ),
		'section' => 'industrypress_editorial',
		'type'    => 'select',
		'choices' => industrypress_category_choices(),
	) );

	$wp_customize->add_setting( 'industrypress_post_count', array(
		'default'           => 6,
		'sanitize_callback' => 'industrypress_sanitize_post_count',
	) );
	$wp_customize->add_control( 'industrypress_post_count', array(
		'label'   => __( 'Latest News Article Count', 'industrypress' ),
		'section' => 'industrypress_editorial',
		'type'    => 'number',
		'input_attrs' => array( 'min' => 1, 'max' => 12 ),
	) );

	$wp_customize->add_setting( 'industrypress_header_ad', array(
		'default'           => '',
		'sanitize_callback' => 'industrypress_sanitize_ad_html',
	) );
	$wp_customize->add_control( 'industrypress_header_ad', array(
		'label'   => __( 'Header Advertisement', 'industrypress' ),
		'section' => 'industrypress_editorial',
		'type'    => 'textarea',
	) );
}
add_action( 'customize_register', 'industrypress_customize_register' );

function industrypress_category_choices() {
	$choices = array( 0 => __( 'Latest posts', 'industrypress' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $category ) {
		$choices[ $category->term_id ] = $category->name;
	}
	return $choices;
}
