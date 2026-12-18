<?php
/**
 * Load the IndustryPress settings framework and dashboard.
 *
 * The schema, defaults and sanitization are needed on every request (the
 * front end reads settings and the Customizer saves them). Screens, field
 * renderers and admin handlers only load in the admin.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$industrypress_admin_dir = get_template_directory() . '/inc/admin/';

// Framework: schema registry, defaults, validation, Settings API.
require_once $industrypress_admin_dir . 'settings-schema.php';
require_once $industrypress_admin_dir . 'settings-defaults.php';
require_once $industrypress_admin_dir . 'settings-validation.php';
require_once $industrypress_admin_dir . 'settings-api.php';

// Section schemas (each registers through industrypress_settings_sections).
require_once $industrypress_admin_dir . 'general-settings.php';
require_once $industrypress_admin_dir . 'header-settings.php';
require_once $industrypress_admin_dir . 'footer-settings.php';
require_once $industrypress_admin_dir . 'homepage-settings.php';
require_once $industrypress_admin_dir . 'layout-settings.php';
require_once $industrypress_admin_dir . 'typography-settings.php';
require_once $industrypress_admin_dir . 'color-settings.php';
require_once $industrypress_admin_dir . 'blog-settings.php';
require_once $industrypress_admin_dir . 'single-post-settings.php';
require_once $industrypress_admin_dir . 'archive-settings.php';
require_once $industrypress_admin_dir . 'advertisement-settings.php';
require_once $industrypress_admin_dir . 'social-settings.php';
require_once $industrypress_admin_dir . 'performance-settings.php';
require_once $industrypress_admin_dir . 'design-settings.php';

// Shared by the dashboard and the category screen.
require_once $industrypress_admin_dir . 'admin-fields.php';

if ( is_admin() ) {
	require_once $industrypress_admin_dir . 'admin-menu.php';
	require_once $industrypress_admin_dir . 'admin-assets.php';
	require_once $industrypress_admin_dir . 'dashboard.php';
	require_once $industrypress_admin_dir . 'import-export.php';
}

unset( $industrypress_admin_dir );
