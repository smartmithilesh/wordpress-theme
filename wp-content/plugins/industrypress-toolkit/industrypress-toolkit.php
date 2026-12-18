<?php
/**
 * Plugin Name:       IndustryPress Toolkit
 * Description:       Industry publishing, advertising, newsletter and sharing tools. Settings appear in Appearance › IndustryPress.
 * Version:           2.0.0
 * Requires at least: 7.0
 * Requires PHP:      7.4
 * Author:            Mithilesh Singh
 * Author URI:        https://github.com/smartmithilesh
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       industrypress-toolkit
 *
 * The IndustryPress theme provides advertisement placements (the
 * `industrypress_ad_slot` action) and a settings dashboard. Managing ad code,
 * which can contain scripts, and adding share buttons are plugin territory
 * under the WordPress.org theme guidelines, so they live here.
 *
 * Share links and newsletter signup are ordinary links. The optional
 * AdSense integration is off until explicitly enabled and configured.
 *
 * @package IndustryPressToolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INDUSTRYPRESS_TOOLKIT_VERSION', '2.0.0' );
define( 'INDUSTRYPRESS_TOOLKIT_OPTION', 'industrypress_toolkit_options' );

/**
 * Whether the IndustryPress theme (or a child theme of it) is active with its
 * settings API.
 *
 * @return bool
 */
function industrypress_toolkit_theme_ready() {
	return function_exists( 'industrypress_settings_sections' ) && function_exists( 'industrypress_ad_placements' );
}

/**
 * Share networks: key => array( label, icon, URL template ).
 *
 * URL placeholders: {url}, {title}, {image}; all are URL-encoded.
 *
 * @return array
 */
function industrypress_toolkit_share_networks() {
	return array(
		'facebook'  => array( 'Facebook', 'facebook', 'https://www.facebook.com/sharer/sharer.php?u={url}' ),
		'x'         => array( 'X', 'x', 'https://x.com/intent/post?url={url}&text={title}' ),
		'linkedin'  => array( 'LinkedIn', 'linkedin', 'https://www.linkedin.com/sharing/share-offsite/?url={url}' ),
		'whatsapp'  => array( 'WhatsApp', 'whatsapp', 'https://wa.me/?text={title}%20{url}' ),
		'pinterest' => array( 'Pinterest', 'pinterest', 'https://www.pinterest.com/pin/create/button/?url={url}&description={title}&media={image}' ),
		'reddit'    => array( 'Reddit', 'reddit', 'https://www.reddit.com/submit?url={url}&title={title}' ),
		'email'     => array( __( 'Email', 'industrypress-toolkit' ), 'mail', 'mailto:?subject={title}&body={url}' ),
	);
}

