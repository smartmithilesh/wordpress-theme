<?php
/**
 * Header rendering from the Header Builder layout.
 *
 * Desktop and tablet use the builder rows. Phones use the mobile header
 * (compact or centered), unless "Builder rows" is chosen for phones too.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Primary menu markup, built once per request and reused by the mobile menu.
 *
 * @param string $menu_id Menu element id.
 * @return string
 */
function industrypress_primary_menu_html( $menu_id = 'primary-menu' ) {
	static $html = null;
	if ( null === $html ) {
		$html = (string) wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_id'        => '__IP_MENU_ID__',
				'menu_class'     => 'ip-menu primary-menu',
				'container'      => false,
				'fallback_cb'    => 'industrypress_fallback_menu',
				'echo'           => false,
			)
		);
	}
	$menu = str_replace( '__IP_MENU_ID__', esc_attr( $menu_id ), $html );
	if ( 'primary-menu' !== $menu_id ) {
		// The second copy (mobile menu) must not repeat the menu item ids.
		$menu = preg_replace( '/<li id="menu-item-\d+"/', '<li', $menu );
	}
	return $menu;
}

/**
 * Secondary menu markup.
 *
 * @param string $menu_id Menu element id.
 * @return string
 */
function industrypress_secondary_menu_html( $menu_id = 'secondary-menu' ) {
	if ( ! has_nav_menu( 'secondary' ) ) {
		return '';
	}
	return (string) wp_nav_menu(
		array(
			'theme_location' => 'secondary',
			'menu_id'        => $menu_id,
			'menu_class'     => 'ip-menu secondary-menu',
			'container'      => false,
			'depth'          => 1,
			'echo'           => false,
		)
	);
}

/**
 * Visibility classes for a placed element.
 *
 * @param array $item Placed item.
 * @return string
 */
function industrypress_visibility_classes( $item ) {
	$classes = array();
	foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
		if ( isset( $item[ $device ] ) && ! $item[ $device ] ) {
			$classes[] = 'ip-hide-' . $device;
		}
	}
	return implode( ' ', $classes );
}

/**
 * Render the site header.
 */
function industrypress_render_header() {
	$s      = industrypress_get_settings();
	$layout = (array) $s['header_layout'];
	$rows   = industrypress_header_rows();
	if ( $s['reader_theme'] ) {
		$mode_row = $s['top_bar_enabled'] ? 'top' : 'main';
		$layout[ $mode_row ]['right'][] = array( 'id' => 'mode', 'desktop' => true, 'tablet' => true, 'mobile' => true );
	}

	$attributes = '';
	if ( 'off' !== $s['header_sticky'] ) {
		$attributes = sprintf(
			' data-sticky="%1$s" data-sticky-behavior="%2$s"',
			esc_attr( $s['header_sticky'] ),
			esc_attr( $s['sticky_behavior'] )
		);
	}

	$mobile_bar = 'builder' !== $s['mobile_header_layout'];
	$classes    = array( 'site-header' );
	if ( $s['sticky_shadow'] ) {
		$classes[] = 'has-sticky-shadow';
	}
	if ( $s['nav_border'] ) {
		$classes[] = 'has-nav-rule';
	}
	?>
	<header class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" id="masthead"<?php echo $attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
		<?php if ( $mobile_bar ) : ?>
			<?php industrypress_render_mobile_header(); ?>
		<?php endif; ?>
		<div class="ip-header-rows<?php echo $mobile_bar ? ' ip-hide-mobile' : ''; ?>">
			<?php
			foreach ( array_keys( $rows ) as $row ) {
				if ( 'top' === $row && ! $s['top_bar_enabled'] ) {
					continue;
				}
				$zones = isset( $layout[ $row ] ) ? (array) $layout[ $row ] : array();
				$count = 0;
				foreach ( $zones as $items ) {
					$count += count( (array) $items );
				}
				if ( ! $count ) {
					continue;
				}
				industrypress_render_header_row( $row, $zones );
			}
			?>
		</div>
	</header>
	<?php
}

/**
 * Render one builder row.
 *
 * @param string $row   Row id.
 * @param array  $zones Zone => items.
 */
function industrypress_render_header_row( $row, $zones ) {
	$row_classes = array( 'ip-header-row', 'ip-header-row--' . $row );
	if ( 'top' === $row ) {
		$row_classes[] = 'top-bar';
	} elseif ( 'main' === $row ) {
		$row_classes[] = 'masthead';
	} else {
		$row_classes[] = 'primary-nav';
	}

	// Hide the row on a device when every element in it is hidden there.
	foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
		$visible = false;
		foreach ( $zones as $items ) {
			foreach ( (array) $items as $item ) {
				if ( ! empty( $item[ $device ] ) ) {
					$visible = true;
				}
			}
		}
		if ( ! $visible ) {
			$row_classes[] = 'ip-hide-' . $device;
		}
	}
	?>
	<div class="<?php echo esc_attr( implode( ' ', $row_classes ) ); ?>" data-header-row="<?php echo esc_attr( $row ); ?>">
		<div class="site-width ip-header-row-inner">
			<?php foreach ( array_keys( industrypress_header_zones() ) as $zone ) : ?>
				<div class="ip-header-zone ip-header-zone--<?php echo esc_attr( $zone ); ?>">
					<?php
					if ( ! empty( $zones[ $zone ] ) ) {
						foreach ( (array) $zones[ $zone ] as $item ) {
							industrypress_render_header_element( $item, $row );
						}
					}
					?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Render one header element.
 *
 * @param array  $item Placed item.
 * @param string $row  Row id.
 */
