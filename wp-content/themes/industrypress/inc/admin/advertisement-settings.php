<?php
/**
 * Advertisement placements (theme side).
 *
 * The theme defines *where* advertisements can appear and fires the
 * `industrypress_ad_slot` action at each placement. It does not store or output
 * advertisement code itself: code that may contain scripts is plugin
 * territory, so the optional IndustryPress Toolkit plugin provides the
 * Advertisement Manager settings and hooks into these placements.
 *
 * Without the plugin, the Header Banner widget area and the homepage
 * Advertisement section still let site owners place banners using core
 * widgets and HTML.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Advertisement placements fired by the theme.
 *
 * @return array id => array( label, description )
 */
function industrypress_ad_placements() {
	return array(
		'header'           => array( __( 'Header banner', 'industrypress' ), __( 'Inside the header, where the Advertisement element is placed in the Header Builder.', 'industrypress' ) ),
		'homepage_top'     => array( __( 'Homepage top', 'industrypress' ), __( 'Above the first homepage section.', 'industrypress' ) ),
		'homepage_between' => array( __( 'Homepage between sections', 'industrypress' ), __( 'Between homepage sections, repeating every N sections.', 'industrypress' ) ),
		'homepage_section' => array( __( 'Homepage advertisement section', 'industrypress' ), __( 'Inside each Advertisement section added in the Homepage Builder.', 'industrypress' ) ),
		'sidebar'          => array( __( 'Sidebar', 'industrypress' ), __( 'At the top of the sidebar.', 'industrypress' ) ),
		'before_content'   => array( __( 'Before article content', 'industrypress' ), __( 'Between the article header and the text.', 'industrypress' ) ),
		'after_content'    => array( __( 'After article content', 'industrypress' ), __( 'After the article text, before tags and the author box.', 'industrypress' ) ),
		'in_content'       => array( __( 'Between article paragraphs', 'industrypress' ), __( 'After a chosen paragraph of the article text.', 'industrypress' ) ),
		'footer'           => array( __( 'Footer', 'industrypress' ), __( 'Above the footer widgets.', 'industrypress' ) ),
	);
}

/**
 * Output an advertisement placement.
 *
 * Fires `industrypress_ad_slot` and wraps whatever is printed in a labelled
 * container. Nothing is printed when no callback outputs anything.
 *
 * @param string $placement Placement id.
 * @param array  $context   Extra context passed to callbacks.
 */
function industrypress_ad_slot( $placement, $context = array() ) {
	ob_start();
	if ( 'header' === $placement && is_active_sidebar( 'header-banner' ) ) {
		dynamic_sidebar( 'header-banner' );
	}

	/**
	 * Fires at an advertisement placement.
	 *
	 * @param string $placement Placement id (see industrypress_ad_placements()).
	 * @param array  $context   Context, such as the homepage section index.
	 */
	do_action( 'industrypress_ad_slot', $placement, $context );
	$output = trim( ob_get_clean() );

	if ( '' === $output ) {
		return;
	}

	printf(
		'<div class="ip-ad ip-ad--%1$s">%2$s</div>',
		esc_attr( sanitize_html_class( $placement ) ),
		$output // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by each callback; core widgets escape their own output.
	);
}

/**
 * Print the header advertisement saved by IndustryPress 1.0 (a Customizer
 * textarea) in the header placement. Filtered exactly as before. When the
 * IndustryPress Toolkit plugin is active it takes over this content.
 *
 * @param string $placement Placement id.
 */
function industrypress_legacy_header_ad( $placement ) {
	if ( 'header' !== $placement || industrypress_toolkit_active() ) {
		return;
	}
	$html = get_theme_mod( 'industrypress_header_ad', '' );
	if ( $html ) {
		echo wp_kses_post( $html );
	}
}
add_action( 'industrypress_ad_slot', 'industrypress_legacy_header_ad', 5 );

/**
 * Advertisement Manager page shown while the companion plugin is inactive.
 */
function industrypress_render_advertisement_placeholder() {
	$plugin_file = 'industrypress-toolkit/industrypress-toolkit.php';
	$installed   = file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );
	?>
	<section class="ip-panel">
		<div class="ip-panel-head">
			<h2><?php esc_html_e( 'Advertisement Manager', 'industrypress' ); ?></h2>
			<p><?php esc_html_e( 'Advertisement code can contain scripts, so WordPress.org treats managing it as plugin functionality. IndustryPress therefore provides the placements and the optional, free IndustryPress Toolkit plugin provides the manager. The theme works fully without it.', 'industrypress' ); ?></p>
		</div>
		<div class="ip-panel-body">
			<?php if ( $installed && current_user_can( 'activate_plugins' ) ) : ?>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin_file ) ), 'activate-plugin_' . $plugin_file ) ); ?>"><?php esc_html_e( 'Activate IndustryPress Toolkit', 'industrypress' ); ?></a>
				</p>
			<?php elseif ( ! $installed ) : ?>
				<p><?php esc_html_e( 'The IndustryPress Toolkit plugin is not installed. You can still place banners without it:', 'industrypress' ); ?></p>
			<?php endif; ?>
			<h3><?php esc_html_e( 'Without the plugin', 'industrypress' ); ?></h3>
			<ul class="ip-list">
				<li>
					<?php esc_html_e( 'Add an Image or Custom HTML widget to the Header Banner widget area, and place the Advertisement element in the Header Builder.', 'industrypress' ); ?>
					<a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Open Widgets', 'industrypress' ); ?></a>
				</li>
				<li>
					<?php esc_html_e( 'Add an Advertisement section in the Homepage Builder and paste banner HTML into it.', 'industrypress' ); ?>
					<a href="<?php echo esc_url( industrypress_admin_url( 'homepage' ) ); ?>"><?php esc_html_e( 'Open Homepage Builder', 'industrypress' ); ?></a>
				</li>
				<li><?php esc_html_e( 'Add widgets to the Main Sidebar for sidebar banners.', 'industrypress' ); ?></li>
			</ul>
			<h3><?php esc_html_e( 'Placements the theme provides', 'industrypress' ); ?></h3>
			<table class="widefat striped ip-table">
				<thead><tr><th><?php esc_html_e( 'Placement', 'industrypress' ); ?></th><th><?php esc_html_e( 'Location', 'industrypress' ); ?></th></tr></thead>
				<tbody>
					<?php foreach ( industrypress_ad_placements() as $placement ) : ?>
						<tr><td><?php echo esc_html( $placement[0] ); ?></td><td><?php echo esc_html( $placement[1] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</section>
	<?php
}
