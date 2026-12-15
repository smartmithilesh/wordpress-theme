<?php
/**
 * Theme dashboard settings link.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add one IndustryPress settings page beneath Appearance.
 */
function industrypress_add_admin_page() {
	add_theme_page(
		esc_html__( 'IndustryPress Settings', 'industrypress' ),
		esc_html__( 'IndustryPress Settings', 'industrypress' ),
		'edit_theme_options',
		'industrypress-settings',
		'industrypress_render_admin_page'
	);
}
add_action( 'admin_menu', 'industrypress_add_admin_page' );

/**
 * Render the dashboard settings page.
 */
function industrypress_render_admin_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage theme settings.', 'industrypress' ) );
	}

	$customizer_url = add_query_arg(
		array(
			'url'                 => rawurlencode( home_url( '/' ) ),
			'autofocus[section]'  => 'industrypress_editorial',
			'return'          => rawurlencode( admin_url( 'themes.php?page=industrypress-settings' ) ),
		),
		admin_url( 'customize.php' )
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'IndustryPress Settings', 'industrypress' ); ?></h1>
		<p><?php esc_html_e( 'Manage the theme with the WordPress Customizer.', 'industrypress' ); ?></p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( $customizer_url ); ?>">
				<?php esc_html_e( 'Open Theme Settings', 'industrypress' ); ?>
			</a>
		</p>
	</div>
	<?php
}

/**
 * Add a direct settings link to the theme card in Appearance > Themes.
 *
 * @param array<string, string> $actions Theme card actions.
 * @return array<string, string>
 */
function industrypress_theme_action_links( $actions ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		$actions['industrypress-settings'] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'themes.php?page=industrypress-settings' ) ),
			esc_html__( 'Theme Settings', 'industrypress' )
		);
	}
	return $actions;
}
add_filter( 'theme_action_links_industrypress', 'industrypress_theme_action_links' );
