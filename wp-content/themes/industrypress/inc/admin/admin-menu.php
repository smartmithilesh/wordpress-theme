<?php
/**
 * Dashboard admin page, navigation shell and notices.
 *
 * IndustryPress adds a single page under Appearance, as the WordPress.org
 * theme guidelines allow. The sections of the dashboard are tabs inside that
 * page, shown in the dashboard's own sidebar.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the dashboard page.
 */
function industrypress_add_dashboard_page() {
	$hook                                = add_theme_page(
		__( 'IndustryPress Theme Options', 'industrypress' ),
		__( 'IndustryPress', 'industrypress' ),
		'edit_theme_options',
		'industrypress',
		'industrypress_render_dashboard_page'
	);
	$GLOBALS['industrypress_admin_hook'] = $hook;
}
add_action( 'admin_menu', 'industrypress_add_dashboard_page' );

/**
 * Current dashboard tab.
 *
 * @return string
 */
function industrypress_current_admin_page() {
	$pages = industrypress_admin_pages();
	$tab   = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Navigation only.
	return isset( $pages[ $tab ] ) ? $tab : 'dashboard';
}

/**
 * Render the dashboard page.
 */
function industrypress_render_dashboard_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage theme settings.', 'industrypress' ) );
	}

	$pages   = industrypress_admin_pages();
	$current = industrypress_current_admin_page();
	$page    = $pages[ $current ];
	?>
	<div class="wrap ip-wrap">
		<h1 class="screen-reader-text"><?php esc_html_e( 'IndustryPress Theme Options', 'industrypress' ); ?></h1>
		<div class="ip-shell">
			<aside class="ip-sidebar">
				<div class="ip-brand">
					<span class="ip-brand-mark" aria-hidden="true">IP</span>
					<span>
						<strong>IndustryPress</strong>
						<small>
							<?php
							/* translators: %s: theme version. */
							echo esc_html( sprintf( __( 'Version %s', 'industrypress' ), INDUSTRYPRESS_VERSION ) );
							?>
						</small>
					</span>
				</div>
				<button type="button" class="ip-nav-toggle" aria-expanded="false" aria-controls="ip-nav" data-ip-nav-toggle>
					<span class="dashicons dashicons-menu-alt" aria-hidden="true"></span>
					<?php echo esc_html( $page['title'] ); ?>
				</button>
				<nav class="ip-nav" id="ip-nav" aria-label="<?php esc_attr_e( 'Theme options', 'industrypress' ); ?>">
					<ul>
						<?php foreach ( $pages as $slug => $item ) : ?>
							<li>
								<a class="ip-nav-link<?php echo $slug === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( industrypress_admin_url( $slug ) ); ?>"<?php echo $slug === $current ? ' aria-current="page"' : ''; ?>>
									<span class="dashicons <?php echo esc_attr( $item['icon'] ); ?>" aria-hidden="true"></span>
									<span><?php echo esc_html( $item['title'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			</aside>
			<main class="ip-main" id="ip-main">
				<header class="ip-topbar">
					<div>
						<p class="ip-kicker"><?php esc_html_e( 'IndustryPress', 'industrypress' ); ?></p>
						<h2 class="ip-page-title"><?php echo esc_html( $page['title'] ); ?></h2>
						<?php if ( ! empty( $page['description'] ) ) : ?>
							<p class="ip-page-description"><?php echo esc_html( $page['description'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="ip-topbar-actions">
						<div class="ip-search" data-ip-search>
							<label class="screen-reader-text" for="ip-search-input"><?php esc_html_e( 'Search settings', 'industrypress' ); ?></label>
							<span class="dashicons dashicons-search" aria-hidden="true"></span>
							<input type="search" id="ip-search-input" placeholder="<?php esc_attr_e( 'Search all settings…', 'industrypress' ); ?>" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="ip-search-results" aria-autocomplete="list">
							<ul class="ip-search-results" id="ip-search-results" role="listbox" hidden></ul>
						</div>
						<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View site', 'industrypress' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'industrypress' ); ?></span></a>
					</div>
				</header>
				<div class="ip-notices">
					<?php // Core scripts move notices printed anywhere on the page to just after this marker. ?>
					<hr class="wp-header-end">
					<?php industrypress_render_admin_notices(); ?>
				</div>
				<div class="ip-content">
					<?php
					if ( ! empty( $page['render'] ) && is_callable( $page['render'] ) ) {
						call_user_func( $page['render'] );
					} else {
						industrypress_render_settings_forms( $current );
					}
					?>
				</div>
			</main>
		</div>
	</div>
	<?php
}

/**
 * Print save confirmations, validation warnings and action results.
 */
function industrypress_render_admin_notices() {
	// "Settings saved" and validation warnings from options.php.
	foreach ( industrypress_get_registered_options() as $option ) {
		settings_errors( $option );
	}
	settings_errors( 'general' );

	$code     = isset( $_GET['ip-notice'] ) ? sanitize_key( wp_unslash( $_GET['ip-notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
	$messages = industrypress_notice_messages();
	if ( isset( $messages[ $code ] ) ) {
		printf(
			'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
			esc_attr( $messages[ $code ][0] ),
			esc_html( $messages[ $code ][1] )
		);
	}
}

/**
 * Add the dashboard link to the theme card on Appearance › Themes.
 *
 * @param array $actions Theme actions.
 * @return array
 */
function industrypress_theme_action_links( $actions ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		$actions['industrypress'] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( industrypress_admin_url() ),
			esc_html__( 'Theme Options', 'industrypress' )
		);
	}
	return $actions;
}
add_filter( 'theme_action_links_industrypress', 'industrypress_theme_action_links' );

/**
 * Remove the notice query argument from the address bar after display so a
 * refresh does not repeat it.
 *
 * @param array $args Removable query arguments.
 * @return array
 */
function industrypress_removable_query_args( $args ) {
	$args[] = 'ip-notice';
	return $args;
}
add_filter( 'removable_query_args', 'industrypress_removable_query_args' );
