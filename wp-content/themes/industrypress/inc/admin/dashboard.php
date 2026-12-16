<?php
/**
 * Dashboard overview, Tools and Documentation pages.
 *
 * The overview only reports facts read from WordPress (settings, menus,
 * widgets, versions). It shows no invented statistics.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configuration checks shown on the overview.
 *
 * @return array[] Each: title, status (ok|attention|off), detail, link, link_label.
 */
function industrypress_configuration_status() {
	$settings  = industrypress_get_settings();
	$sections  = (array) $settings['homepage_sections'];
	$enabled   = count( array_filter( wp_list_pluck( $sections, 'enabled' ) ) );
	$locations = get_nav_menu_locations();
	$layout    = (array) $settings['header_layout'];
	$elements  = 0;
	foreach ( $layout as $row ) {
		foreach ( (array) $row as $zone ) {
			$elements += count( (array) $zone );
		}
	}

	$footer_widgets = 0;
	$footer_layouts = industrypress_footer_layouts();
	$footer_columns = isset( $footer_layouts[ $settings['footer_columns_layout'] ] ) ? count( $footer_layouts[ $settings['footer_columns_layout'] ] ) : 3;
	for ( $i = 1; $i <= $footer_columns; $i++ ) {
		if ( is_active_sidebar( 'footer-' . $i ) ) {
			++$footer_widgets;
		}
	}

	$status = array();

	if ( ! $settings['homepage_builder_enabled'] ) {
		$status['homepage'] = array( __( 'Homepage', 'industrypress' ), 'off', __( 'The homepage builder is off. The front page follows Settings › Reading.', 'industrypress' ) );
	} elseif ( ! $enabled ) {
		$status['homepage'] = array( __( 'Homepage', 'industrypress' ), 'attention', __( 'No homepage sections are enabled.', 'industrypress' ) );
	} else {
		/* translators: 1: enabled sections, 2: total sections. */
		$status['homepage'] = array( __( 'Homepage', 'industrypress' ), 'ok', sprintf( _n( '%1$d of %2$d section enabled.', '%1$d of %2$d sections enabled.', $sections ? count( $sections ) : 1, 'industrypress' ), $enabled, count( $sections ) ) );
	}
	$status['homepage'][] = industrypress_admin_url( 'homepage' );
	$status['homepage'][] = __( 'Edit homepage', 'industrypress' );

	$header_issues = array();
	if ( ! has_custom_logo() && ! $settings['show_site_title'] ) {
		$header_issues[] = __( 'no logo and the site title is hidden', 'industrypress' );
	}
	if ( empty( $locations['primary'] ) ) {
		$header_issues[] = __( 'no menu is assigned to Primary Navigation', 'industrypress' );
	}
	$status['header'] = $header_issues
		/* translators: %s: list of issues. */
		? array( __( 'Header', 'industrypress' ), 'attention', ucfirst( sprintf( __( '%s.', 'industrypress' ), implode( '; ', $header_issues ) ) ) )
		/* translators: %d: number of elements. */
		: array( __( 'Header', 'industrypress' ), 'ok', sprintf( _n( '%d element placed, primary menu assigned.', '%d elements placed, primary menu assigned.', $elements, 'industrypress' ), $elements ) );
	$status['header'][] = empty( $locations['primary'] ) ? admin_url( 'nav-menus.php?action=locations' ) : industrypress_admin_url( 'header' );
	$status['header'][] = empty( $locations['primary'] ) ? __( 'Assign menus', 'industrypress' ) : __( 'Configure header', 'industrypress' );

	if ( ! $settings['footer_enabled'] ) {
		$status['footer'] = array( __( 'Footer', 'industrypress' ), 'off', __( 'The footer is turned off.', 'industrypress' ) );
	} else {
		/* translators: 1: number of columns with widgets, 2: number of columns. */
		$status['footer'] = array( __( 'Footer', 'industrypress' ), $footer_widgets ? 'ok' : 'attention', sprintf( __( '%1$d of %2$d widget columns have widgets.', 'industrypress' ), $footer_widgets, $footer_columns ) );
	}
	$status['footer'][] = $footer_widgets || ! $settings['footer_enabled'] ? industrypress_admin_url( 'footer' ) : admin_url( 'widgets.php' );
	$status['footer'][] = $footer_widgets || ! $settings['footer_enabled'] ? __( 'Configure footer', 'industrypress' ) : __( 'Add widgets', 'industrypress' );

	$layout_label = 'boxed' === $settings['site_layout'] ? __( 'Boxed', 'industrypress' ) : __( 'Full width', 'industrypress' );
	$sidebars     = industrypress_choices( 'sidebar' );
	/* translators: 1: Boxed or Full width, 2: width in pixels, 3: sidebar position. */
	$status['layout'] = array( __( 'Active layout', 'industrypress' ), 'ok', sprintf( __( '%1$s, %2$dpx wide, sidebar: %3$s.', 'industrypress' ), $layout_label, $settings['website_width'], $sidebars[ $settings['sidebar_position'] ] ), industrypress_admin_url( 'general' ), __( 'Change layout', 'industrypress' ) );

	$status['toolkit'] = industrypress_toolkit_active()
		? array( __( 'IndustryPress Toolkit', 'industrypress' ), 'ok', __( 'Active: Advertisement Manager and share buttons are available.', 'industrypress' ), industrypress_admin_url( 'advertisement' ), __( 'Manage advertisements', 'industrypress' ) )
		: array( __( 'IndustryPress Toolkit', 'industrypress' ), 'off', __( 'Optional plugin, not active. Needed only for the Advertisement Manager and share buttons.', 'industrypress' ), industrypress_admin_url( 'advertisement' ), __( 'Learn more', 'industrypress' ) );

	return $status;
}

