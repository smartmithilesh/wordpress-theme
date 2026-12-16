<?php
/**
 * Admin asset loading.
 *
 * Assets load only on the IndustryPress dashboard and, for the category image
 * picker, on the category screens. Only libraries bundled with WordPress are
 * used: jQuery UI Sortable, the color picker and the media modal.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue dashboard assets.
 *
 * @param string $hook_suffix Current admin screen hook.
 */
function industrypress_admin_assets( $hook_suffix ) {
	$dashboard = isset( $GLOBALS['industrypress_admin_hook'] ) && $hook_suffix === $GLOBALS['industrypress_admin_hook'];
	$screen    = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$term_page = $screen && in_array( $screen->base, array( 'edit-tags', 'term' ), true ) && 'category' === $screen->taxonomy;

	if ( ! $dashboard && ! $term_page ) {
		return;
	}

	$uri = get_template_directory_uri() . '/assets/admin';

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'industrypress-admin', $uri . '/css/dashboard.css', array( 'dashicons' ), INDUSTRYPRESS_VERSION );

	wp_enqueue_script( 'industrypress-admin', $uri . '/js/dashboard.js', array( 'jquery', 'wp-color-picker' ), INDUSTRYPRESS_VERSION, true );
	wp_localize_script(
		'industrypress-admin',
		'industrypressAdmin',
		array(
			'searchIndex' => $dashboard ? industrypress_get_search_index() : array(),
			'i18n'        => array(
				'noResults'   => __( 'No matching settings', 'industrypress' ),
				'unsaved'     => __( 'You have unsaved changes.', 'industrypress' ),
				'resetDone'   => __( 'Default restored. Save to apply.', 'industrypress' ),
				'selectImage' => __( 'Select image', 'industrypress' ),
				'useImage'    => __( 'Use this image', 'industrypress' ),
			),
		)
	);

	if ( ! $dashboard ) {
		return;
	}

	$tab = industrypress_current_admin_page();

	if ( 'header' === $tab ) {
		wp_enqueue_script( 'industrypress-header-builder', $uri . '/js/header-builder.js', array( 'jquery', 'jquery-ui-sortable', 'industrypress-admin' ), INDUSTRYPRESS_VERSION, true );
	}

	if ( 'homepage' === $tab ) {
		wp_enqueue_script( 'industrypress-homepage-builder', $uri . '/js/homepage-builder.js', array( 'jquery', 'jquery-ui-sortable', 'industrypress-admin' ), INDUSTRYPRESS_VERSION, true );
		wp_localize_script(
			'industrypress-homepage-builder',
			'industrypressHomepage',
			array(
				'i18n' => array(
					'confirmRemove' => __( 'Remove this section?', 'industrypress' ),
					'noTitle'       => __( '(no title)', 'industrypress' ),
					'moved'         => __( 'Section moved.', 'industrypress' ),
				),
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'industrypress_admin_assets' );

/**
 * Add a body class on the dashboard so its styles stay scoped.
 *
 * @param string $classes Space-separated classes.
 * @return string
 */
function industrypress_admin_body_class( $classes ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && isset( $GLOBALS['industrypress_admin_hook'] ) && $screen->id === $GLOBALS['industrypress_admin_hook'] ) {
		$classes .= ' industrypress-dashboard';
	}
	return $classes;
}
add_filter( 'admin_body_class', 'industrypress_admin_body_class' );
