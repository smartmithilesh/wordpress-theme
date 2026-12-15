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

	$industrypress_post_counts = wp_count_posts( 'post' );
	$industrypress_categories  = wp_count_terms( array( 'taxonomy' => 'category', 'hide_empty' => false ) );
	$industrypress_categories  = is_wp_error( $industrypress_categories ) ? 0 : (int) $industrypress_categories;
	?>
	<div class="wrap industrypress-product">
		<div class="industrypress-product-header">
			<div>
				<p class="industrypress-eyebrow"><?php esc_html_e( 'IndustryPress workspace', 'industrypress' ); ?></p>
				<h1><?php esc_html_e( 'Good morning', 'industrypress' ); ?></h1>
				<p><?php esc_html_e( 'Your publication is ready for the next story.', 'industrypress' ); ?></p>
			</div>
			<div class="industrypress-header-actions">
				<a class="industrypress-button industrypress-button-secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View website', 'industrypress' ); ?></a>
				<a class="industrypress-button industrypress-button-primary" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Create article', 'industrypress' ); ?></a>
			</div>
		</div>

		<section class="industrypress-stats" aria-label="<?php esc_attr_e( 'Publication overview', 'industrypress' ); ?>">
			<a class="industrypress-stat" href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><span><?php esc_html_e( 'Published', 'industrypress' ); ?></span><strong><?php echo esc_html( number_format_i18n( (int) $industrypress_post_counts->publish ) ); ?></strong><small><?php esc_html_e( 'Live articles', 'industrypress' ); ?></small></a>
			<a class="industrypress-stat" href="<?php echo esc_url( admin_url( 'edit.php?post_status=draft&post_type=post' ) ); ?>"><span><?php esc_html_e( 'Drafts', 'industrypress' ); ?></span><strong><?php echo esc_html( number_format_i18n( (int) $industrypress_post_counts->draft ) ); ?></strong><small><?php esc_html_e( 'In progress', 'industrypress' ); ?></small></a>
			<a class="industrypress-stat" href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=category' ) ); ?>"><span><?php esc_html_e( 'Categories', 'industrypress' ); ?></span><strong><?php echo esc_html( number_format_i18n( $industrypress_categories ) ); ?></strong><small><?php esc_html_e( 'Organized topics', 'industrypress' ); ?></small></a>
		</section>

		<div class="industrypress-product-grid">
			<section class="industrypress-panel industrypress-panel-wide">
				<div class="industrypress-panel-heading"><div><p class="industrypress-kicker"><?php esc_html_e( 'Publishing', 'industrypress' ); ?></p><h2><?php esc_html_e( 'Build your publication', 'industrypress' ); ?></h2></div></div>
				<div class="industrypress-workflow">
					<a href="<?php echo esc_url( industrypress_get_customizer_url() ); ?>"><span class="industrypress-icon" aria-hidden="true">&#9881;</span><span><strong><?php esc_html_e( 'Brand & layout', 'industrypress' ); ?></strong><small><?php esc_html_e( 'Colors, homepage, ticker, and ads', 'industrypress' ); ?></small></span><span class="industrypress-arrow" aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><span class="industrypress-icon" aria-hidden="true">&#9776;</span><span><strong><?php esc_html_e( 'Navigation', 'industrypress' ); ?></strong><small><?php esc_html_e( 'Manage primary and footer menus', 'industrypress' ); ?></small></span><span class="industrypress-arrow" aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><span class="industrypress-icon" aria-hidden="true">&#9638;</span><span><strong><?php esc_html_e( 'Sections & widgets', 'industrypress' ); ?></strong><small><?php esc_html_e( 'Customize sidebar and footer areas', 'industrypress' ); ?></small></span><span class="industrypress-arrow" aria-hidden="true">&rarr;</span></a>
					<a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><span class="industrypress-icon" aria-hidden="true">&#8962;</span><span><strong><?php esc_html_e( 'Homepage', 'industrypress' ); ?></strong><small><?php esc_html_e( 'Set your front page and posts page', 'industrypress' ); ?></small></span><span class="industrypress-arrow" aria-hidden="true">&rarr;</span></a>
				</div>
			</section>
			<aside class="industrypress-panel">
				<div class="industrypress-panel-heading"><div><p class="industrypress-kicker"><?php esc_html_e( 'System', 'industrypress' ); ?></p><h2><?php esc_html_e( 'Theme status', 'industrypress' ); ?></h2></div></div>
				<ul class="industrypress-status-list">
					<li><span><?php esc_html_e( 'Theme', 'industrypress' ); ?></span><strong>IndustryPress <?php echo esc_html( INDUSTRYPRESS_VERSION ); ?></strong></li>
					<li><span><?php esc_html_e( 'WordPress', 'industrypress' ); ?></span><strong><?php echo esc_html( get_bloginfo( 'version' ) ); ?></strong></li>
				</ul>
				<a class="industrypress-text-link" href="<?php echo esc_url( admin_url( 'site-health.php' ) ); ?>"><?php esc_html_e( 'Open Site Health', 'industrypress' ); ?> &rarr;</a>
			</aside>
		</div>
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
