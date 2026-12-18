<?php
/** Optional outbound services and sponsored story labels. */
defined( 'ABSPATH' ) || exit;

function ipt_integration_fields( $sections ) {
	$sections['ipt_newsletter'] = array(
		'page' => 'social',
		'option' => INDUSTRYPRESS_TOOLKIT_OPTION,
		'title' => __( 'Newsletter signup', 'industrypress-toolkit' ),
		'priority' => 80,
		'fields' => array(
			'signup_url' => array(
				'type' => 'url',
				'label' => __( 'Hosted signup page', 'industrypress-toolkit' ),
				'description' => __( 'Display a signup link with [industry_newsletter]. The provider handles addresses and subscriptions.', 'industrypress-toolkit' ),
				'default' => '',
			),
			'signup_footer' => array(
				'type' => 'checkbox',
				'label' => __( 'Display above the footer', 'industrypress-toolkit' ),
				'default' => false,
			),
		),
	);
	$sections['ipt_adsense'] = array(
		'page' => 'advertisement',
		'option' => INDUSTRYPRESS_TOOLKIT_OPTION,
		'title' => __( 'Google AdSense Auto ads', 'industrypress-toolkit' ),
		'priority' => 8,
		'fields' => array(
			'adsense_client' => array(
				'type' => 'text',
				'label' => __( 'Publisher ID', 'industrypress-toolkit' ),
				'description' => __( 'Use ca-pub- followed by 16 digits. Leave empty if your ad code already loads the Google script.', 'industrypress-toolkit' ),
				'default' => '',
			),
			'adsense_enabled' => array(
				'type' => 'checkbox',
				'label' => __( 'Load Google Auto ads for visitors', 'industrypress-toolkit' ),
				'description' => __( 'Enabling this loads a third-party script. Configure consent and your AdSense account before switching on.', 'industrypress-toolkit' ),
				'default' => false,
			),
		),
	);
	$sections['toolkit_sharing']['fields']['share_position']['choices']['floating'] = __( 'Floating on desktop, inline on phones', 'industrypress-toolkit' );
	return $sections;
}
add_filter( 'industrypress_settings_sections', 'ipt_integration_fields', 30 );

function ipt_newsletter_link() {
	if ( ! industrypress_toolkit_theme_ready() ) {
		return '';
	}
	$options = industrypress_toolkit_settings();
	$url = esc_url( $options['signup_url'], array( 'http', 'https' ) );
	return $url ? '<a class="ip-button" href="' . $url . '">' . esc_html__( 'Subscribe to the newsletter', 'industrypress-toolkit' ) . '</a>' : '';
}
add_shortcode( 'industry_newsletter', 'ipt_newsletter_link' );

function ipt_signup_footer() {
	$s = industrypress_toolkit_settings();
	if ( $s['signup_footer'] && $s['signup_url'] ) {
		echo '<div class="site-width ipt-signup">' . wp_kses_post( ipt_newsletter_link() ) . '</div>';
	}
}
add_action( 'industrypress_before_footer', 'ipt_signup_footer' );

function ipt_auto_ads() {
	if ( ! industrypress_toolkit_theme_ready() || is_preview() || is_customize_preview() || isset( $_POST['ip_preview_nonce'] ) ) {
		return;
	}
	$s = industrypress_toolkit_settings();
	if ( $s['ads_enabled'] && $s['adsense_enabled'] && preg_match( '/^ca-pub-[0-9]{16}$/D', $s['adsense_client'] ) && apply_filters( 'ipt_allow_adsense', true ) ) {
		wp_print_script_tag( array(
			'async' => true,
			'crossorigin' => 'anonymous',
			'src' => 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . $s['adsense_client'],
		) );
	}
}
add_action( 'wp_head', 'ipt_auto_ads', 30 );

function ipt_story_badge( $badge, $id ) {
	return get_post_meta( $id, '_ipt_sponsor', true ) ? __( 'Sponsored', 'industrypress-toolkit' ) : $badge;
}
add_filter( 'industrypress_story_badge', 'ipt_story_badge', 10, 2 );