function industrypress_render_header_element( $item, $row ) {
	$id = $item['id'];

	ob_start();
	switch ( $id ) {
		case 'logo':
			industrypress_render_branding( 'main' === $row );
			break;
		case 'primary_nav':
			industrypress_render_primary_nav();
			break;
		case 'secondary_nav':
			$menu = industrypress_secondary_menu_html();
			if ( $menu ) {
				echo '<nav class="ip-nav ip-nav--secondary" aria-label="' . esc_attr__( 'Secondary', 'industrypress' ) . '">' . $menu . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() output.
			}
			break;
		case 'search':
			industrypress_render_header_search();
			break;
		case 'social':
			if ( industrypress_get_setting( 'social_header' ) ) {
				industrypress_social_links( 'header' );
			}
			break;
		case 'date':
			$format = industrypress_get_setting( 'date_format' );
			$format = $format ? $format : get_option( 'date_format' );
			printf( '<time class="ip-date top-bar-date" datetime="%1$s">%2$s</time>', esc_attr( wp_date( 'Y-m-d' ) ), esc_html( wp_date( $format ) ) );
			break;
		case 'html':
			$html = industrypress_get_setting( 'header_html' );
			if ( $html ) {
				echo '<div class="ip-header-html">' . wp_kses_post( $html ) . '</div>';
			}
			break;
		case 'ad':
			industrypress_ad_slot( 'header' );
			break;
		case 'spacer':
			echo '<span class="ip-spacer" aria-hidden="true"></span>';
			break;
		default:
			/**
			 * Renders a custom header element added through
			 * the `industrypress_header_elements` filter.
			 *
			 * @param array  $item Placed item with visibility flags.
			 * @param string $row  Row id.
			 */
			do_action( 'industrypress_header_element_' . $id, $item, $row );
	}
	$output = trim( ob_get_clean() );

	if ( '' === $output ) {
		return;
	}

	$classes = trim( 'ip-el ip-el--' . sanitize_html_class( $id ) . ' ' . industrypress_visibility_classes( $item ) );
	echo '<div class="' . esc_attr( $classes ) . '">' . $output . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each element escapes its own output above.
}

/**
 * Logo, site title and tagline.
 *
 * @param bool $is_main Whether this is in the main row (allows the H1 on the front page).
 */