/**
 * Add the Advertisement Manager and sharing sections to the theme dashboard.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_toolkit_sections( $sections ) {
	if ( ! industrypress_toolkit_theme_ready() ) {
		return $sections;
	}

	$sections['toolkit_ads_general'] = array(
		'title'       => __( 'Advertisement Manager', 'industrypress-toolkit' ),
		'description' => __( 'Paste the code from your ad network or a linked banner image into each placement you want to use. Script tags are kept only for users allowed to post unfiltered HTML (administrators on single sites); for everyone else the code is limited to safe HTML.', 'industrypress-toolkit' ),
		'page'        => 'advertisement',
		'option'      => INDUSTRYPRESS_TOOLKIT_OPTION,
		'priority'    => 5,
		'fields'      => array(
			'ads_enabled' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Show advertisements', 'industrypress-toolkit' ),
				'description' => __( 'Master switch for every placement below.', 'industrypress-toolkit' ),
				'default'     => true,
			),
			'ads_label'   => array(
				'type'        => 'text',
				'label'       => __( 'Label above ads', 'industrypress-toolkit' ),
				'description' => __( 'Shown in small type above each ad, for example "Advertisement". Leave empty for no label.', 'industrypress-toolkit' ),
				'default'     => __( 'Advertisement', 'industrypress-toolkit' ),
			),
		),
	);

	$priority = 10;
	foreach ( industrypress_ad_placements() as $placement => $info ) {
		$fields = array(
			'ad_' . $placement . '_enabled' => array(
				'type'    => 'checkbox',
				'label'   => __( 'Enabled', 'industrypress-toolkit' ),
				'default' => false,
			),
			'ad_' . $placement . '_code'    => array(
				'type'        => 'code',
				'label'       => __( 'Ad code', 'industrypress-toolkit' ),
				'description' => __( 'HTML, an image link or your ad network\'s code.', 'industrypress-toolkit' ),
				'default'     => '',
			),
			'ad_' . $placement . '_devices' => array(
				'type'    => 'multicheck',
				'label'   => __( 'Show on', 'industrypress-toolkit' ),
				'choices' => array(
					'desktop' => __( 'Desktop', 'industrypress-toolkit' ),
					'tablet'  => __( 'Tablet', 'industrypress-toolkit' ),
					'mobile'  => __( 'Mobile', 'industrypress-toolkit' ),
				),
				'default' => array( 'desktop', 'tablet', 'mobile' ),
			),
		);

		if ( 'in_content' === $placement ) {
			$fields['ad_in_content_paragraph'] = array(
				'type'        => 'number',
				'label'       => __( 'After paragraph', 'industrypress-toolkit' ),
				'description' => __( 'Articles with fewer paragraphs show no ad here.', 'industrypress-toolkit' ),
				'default'     => 3,
				'min'         => 1,
				'max'         => 50,
			);
		}
		if ( 'homepage_between' === $placement ) {
			$fields['ad_homepage_between_every'] = array(
				'type'        => 'number',
				'label'       => __( 'Every N sections', 'industrypress-toolkit' ),
				'description' => __( '1 shows the ad after every section, 2 after every second section, and so on.', 'industrypress-toolkit' ),
				'default'     => 2,
				'min'         => 1,
				'max'         => 20,
			);
		}
		if ( 'header' === $placement ) {
			$fields['ad_header_note'] = array(
				'type'        => 'info',
				'label'       => __( 'Header Builder', 'industrypress-toolkit' ),
				'description' => __( 'The header ad appears where the Advertisement element is placed in the Header Builder.', 'industrypress-toolkit' ),
				'link'        => array( 'header', __( 'Open Header Builder', 'industrypress-toolkit' ) ),
			);
		}

		$sections[ 'toolkit_ad_' . $placement ] = array(
			'title'       => $info[0],
			'description' => $info[1],
			'page'        => 'advertisement',
			'option'      => INDUSTRYPRESS_TOOLKIT_OPTION,
			'priority'    => $priority,
			'fields'      => $fields,
		);
		$priority                              += 10;
	}

	$networks = array();
	foreach ( industrypress_toolkit_share_networks() as $key => $network ) {
		$networks[ $key ] = $network[0];
	}

	$sections['toolkit_sharing'] = array(
		'title'       => __( 'Share buttons', 'industrypress-toolkit' ),
		'description' => __( 'Plain share links on single posts. No scripts or tracking: nothing is sent to a network until a visitor clicks its link.', 'industrypress-toolkit' ),
		'page'        => 'social',
		'option'      => INDUSTRYPRESS_TOOLKIT_OPTION,
		'priority'    => 50,
		'fields'      => array(
			'share_enabled'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'Show share buttons', 'industrypress-toolkit' ),
				'default' => true,
			),
			'share_networks' => array(
				'type'    => 'multicheck',
				'label'   => __( 'Networks', 'industrypress-toolkit' ),
				'choices' => $networks,
				'default' => array( 'facebook', 'x', 'linkedin', 'whatsapp', 'email' ),
			),
			'share_position' => array(
				'type'    => 'radio',
				'label'   => __( 'Position', 'industrypress-toolkit' ),
				'choices' => array(
					'after'  => __( 'After the article', 'industrypress-toolkit' ),
					'before' => __( 'Before the article', 'industrypress-toolkit' ),
					'both'   => __( 'Both', 'industrypress-toolkit' ),
				),
				'default' => 'after',
			),
			'share_label'    => array(
				'type'    => 'text',
				'label'   => __( 'Heading', 'industrypress-toolkit' ),
				'default' => __( 'Share this article', 'industrypress-toolkit' ),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_toolkit_sections' );

/**
 * Remove the theme's "install the plugin" page so the settings render there.
 *
 * @param array $pages Dashboard pages.
 * @return array
 */
