<?php
/**
 * IndustryPress dashboard and theme settings.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the main IndustryPress dashboard menu and settings subpages.
 */
function industrypress_add_admin_pages() {
	add_menu_page(
		esc_html__( 'IndustryPress', 'industrypress' ),
		esc_html__( 'IndustryPress', 'industrypress' ),
		'edit_theme_options',
		'industrypress-dashboard',
		'industrypress_render_dashboard',
		'dashicons-layout',
		59
	);

	add_submenu_page(
		'industrypress-dashboard',
		esc_html__( 'Dashboard', 'industrypress' ),
		esc_html__( 'Dashboard', 'industrypress' ),
		'edit_theme_options',
		'industrypress-dashboard',
		'industrypress_render_dashboard'
	);

	add_submenu_page(
		'industrypress-dashboard',
		esc_html__( 'Theme Settings', 'industrypress' ),
		esc_html__( 'Theme Settings', 'industrypress' ),
		'edit_theme_options',
		'industrypress-settings',
		'industrypress_render_settings_page'
	);
}
add_action( 'admin_menu', 'industrypress_add_admin_pages' );

/**
 * Load dashboard styles only for the theme's admin screens.
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function industrypress_admin_assets( $hook_suffix ) {
	if ( false === strpos( (string) $hook_suffix, 'industrypress' ) ) {
		return;
	}

	wp_enqueue_style(
		'industrypress-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array(),
		INDUSTRYPRESS_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'industrypress_admin_assets' );

/**
 * Build the Customizer URL for the editorial settings section.
 *
 * @return string
 */
function industrypress_get_customizer_url() {
	return add_query_arg(
		array(
			'url'                => rawurlencode( home_url( '/' ) ),
			'autofocus[section]' => 'industrypress_editorial',
			'return'             => rawurlencode( admin_url( 'admin.php?page=industrypress-dashboard' ) ),
		),
		admin_url( 'customize.php' )
	);
}

/**
 * Render the IndustryPress dashboard.
 */
function industrypress_render_dashboard() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage theme settings.', 'industrypress' ) );
	}
	?>
	<div class="wrap industrypress-dashboard">
		<div class="industrypress-dashboard-header">
			<div>
				<h1><?php esc_html_e( 'IndustryPress Dashboard', 'industrypress' ); ?></h1>
				<p><?php esc_html_e( 'Configure your news and magazine website.', 'industrypress' ); ?></p>
			</div>
			<span class="industrypress-version"><?php echo esc_html__( 'Version', 'industrypress' ) . ' ' . esc_html( INDUSTRYPRESS_VERSION ); ?></span>
		</div>

		<div class="industrypress-dashboard-grid">
			<div class="industrypress-card">
				<h2><?php esc_html_e( 'Theme Settings', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Manage colors, homepage articles, breaking news, categories, and advertisements.', 'industrypress' ); ?></p>
				<a class="button button-primary" href="<?php echo esc_url( industrypress_get_customizer_url() ); ?>"><?php esc_html_e( 'Open Customizer', 'industrypress' ); ?></a>
			</div>

			<div class="industrypress-card">
				<h2><?php esc_html_e( 'Navigation', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Create and assign primary and footer menus.', 'industrypress' ); ?></p>
				<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Manage Menus', 'industrypress' ); ?></a>
			</div>

			<div class="industrypress-card">
				<h2><?php esc_html_e( 'Widgets', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Configure sidebar and footer widget areas.', 'industrypress' ); ?></p>
				<a class="button" href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Manage Widgets', 'industrypress' ); ?></a>
			</div>

			<div class="industrypress-card">
				<h2><?php esc_html_e( 'Homepage', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Choose the page and posts displayed on your website.', 'industrypress' ); ?></p>
				<a class="button" href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><?php esc_html_e( 'Reading Settings', 'industrypress' ); ?></a>
			</div>
		</div>

		<p class="industrypress-dashboard-links">
			<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Write a new article', 'industrypress' ); ?></a>
			<span aria-hidden="true">&nbsp;&middot;&nbsp;</span>
			<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><?php esc_html_e( 'Manage articles', 'industrypress' ); ?></a>
			<span aria-hidden="true">&nbsp;&middot;&nbsp;</span>
			<a href="<?php echo esc_url( admin_url( 'themes.php' ) ); ?>"><?php esc_html_e( 'Appearance themes', 'industrypress' ); ?></a>
		</p>
	</div>
	<?php
}

/**
 * Render a native WordPress settings page that links to the Customizer.
 */
function industrypress_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage theme settings.', 'industrypress' ) );
	}
	?>
	<div class="wrap industrypress-settings">
		<h1><?php esc_html_e( 'IndustryPress Settings', 'industrypress' ); ?></h1>
		<p><?php esc_html_e( 'IndustryPress uses the WordPress Customizer for live, native theme settings.', 'industrypress' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( industrypress_get_customizer_url() ); ?>"><?php esc_html_e( 'Open Theme Settings', 'industrypress' ); ?></a></p>
	</div>
	<?php
}

/**
 * Add a direct settings link to the theme card.
 *
 * @param array $actions Theme card actions.
 * @return array
 */
function industrypress_theme_action_links( $actions ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		$actions['industrypress-dashboard'] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'admin.php?page=industrypress-dashboard' ) ),
			esc_html__( 'Theme Dashboard', 'industrypress' )
		);
	}
	return $actions;
}
add_filter( 'theme_action_links_industrypress', 'industrypress_theme_action_links' );