function industrypress_render_branding( $is_main = true ) {
	$s           = industrypress_get_settings();
	$title_tag   = $is_main && is_front_page() && is_home() ? 'h1' : 'p';
	$description = get_bloginfo( 'description', 'display' );
	?>
	<div class="site-branding">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php endif; ?>
		<?php if ( $s['sticky_logo'] && 'header' === $s['header_sticky'] ) : ?>
			<a class="ip-sticky-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" tabindex="-1" aria-hidden="true">
				<?php
				echo wp_get_attachment_image(
					$s['sticky_logo'],
					'medium',
					false,
					array(
						'alt'     => '',
						'loading' => 'lazy',
					)
				);
				?>
			</a>
		<?php endif; ?>
		<?php if ( $s['show_site_title'] || $s['show_tagline'] || ! has_custom_logo() ) : ?>
			<div class="brand-copy">
				<?php if ( $s['show_site_title'] || ! has_custom_logo() ) : ?>
					<<?php echo esc_attr( $title_tag ); ?> class="site-title<?php echo $s['show_site_title'] ? '' : ' screen-reader-text'; ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></<?php echo esc_attr( $title_tag ); ?>>
				<?php endif; ?>
				<?php if ( $s['show_tagline'] && $description ) : ?>
					<p class="site-description"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Primary navigation element with its small-screen toggle.
 */
function industrypress_render_primary_nav() {
	$hamburger = industrypress_get_setting( 'mobile_hamburger' );
	?>
	<nav class="ip-nav ip-nav--primary" aria-label="<?php esc_attr_e( 'Primary', 'industrypress' ); ?>">
		<?php if ( $hamburger ) : ?>
			<button class="ip-menu-toggle menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false" data-ip-toggle="primary-menu">
				<span class="menu-icon" aria-hidden="true"></span>
				<span class="ip-menu-toggle-label"><?php esc_html_e( 'Menu', 'industrypress' ); ?></span>
			</button>
		<?php endif; ?>
		<?php echo industrypress_primary_menu_html( 'primary-menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() output. ?>
	</nav>
	<?php
}

/**
 * Search element: inline field or a toggle that reveals the field.
 *
 * @param string $context Unique context for element ids.
 */
function industrypress_render_header_search( $context = 'header' ) {
	if ( 'icon' !== industrypress_get_setting( 'search_style' ) ) {
		get_search_form();
		return;
	}
	$panel = 'ip-search-panel-' . $context;
	?>
	<div class="ip-search-toggle-wrap">
		<button type="button" class="ip-icon-button ip-search-toggle" aria-controls="<?php echo esc_attr( $panel ); ?>" aria-expanded="false" data-ip-toggle="<?php echo esc_attr( $panel ); ?>">
			<?php industrypress_icon( 'search' ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Search', 'industrypress' ); ?></span>
		</button>
		<div class="ip-search-panel" id="<?php echo esc_attr( $panel ); ?>" data-ip-focus-first>
			<?php get_search_form(); ?>
		</div>
	</div>
	<?php
}

/**
 * Mobile header bar and its slide-down panels.
 */
function industrypress_render_mobile_header() {
	$s         = industrypress_get_settings();
	$hamburger = (bool) $s['mobile_hamburger'];
	$search    = (bool) $s['mobile_search'];
	?>
	<div class="ip-mobile-header ip-hide-desktop ip-hide-tablet">
		<div class="site-width ip-mobile-bar">
			<?php if ( $hamburger ) : ?>
				<button type="button" class="ip-icon-button ip-mobile-menu-toggle" aria-controls="ip-mobile-panel" aria-expanded="false" data-ip-toggle="ip-mobile-panel">
					<span class="menu-icon" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'industrypress' ); ?></span>
				</button>
			<?php endif; ?>
			<div class="ip-mobile-brand">
				<?php if ( $s['mobile_logo'] ) : ?>
					<a class="ip-mobile-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php echo wp_get_attachment_image( $s['mobile_logo'], 'medium', false, array( 'alt' => get_bloginfo( 'name', 'display' ) ) ); ?>
					</a>
				<?php elseif ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
			</div>
			<?php if ( $search ) : ?>
				<button type="button" class="ip-icon-button ip-mobile-search-toggle" aria-controls="ip-mobile-search" aria-expanded="false" data-ip-toggle="ip-mobile-search">
					<?php industrypress_icon( 'search' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Search', 'industrypress' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
		<?php if ( $search ) : ?>
			<div class="ip-mobile-search" id="ip-mobile-search" data-ip-focus-first>
				<div class="site-width"><?php get_search_form(); ?></div>
			</div>
		<?php endif; ?>
		<?php if ( $hamburger ) : ?>
			<div class="ip-mobile-panel" id="ip-mobile-panel">
				<nav class="site-width ip-nav ip-nav--mobile" aria-label="<?php esc_attr_e( 'Mobile', 'industrypress' ); ?>">
					<?php
					echo industrypress_primary_menu_html( 'mobile-menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() output.
					if ( $s['mobile_secondary_nav'] ) {
						echo industrypress_secondary_menu_html( 'mobile-secondary-menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() output.
					}
					industrypress_mode_button();
					if ( $s['mobile_social'] && $s['social_header'] ) {
						industrypress_social_links( 'menu' );
					}
					?>
				</nav>
			</div>
		<?php else : ?>
			<?php industrypress_mode_button(); ?>
			<nav class="ip-mobile-strip" aria-label="<?php esc_attr_e( 'Mobile', 'industrypress' ); ?>">
				<?php echo industrypress_primary_menu_html( 'mobile-menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_nav_menu() output. ?>
			</nav>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Small inline SVG icons drawn for the theme.
 *
 * @param string $name Icon name.
 */
function industrypress_icon( $name ) {
	$icons = array(
		'search'   => '<path d="M10.5 3a7.5 7.5 0 0 1 5.96 12.06l4.24 4.24-1.4 1.4-4.24-4.24A7.5 7.5 0 1 1 10.5 3Zm0 2a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11Z"/>',
		'arrow-up' => '<path d="M12 4.6 4.3 12.3l1.4 1.4L11 8.4V20h2V8.4l5.3 5.3 1.4-1.4L12 4.6Z"/>',
		'play'     => '<path d="M8 5.5v13l10.5-6.5L8 5.5Z"/>',
		'clock'    => '<path d="M12 3a9 9 0 1 1 0 18 9 9 0 0 1 0-18Zm0 2a7 7 0 1 0 0 14 7 7 0 0 0 0-14Zm1 2v4.6l3.2 1.9-1 1.7L11 12.7V7h2Z"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return;
	}
	echo '<svg class="ip-svg ip-svg--' . esc_attr( $name ) . '" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup defined above.
}