/**
 * Overview page.
 */
function industrypress_render_overview_page() {
	$theme   = wp_get_theme( get_template() );
	$status  = industrypress_configuration_status();
	$actions = array(
		array( 'dashicons-admin-customizer', __( 'Customize website', 'industrypress' ), __( 'Live preview of colors, layout and identity', 'industrypress' ), admin_url( 'customize.php?autofocus[panel]=industrypress' ) ),
		array( 'dashicons-layout', __( 'Edit homepage settings', 'industrypress' ), __( 'Add, reorder and configure sections', 'industrypress' ), industrypress_admin_url( 'homepage' ) ),
		array( 'dashicons-table-row-before', __( 'Configure header', 'industrypress' ), __( 'Drag-and-drop header builder', 'industrypress' ), industrypress_admin_url( 'header' ) ),
		array( 'dashicons-table-row-after', __( 'Configure footer', 'industrypress' ), __( 'Columns, copyright and colors', 'industrypress' ), industrypress_admin_url( 'footer' ) ),
		array( 'dashicons-megaphone', __( 'Manage advertisements', 'industrypress' ), __( 'Header, homepage, article and sidebar placements', 'industrypress' ), industrypress_admin_url( 'advertisement' ) ),
		array( 'dashicons-upload', __( 'Import settings', 'industrypress' ), __( 'Restore from a JSON export', 'industrypress' ), industrypress_admin_url( 'import' ) . '#ip-import' ),
	);
	$labels  = array(
		'ok'        => __( 'Configured', 'industrypress' ),
		'attention' => __( 'Needs attention', 'industrypress' ),
		'off'       => __( 'Off', 'industrypress' ),
	);
	?>
	<div class="ip-overview">
		<section class="ip-hero">
			<div>
				<p class="ip-kicker"><?php esc_html_e( 'Active theme', 'industrypress' ); ?></p>
				<h3><?php echo esc_html( $theme->get( 'Name' ) ); ?> <span class="ip-version"><?php echo esc_html( $theme->get( 'Version' ) ); ?></span></h3>
				<p>
					<?php
					if ( get_template() === get_stylesheet() ) {
						esc_html_e( 'Active as the site theme.', 'industrypress' );
					} else {
						/* translators: %s: child theme name. */
						echo esc_html( sprintf( __( 'Active through the child theme %s.', 'industrypress' ), wp_get_theme()->get( 'Name' ) ) );
					}
					?>
				</p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ip-hero-actions">
				<?php wp_nonce_field( 'industrypress_export' ); ?>
				<input type="hidden" name="action" value="industrypress_export">
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Customize website', 'industrypress' ); ?></a>
				<button type="submit" class="button"><?php esc_html_e( 'Export settings', 'industrypress' ); ?></button>
			</form>
		</section>

		<h3 class="ip-heading"><?php esc_html_e( 'Quick actions', 'industrypress' ); ?></h3>
		<div class="ip-actions">
			<?php foreach ( $actions as $action ) : ?>
				<a class="ip-action" href="<?php echo esc_url( $action[3] ); ?>">
					<span class="ip-action-icon dashicons <?php echo esc_attr( $action[0] ); ?>" aria-hidden="true"></span>
					<span><strong><?php echo esc_html( $action[1] ); ?></strong><small><?php echo esc_html( $action[2] ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="ip-grid ip-grid-overview">
			<section class="ip-panel">
				<div class="ip-panel-head"><h3><?php esc_html_e( 'Configuration status', 'industrypress' ); ?></h3></div>
				<ul class="ip-status">
					<?php foreach ( $status as $item ) : ?>
						<li class="ip-status-item is-<?php echo esc_attr( $item[1] ); ?>">
							<span class="ip-status-dot" aria-hidden="true"></span>
							<span class="ip-status-text">
								<strong><?php echo esc_html( $item[0] ); ?></strong>
								<span class="ip-status-badge"><?php echo esc_html( $labels[ $item[1] ] ); ?></span>
								<small><?php echo esc_html( $item[2] ); ?></small>
							</span>
							<a href="<?php echo esc_url( $item[3] ); ?>"><?php echo esc_html( $item[4] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
			<div class="ip-stack">
				<section class="ip-panel">
					<div class="ip-panel-head"><h3><?php esc_html_e( 'Available tools', 'industrypress' ); ?></h3></div>
					<ul class="ip-links">
						<li><a href="<?php echo esc_url( industrypress_admin_url( 'import' ) ); ?>"><?php esc_html_e( 'Import / export settings', 'industrypress' ); ?></a></li>
						<li><a href="<?php echo esc_url( industrypress_admin_url( 'tools' ) ); ?>"><?php esc_html_e( 'Reset sections or all settings', 'industrypress' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Menus', 'industrypress' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Widgets', 'industrypress' ); ?></a></li>
						<li><a href="<?php echo esc_url( admin_url( 'site-health.php' ) ); ?>"><?php esc_html_e( 'Site Health', 'industrypress' ); ?></a></li>
					</ul>
				</section>
				<section class="ip-panel">
					<div class="ip-panel-head"><h3><?php esc_html_e( 'Documentation & support', 'industrypress' ); ?></h3></div>
					<ul class="ip-links">
						<li><a href="<?php echo esc_url( industrypress_admin_url( 'documentation' ) ); ?>"><?php esc_html_e( 'IndustryPress documentation', 'industrypress' ); ?></a></li>
						<li><a href="https://wordpress.org/documentation/article/appearance-menus-screen/" target="_blank" rel="noopener"><?php esc_html_e( 'WordPress guide: menus', 'industrypress' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'industrypress' ); ?></span></a></li>
						<li><a href="https://wordpress.org/documentation/article/manage-wordpress-widgets/" target="_blank" rel="noopener"><?php esc_html_e( 'WordPress guide: widgets', 'industrypress' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'industrypress' ); ?></span></a></li>
						<?php if ( $theme->get( 'ThemeURI' ) ) : ?>
							<li><a href="<?php echo esc_url( $theme->get( 'ThemeURI' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Theme homepage', 'industrypress' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'industrypress' ); ?></span></a></li>
						<?php endif; ?>
						<?php if ( $theme->get( 'AuthorURI' ) ) : ?>
							<li><a href="<?php echo esc_url( $theme->get( 'AuthorURI' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Theme support (author site)', 'industrypress' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'industrypress' ); ?></span></a></li>
						<?php endif; ?>
					</ul>
				</section>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Tools page.
 */
function industrypress_render_tools_page() {
	global $wp_version;
	$pages = industrypress_admin_pages();
	?>
	<div class="ip-grid ip-grid-2">
		<section class="ip-panel">
			<div class="ip-panel-head">
				<h2><?php esc_html_e( 'Reset a section', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Restore the default values of one dashboard page. Other pages are not changed.', 'industrypress' ); ?></p>
			</div>
			<div class="ip-panel-body">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ip-inline-form">
					<?php wp_nonce_field( 'industrypress_reset_sections' ); ?>
					<input type="hidden" name="action" value="industrypress_reset_sections">
					<input type="hidden" name="ip_page" value="tools">
					<label for="ip-reset-page" class="screen-reader-text"><?php esc_html_e( 'Section to reset', 'industrypress' ); ?></label>
					<select id="ip-reset-page" name="ip_sections">
						<?php foreach ( $pages as $slug => $page ) : ?>
							<?php $ids = array_keys( industrypress_get_page_sections( $slug ) ); ?>
							<?php if ( $ids ) : ?>
								<option value="<?php echo esc_attr( implode( ',', $ids ) ); ?>"><?php echo esc_html( $page['title'] ); ?></option>
							<?php endif; ?>
						<?php endforeach; ?>
					</select>
					<button type="submit" class="button" data-ip-confirm="<?php esc_attr_e( 'Reset the selected section to its defaults?', 'industrypress' ); ?>"><?php esc_html_e( 'Reset section', 'industrypress' ); ?></button>
				</form>
			</div>
		</section>
		<section class="ip-panel ip-panel-danger">
			<div class="ip-panel-head">
				<h2><?php esc_html_e( 'Reset all settings', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Restore every IndustryPress setting to its default value. Posts, menus, widgets and images are not affected. Consider exporting first.', 'industrypress' ); ?></p>
			</div>
			<div class="ip-panel-body">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'industrypress_reset_all' ); ?>
					<input type="hidden" name="action" value="industrypress_reset_all">
					<p><label class="ip-check"><input type="checkbox" name="ip_confirm" value="1" required> <?php esc_html_e( 'I understand all theme settings will be reset.', 'industrypress' ); ?></label></p>
					<button type="submit" class="button button-link-delete"><?php esc_html_e( 'Reset all settings', 'industrypress' ); ?></button>
				</form>
			</div>
		</section>
		<section class="ip-panel">
			<div class="ip-panel-head">
				<h2><?php esc_html_e( 'Backup', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Download or restore all settings as JSON.', 'industrypress' ); ?></p>
			</div>
			<div class="ip-panel-body">
				<a class="button" href="<?php echo esc_url( industrypress_admin_url( 'import' ) ); ?>"><?php esc_html_e( 'Open Import / Export', 'industrypress' ); ?></a>
			</div>
		</section>
		<section class="ip-panel">
			<div class="ip-panel-head">
				<h2><?php esc_html_e( 'Environment', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Useful when asking for support. Read from this server.', 'industrypress' ); ?></p>
			</div>
			<div class="ip-panel-body">
				<table class="widefat striped ip-table">
					<tbody>
						<tr><th scope="row"><?php esc_html_e( 'Theme version', 'industrypress' ); ?></th><td><?php echo esc_html( INDUSTRYPRESS_VERSION ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'WordPress version', 'industrypress' ); ?></th><td><?php echo esc_html( $wp_version ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'PHP version', 'industrypress' ); ?></th><td><?php echo esc_html( PHP_VERSION ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Child theme', 'industrypress' ); ?></th><td><?php echo get_template() === get_stylesheet() ? esc_html__( 'No', 'industrypress' ) : esc_html( wp_get_theme()->get( 'Name' ) ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'IndustryPress Toolkit', 'industrypress' ); ?></th><td><?php echo industrypress_toolkit_active() ? esc_html( INDUSTRYPRESS_TOOLKIT_VERSION ) : esc_html__( 'Not active', 'industrypress' ); ?></td></tr>
						<tr><th scope="row"><?php esc_html_e( 'Settings size', 'industrypress' ); ?></th><td><?php echo esc_html( size_format( strlen( (string) wp_json_encode( get_option( INDUSTRYPRESS_OPTION, array() ) ) ) ) ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</section>
	</div>
	<?php
}

/**
 * Documentation page.
 */
function industrypress_render_documentation_page() {
	$topics = array(
		array(
			__( 'Getting started', 'industrypress' ),
			array(
				__( 'Set your logo and site icon in Appearance › Customize › Site Identity.', 'industrypress' ),
				__( 'Create menus in Appearance › Menus and assign them to the Primary, Secondary and Footer Navigation locations.', 'industrypress' ),
				__( 'Build the front page in Homepage Builder. It replaces the front page whether Settings › Reading shows latest posts or a static page.', 'industrypress' ),
				__( 'Choose colors and fonts in Colors & Styling and Typography.', 'industrypress' ),
			),
		),
		array(
			__( 'Saving and resetting', 'industrypress' ),
			array(
				__( 'Each page saves only its own settings. A message confirms the save, and invalid values are reported and left unchanged.', 'industrypress' ),
				__( 'The circular arrow next to a setting restores its default in the form; save to keep it. "Reset section" restores a whole page immediately.', 'industrypress' ),
				__( 'Settings marked for live preview also appear in Appearance › Customize › IndustryPress.', 'industrypress' ),
			),
		),
		array(
			__( 'Header Builder', 'industrypress' ),
			array(
				__( 'Drag elements between the left, center and right zones of each row, or use an element\'s Move menu with the keyboard.', 'industrypress' ),
				__( 'The device buttons on an element hide it on desktop, tablet or mobile.', 'industrypress' ),
				__( 'Phones use the Mobile header layout. Choose "Builder rows" to use your builder layout on phones too.', 'industrypress' ),
			),
		),
		array(
			__( 'Homepage Builder', 'industrypress' ),
			array(
				__( 'Popular, Trending and Most Commented are ranked by comment count; the theme does not track visits.', 'industrypress' ),
				__( "Editor's Picks and Sponsored sections show posts with a tag (editors-pick and sponsored by default).", 'industrypress' ),
				__( 'Video News shows posts using the Video post format.', 'industrypress' ),
				__( '"Do not repeat posts" stops a story appearing in two sections.', 'industrypress' ),
			),
		),
		array(
			__( 'Per-post options', 'industrypress' ),
			array(
				__( 'The "IndustryPress layout" box in the post editor overrides the article layout and sidebar for one post.', 'industrypress' ),
				__( 'Categories can have an image (Posts › Categories), shown on the category archive.', 'industrypress' ),
			),
		),
		array(
			__( 'Advertisements and sharing', 'industrypress' ),
			array(
				__( 'The theme provides advertisement placements and a Header Banner widget area. Script-based ad code and share buttons are handled by the optional IndustryPress Toolkit plugin.', 'industrypress' ),
				__( 'Developers can output content at any placement with the industrypress_ad_slot action.', 'industrypress' ),
			),
		),
		array(
			__( 'Privacy', 'industrypress' ),
			array(
				__( 'IndustryPress makes no external requests, loads no third-party fonts or scripts and collects no data.', 'industrypress' ),
			),
		),
	);
	?>
	<div class="ip-grid ip-grid-2">
		<?php foreach ( $topics as $topic ) : ?>
			<section class="ip-panel">
				<div class="ip-panel-head"><h2><?php echo esc_html( $topic[0] ); ?></h2></div>
				<div class="ip-panel-body">
					<ul class="ip-list">
						<?php foreach ( $topic[1] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
}