function industrypress_toolkit_admin_pages( $pages ) {
	if ( isset( $pages['advertisement'] ) ) {
		unset( $pages['advertisement']['render'] );
	}
	return $pages;
}
add_filter( 'industrypress_admin_pages', 'industrypress_toolkit_admin_pages' );

/**
 * Register the option with the Settings API, sanitized field by field with
 * the theme's validator.
 */
function industrypress_toolkit_register_setting() {
	if ( ! industrypress_toolkit_theme_ready() ) {
		return;
	}
	register_setting(
		'industrypress_toolkit_options_group',
		INDUSTRYPRESS_TOOLKIT_OPTION,
		array(
			'type'              => 'object',
			'sanitize_callback' => 'industrypress_toolkit_sanitize',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'industrypress_toolkit_register_setting', 20 );

/**
 * Sanitize the toolkit option.
 *
 * @param mixed $input Submitted value.
 * @return array
 */
function industrypress_toolkit_sanitize( $input ) {
	return industrypress_sanitize_option_input( $input, INDUSTRYPRESS_TOOLKIT_OPTION );
}

/**
 * Same capability as the theme dashboard for saving through options.php.
 *
 * @return string
 */
function industrypress_toolkit_capability() {
	return 'edit_theme_options';
}
add_filter( 'option_page_capability_industrypress_toolkit_options_group', 'industrypress_toolkit_capability' );

/**
 * Settings with defaults.
 *
 * @return array
 */
function industrypress_toolkit_settings() {
	return industrypress_get_settings( INDUSTRYPRESS_TOOLKIT_OPTION );
}

/**
 * Markup for one placement, or an empty string.
 *
 * @param string $placement Placement id.
 * @return string
 */
function industrypress_toolkit_ad_markup( $placement ) {
	$s   = industrypress_toolkit_settings();
	$key = 'ad_' . $placement;

	if ( empty( $s['ads_enabled'] ) || empty( $s[ $key . '_enabled' ] ) || ! isset( $s[ $key . '_code' ] ) || '' === trim( (string) $s[ $key . '_code' ] ) ) {
		return '';
	}

	$devices = isset( $s[ $key . '_devices' ] ) ? (array) $s[ $key . '_devices' ] : array();
	if ( ! $devices ) {
		return '';
	}
	$classes = array( 'ipt-ad', 'ipt-ad--' . sanitize_html_class( $placement ) );
	foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
		if ( ! in_array( $device, $devices, true ) ) {
			$classes[] = 'ip-hide-' . $device;
		}
	}
	$label = '' !== trim( (string) $s['ads_label'] ) ? '<span class="ipt-ad-label">' . esc_html( $s['ads_label'] ) . '</span>' : '';

	// The code was stored by the theme's validator: unfiltered only when the
	// saving user had the unfiltered_html capability, otherwise wp_kses_post().
	return '<div class="' . esc_attr( implode( ' ', $classes ) ) . '">' . $label . $s[ $key . '_code' ] . '</div>';
}

/**
 * Print ads at the theme's placements.
 *
 * @param string $placement Placement id.
 * @param array  $context   Placement context.
 */
function industrypress_toolkit_ad_slot( $placement, $context = array() ) {
	if ( 'in_content' === $placement ) {
		return; // Inserted by industrypress_toolkit_in_content().
	}

	if ( 'homepage_between' === $placement ) {
		$s     = industrypress_toolkit_settings();
		$every = max( 1, absint( $s['ad_homepage_between_every'] ) );
		$index = isset( $context['index'] ) ? absint( $context['index'] ) : 0;
		if ( 0 !== ( $index + 1 ) % $every ) {
			return;
		}
	}

	echo industrypress_toolkit_ad_markup( $placement ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Ad code is validated on save by user capability, like the Custom HTML widget.
}
add_action( 'industrypress_ad_slot', 'industrypress_toolkit_ad_slot', 10, 2 );

/**
 * Insert the in-article ad after the chosen paragraph.
 *
 * @param string $content Post content.
 * @return string
 */
function industrypress_toolkit_in_content( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! industrypress_toolkit_theme_ready() ) {
		return $content;
	}

	$ad = industrypress_toolkit_ad_markup( 'in_content' );
	if ( '' === $ad ) {
		return $content;
	}

	$s     = industrypress_toolkit_settings();
	$after = max( 1, absint( $s['ad_in_content_paragraph'] ) );

	// Only when that paragraph exists and is not the last one.
	if ( substr_count( strtolower( $content ), '</p>' ) <= $after ) {
		return $content;
	}

	return industrypress_toolkit_join_paragraphs( $content, $after, $ad );
}
add_filter( 'the_content', 'industrypress_toolkit_in_content', 25 );

/**
 * Insert markup after the Nth closing paragraph tag.
 *
 * @param string $content Content.
 * @param int    $after   Paragraph number.
 * @param string $ad      Ad markup.
 * @return string
 */
function industrypress_toolkit_join_paragraphs( $content, $after, $ad ) {
	$offset = 0;
	for ( $i = 0; $i < $after; $i++ ) {
		$pos = stripos( $content, '</p>', $offset );
		if ( false === $pos ) {
			return $content;
		}
		$offset = $pos + 4;
	}
	return substr( $content, 0, $offset ) . '<div class="ip-ad ip-ad--in_content">' . $ad . '</div>' . substr( $content, $offset );
}

/**
 * The sidebar shows when only the sidebar ad fills it.
 *
 * @param bool $has Whether the sidebar has content.
 * @return bool
 */
function industrypress_toolkit_sidebar_content( $has ) {
	return $has || ( industrypress_toolkit_theme_ready() && '' !== industrypress_toolkit_ad_markup( 'sidebar' ) );
}
add_filter( 'industrypress_has_sidebar_content', 'industrypress_toolkit_sidebar_content' );

/**
 * Share links markup for the current post.
 *
 * @return string
 */
function industrypress_toolkit_share_links() {
	$s = industrypress_toolkit_settings();
	if ( empty( $s['share_enabled'] ) || ! is_singular( 'post' ) ) {
		return '';
	}

	$networks = industrypress_toolkit_share_networks();
	$image    = get_the_post_thumbnail_url( null, 'large' );
	$replace  = array(
		'{url}'   => rawurlencode( get_permalink() ),
		'{title}' => rawurlencode( wp_strip_all_tags( get_the_title() ) ),
		'{image}' => rawurlencode( $image ? $image : '' ),
	);

	$items = '';
	foreach ( (array) $s['share_networks'] as $key ) {
		if ( ! isset( $networks[ $key ] ) ) {
			continue;
		}
		$network = $networks[ $key ];
		$url     = strtr( $network[2], $replace );
		$is_mail = 0 === strpos( $url, 'mailto:' );
		$items  .= sprintf(
			'<li class="ip-social-item ip-social-item--%1$s"><a href="%2$s"%3$s><span class="ip-social-icon" aria-hidden="true">%4$s</span><span class="screen-reader-text">%5$s</span></a></li>',
			esc_attr( $key ),
			esc_url( $url, $is_mail ? array( 'mailto' ) : array( 'https' ) ),
			$is_mail ? '' : ' target="_blank" rel="noopener noreferrer nofollow"',
			industrypress_social_icon( $network[1] ),
			$is_mail
				? esc_html__( 'Share by email', 'industrypress-toolkit' )
				/* translators: %s: network name. */
				: esc_html( sprintf( __( 'Share on %s (opens in a new tab)', 'industrypress-toolkit' ), $network[0] ) )
		);
	}

	if ( '' === $items ) {
		return '';
	}

	$label = trim( (string) $s['share_label'] );

	return '<nav class="ipt-share' . ( 'floating' === $s['share_position'] ? ' ipt-floating' : '' ) . '" aria-label="' . esc_attr( '' !== $label ? $label : __( 'Share', 'industrypress-toolkit' ) ) . '">'
		. ( '' !== $label ? '<p class="ipt-share-label">' . esc_html( $label ) . '</p>' : '' )
		. '<ul class="ip-social ip-social--circle ip-social--brand">' . $items . '</ul></nav>';
}

/**
 * Share links before the article text.
 */
function industrypress_toolkit_share_before() {
	$s = industrypress_toolkit_settings();
	if ( in_array( $s['share_position'], array( 'before', 'both', 'floating' ), true ) ) {
		echo industrypress_toolkit_share_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while built.
	}
}
add_action( 'industrypress_before_entry_content', 'industrypress_toolkit_share_before' );

/**
 * Share links after the article text.
 */
function industrypress_toolkit_share_after() {
	$s = industrypress_toolkit_settings();
	if ( in_array( $s['share_position'], array( 'after', 'both' ), true ) ) {
		echo industrypress_toolkit_share_links(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while built.
	}
}
add_action( 'industrypress_after_entry_content', 'industrypress_toolkit_share_after' );

/**
 * Small stylesheet for the ad label and share bar, inline after the theme's.
 */
function industrypress_toolkit_styles() {
	if ( ! industrypress_toolkit_theme_ready() ) {
		return;
	}
	$css = '.ipt-signup{padding-block:1.5rem;text-align:center}'
		. '@media screen and (min-width:1200px){.ipt-floating{position:sticky;top:calc(var(--ip-admin-offset) + var(--ip-sticky-offset,0px) + 8px);z-index:15;background:var(--industrypress-paper);border-radius:var(--industrypress-radius);padding:1rem;box-shadow:0 4px 22px #0002}}'
		. '.ipt-ad{margin-inline:auto;text-align:center}'
		. '.ipt-ad-label{display:block;margin-bottom:.25rem;color:var(--industrypress-muted);font-size:.68rem;letter-spacing:.08em;text-transform:uppercase}'
		. '.ipt-share{display:flex;flex-wrap:wrap;align-items:center;gap:.5rem 1rem;margin:1.5rem 0;padding-block:1rem;border-block:1px solid var(--industrypress-line)}'
		. '.ipt-share-label{margin:0;font-weight:700}'
		. '.ip-content--contained .ipt-share{max-width:var(--industrypress-content-width)}'
		// The share bar's bottom rule replaces the tags row's top rule.
		. '.ipt-share+.entry-tags{margin-top:0;padding-top:0;border-top:0}'
		// Collapse the theme's placement wrapper (and its margins) when every
		// ad inside it is hidden on the current device.
		. '@media (min-width:1025px){.ip-ad:not(:has(> :not(.ip-hide-desktop))){display:none}}'
		. '@media (min-width:768px) and (max-width:1024px){.ip-ad:not(:has(> :not(.ip-hide-tablet))){display:none}}'
		. '@media (max-width:767px){.ip-ad:not(:has(> :not(.ip-hide-mobile))){display:none}}';
	wp_add_inline_style( 'industrypress-style', $css );
}
add_action( 'wp_enqueue_scripts', 'industrypress_toolkit_styles', 30 );

/**
 * On activation: create the option and move the header ad saved by
 * IndustryPress 1.0 (a theme mod) into the Header placement.
 */
function industrypress_toolkit_activate() {
	add_option( INDUSTRYPRESS_TOOLKIT_OPTION, array(), '', true );

	$legacy = get_theme_mod( 'industrypress_header_ad', '' );
	$values = get_option( INDUSTRYPRESS_TOOLKIT_OPTION, array() );
	if ( $legacy && is_array( $values ) && empty( $values['ad_header_code'] ) ) {
		// Stored exactly as the theme filtered it before (post HTML).
		$values['ad_header_code']    = wp_kses_post( $legacy );
		$values['ad_header_enabled'] = true;
		// Raw update: the theme's sanitize callback is not registered yet
		// during activation, and the value is already filtered above.
		update_option( INDUSTRYPRESS_TOOLKIT_OPTION, $values );
	}
}
register_activation_hook( __FILE__, 'industrypress_toolkit_activate' );

/**
 * Notice on the Plugins screen when the IndustryPress theme is not active.
 */
function industrypress_toolkit_theme_notice() {
	$screen = get_current_screen();
	if ( industrypress_toolkit_theme_ready() || ! $screen || 'plugins' !== $screen->id ) {
		return;
	}
	echo '<div class="notice notice-info is-dismissible"><p>' . esc_html__( 'IndustryPress Toolkit works with the IndustryPress theme. Activate the theme to use the Advertisement Manager and share buttons.', 'industrypress-toolkit' ) . '</p></div>';
}
add_action( 'admin_notices', 'industrypress_toolkit_theme_notice' );

require_once __DIR__ . '/publishing.php';
require_once __DIR__ . '/integrations.php';
require_once __DIR__ . '/demo.php';
