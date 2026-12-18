<?php
/**
 * IndustryPress theme functions.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INDUSTRYPRESS_VERSION', '2.0.0' );

$industrypress_inc = get_template_directory() . '/inc/';

require_once $industrypress_inc . 'setup.php';
require_once $industrypress_inc . 'widgets.php';
require_once $industrypress_inc . 'accessibility.php';
require_once $industrypress_inc . 'template-tags.php';

// Theme options: schema, Settings API, dashboard (Appearance › IndustryPress).
require_once $industrypress_inc . 'admin/admin-init.php';
require_once $industrypress_inc . 'customizer.php';

// Front end rendering driven by the theme options.
require_once $industrypress_inc . 'frontend/dynamic-css.php';
require_once $industrypress_inc . 'frontend/layout.php';
require_once $industrypress_inc . 'frontend/social.php';
require_once $industrypress_inc . 'frontend/header.php';
require_once $industrypress_inc . 'frontend/category-previews.php';
require_once $industrypress_inc . 'frontend/footer.php';
require_once $industrypress_inc . 'frontend/post-layouts.php';
require_once $industrypress_inc . 'frontend/homepage.php';
require_once $industrypress_inc . 'frontend/single.php';
require_once $industrypress_inc . 'frontend/live-search.php';
require_once $industrypress_inc . 'enqueue.php';

require_once $industrypress_inc . 'admin/publication-settings.php';
require_once $industrypress_inc . 'frontend/publication.php';
unset( $industrypress_inc );
