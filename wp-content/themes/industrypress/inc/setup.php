<?php
/**
 * Theme setup.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function industrypress_setup() {
	load_theme_textdomain( 'industrypress', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'post-formats', array( 'video', 'gallery', 'audio', 'quote' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary'   => __( 'Primary Navigation', 'industrypress' ),
			'secondary' => __( 'Secondary Navigation', 'industrypress' ),
			'footer'    => __( 'Footer Navigation', 'industrypress' ),
		)
	);

	add_image_size( 'industrypress-card', 640, 420, true );
	add_image_size( 'industrypress-wide', 960, 620, true );
	add_image_size( 'industrypress-portrait', 720, 920, true );
}
add_action( 'after_setup_theme', 'industrypress_setup' );

/**
 * Initial content width. Updated from the settings on `template_redirect`
 * (see industrypress_apply_content_width()).
 */
function industrypress_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'industrypress_content_width', 820 );
}
add_action( 'after_setup_theme', 'industrypress_content_width', 0 );
