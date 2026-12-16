<?php
/**
 * Settings API registration, save permissions and reset handlers.
 *
 * Dashboard forms post to options.php through the Settings API. Resets post to
 * admin-post.php and are protected by a capability check and a nonce.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme option with the Settings API.
 *
 * Registered on `init` (not only `admin_init`) so the sanitize callback also
 * applies to Customizer saves and to any update_option() call.
 */
function industrypress_register_settings() {
	register_setting(
		'industrypress_settings',
		INDUSTRYPRESS_OPTION,
		array(
			'type'              => 'object',
			'sanitize_callback' => 'industrypress_sanitize_theme_options',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'industrypress_register_settings' );

/**
 * Sanitize callback for the theme option.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function industrypress_sanitize_theme_options( $input ) {
	return industrypress_sanitize_option_input( $input, INDUSTRYPRESS_OPTION );
}

/**
 * Let users with `edit_theme_options` save through options.php, which
 * otherwise requires `manage_options`.
 *
 * @return string
 */
function industrypress_settings_capability() {
	return 'edit_theme_options';
}
add_filter( 'option_page_capability_industrypress_settings', 'industrypress_settings_capability' );

/**
 * Keep the option autoloaded: it is read on every front-end request.
 *
 * update_option() keeps the current autoload value of an existing option, and
 * options.php creates it with the default (autoload) when it does not exist.
 *
 * @param string $option Option name.
 */
function industrypress_ensure_option_exists( $option = INDUSTRYPRESS_OPTION ) {
	if ( false === get_option( $option, false ) ) {
		add_option( $option, array(), '', true );
	}
}

/**
 * Verify the current request may change settings.
 *
 * @param string $nonce_action Nonce action.
 */
function industrypress_verify_settings_request( $nonce_action ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage theme settings.', 'industrypress' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( $nonce_action );
}

/**
 * Redirect back to a dashboard page with a notice code.
 *
 * @param string $page   Dashboard page slug.
 * @param string $notice Notice code.
 */
function industrypress_redirect_with_notice( $page, $notice ) {
	$pages = industrypress_admin_pages();
	$page  = isset( $pages[ $page ] ) ? $page : 'dashboard';
	wp_safe_redirect( industrypress_admin_url( $page, array( 'ip-notice' => $notice ) ) );
	exit;
}

/**
 * Reset the fields of one or more sections to their defaults.
 */
function industrypress_handle_reset_sections() {
	industrypress_verify_settings_request( 'industrypress_reset_sections' );
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability verified above.

	$page      = isset( $_POST['ip_page'] ) ? sanitize_key( wp_unslash( $_POST['ip_page'] ) ) : 'dashboard';
	$requested = isset( $_POST['ip_sections'] ) ? sanitize_text_field( wp_unslash( $_POST['ip_sections'] ) ) : '';
	// phpcs:enable WordPress.Security.NonceVerification.Missing
	$requested = array_filter( array_map( 'sanitize_key', explode( ',', $requested ) ) );
	$sections  = industrypress_settings_sections();
	$by_option = array();

	foreach ( $requested as $section_id ) {
		if ( isset( $sections[ $section_id ] ) ) {
			$by_option[ $sections[ $section_id ]['option'] ][] = $section_id;
		}
	}

	foreach ( $by_option as $option => $section_ids ) {
		$defaults = industrypress_get_defaults( $option );
		$values   = industrypress_get_settings( $option );
		foreach ( industrypress_get_fields( $option ) as $key => $field ) {
			if ( in_array( $field['section'], $section_ids, true ) ) {
				$values[ $key ] = $defaults[ $key ];
			}
		}
		industrypress_ensure_option_exists( $option );
		update_option( $option, $values );
	}

	industrypress_redirect_with_notice( $page, $by_option ? 'section-reset' : 'nothing-reset' );
}
add_action( 'admin_post_industrypress_reset_sections', 'industrypress_handle_reset_sections' );

/**
 * Reset every IndustryPress setting to its default.
 */
function industrypress_handle_reset_all() {
	industrypress_verify_settings_request( 'industrypress_reset_all' );

	if ( empty( $_POST['ip_confirm'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Verified above.
		industrypress_redirect_with_notice( 'tools', 'reset-unconfirmed' );
	}

	foreach ( industrypress_get_registered_options() as $option ) {
		delete_option( $option );
	}

	industrypress_redirect_with_notice( 'tools', 'all-reset' );
}
add_action( 'admin_post_industrypress_reset_all', 'industrypress_handle_reset_all' );

/**
 * Messages for notice codes passed in the `ip-notice` query argument.
 *
 * @return array code => array( type, message )
 */
function industrypress_notice_messages() {
	return array(
		'section-reset'     => array( 'success', __( 'The section was reset to its default values.', 'industrypress' ) ),
		'nothing-reset'     => array( 'warning', __( 'Nothing was reset: the section was not recognised.', 'industrypress' ) ),
		'all-reset'         => array( 'success', __( 'All IndustryPress settings were reset to their defaults.', 'industrypress' ) ),
		'reset-unconfirmed' => array( 'warning', __( 'Tick the confirmation box to reset all settings.', 'industrypress' ) ),
		'preset-applied'    => array( 'success', __( 'Color preset applied.', 'industrypress' ) ),
		'preset-unknown'    => array( 'error', __( 'That color preset does not exist.', 'industrypress' ) ),
		'imported'          => array( 'success', __( 'Settings imported. Unknown keys were ignored and every value was validated.', 'industrypress' ) ),
		'import-empty'      => array( 'error', __( 'Choose a JSON file or paste JSON to import.', 'industrypress' ) ),
		'import-too-large'  => array( 'error', __( 'The import is too large. IndustryPress settings files are under 1 MB.', 'industrypress' ) ),
		'import-file-type'  => array( 'error', __( 'Only .json files exported from IndustryPress can be imported.', 'industrypress' ) ),
		'import-upload'     => array( 'error', __( 'The file could not be uploaded. Try again or paste the JSON instead.', 'industrypress' ) ),
		'import-invalid'    => array( 'error', __( 'The import is not valid JSON.', 'industrypress' ) ),
		'import-structure'  => array( 'error', __( 'The JSON is not an IndustryPress settings export.', 'industrypress' ) ),
		'import-no-keys'    => array( 'error', __( 'The import contains no recognised IndustryPress settings. Nothing was changed.', 'industrypress' ) ),
	);
}
