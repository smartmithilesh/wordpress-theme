<?php
/**
 * Social Media schema.
 *
 * The theme only links to the site's own social profiles. It loads no social
 * network scripts, widgets or tracking. Icons are the SVGs that WordPress core
 * ships for the Social Icons block.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supported social networks: key => array( label, core social-link service, placeholder ).
 *
 * @return array
 */
function industrypress_social_networks() {
	return array(
		'facebook'  => array( 'Facebook', 'facebook', 'https://www.facebook.com/yourpage' ),
		'x'         => array( 'X', 'x', 'https://x.com/yourhandle' ),
		'linkedin'  => array( 'LinkedIn', 'linkedin', 'https://www.linkedin.com/company/yourcompany' ),
		'instagram' => array( 'Instagram', 'instagram', 'https://www.instagram.com/yourhandle' ),
		'youtube'   => array( 'YouTube', 'youtube', 'https://www.youtube.com/@yourchannel' ),
		'pinterest' => array( 'Pinterest', 'pinterest', 'https://www.pinterest.com/yourprofile' ),
		'whatsapp'  => array( 'WhatsApp', 'whatsapp', 'https://wa.me/15551234567' ),
	);
}

/**
 * Register the Social Media sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_social_settings_sections( $sections ) {
	$profiles = array();
	foreach ( industrypress_social_networks() as $key => $network ) {
		$profiles[ 'social_' . $key ] = array(
			'type'        => 'url',
			'label'       => $network[0],
			/* translators: %s: example profile URL. */
			'description' => sprintf( __( 'Example: %s', 'industrypress' ), $network[2] ),
			'default'     => '',
		);
	}

	$sections['social_profiles'] = array(
		'title'       => __( 'Profile URLs', 'industrypress' ),
		'description' => __( 'Only networks with a URL are shown. Leave a field empty to hide that network.', 'industrypress' ),
		'page'        => 'social',
		'priority'    => 10,
		'fields'      => $profiles,
	);

	$sections['social_display'] = array(
		'title'    => __( 'Display', 'industrypress' ),
		'page'     => 'social',
		'priority' => 20,
		'fields'   => array(
			'social_header'  => array(
				'type'        => 'checkbox',
				'label'       => __( 'Header visibility', 'industrypress' ),
				'description' => __( 'Show social icons wherever the Social icons element is placed in the Header Builder.', 'industrypress' ),
				'default'     => true,
			),
			'social_footer'  => array(
				'type'        => 'checkbox',
				'label'       => __( 'Footer visibility', 'industrypress' ),
				'description' => __( 'Show social icons in the footer copyright bar.', 'industrypress' ),
				'default'     => true,
			),
			'social_style'   => array(
				'type'    => 'radio',
				'label'   => __( 'Icon selection', 'industrypress' ),
				'default' => 'icons',
				'choices' => array(
					'icons'        => __( 'Icons only', 'industrypress' ),
					'icons_labels' => __( 'Icons and names', 'industrypress' ),
					'labels'       => __( 'Names only', 'industrypress' ),
				),
			),
			'social_shape'   => array(
				'type'    => 'radio',
				'label'   => __( 'Icon shape', 'industrypress' ),
				'default' => 'plain',
				'choices' => array(
					'plain'  => __( 'Plain', 'industrypress' ),
					'circle' => __( 'Circle', 'industrypress' ),
					'square' => __( 'Rounded square', 'industrypress' ),
				),
			),
			'social_colors'  => array(
				'type'    => 'radio',
				'label'   => __( 'Icon colors', 'industrypress' ),
				'default' => 'inherit',
				'choices' => array(
					'inherit' => __( 'Match surrounding text', 'industrypress' ),
					'brand'   => __( 'Network brand colors', 'industrypress' ),
				),
			),
			'social_new_tab' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Open in a new tab', 'industrypress' ),
				'description' => __( 'Links always use rel="noopener noreferrer me". A screen reader note says when a link opens a new tab.', 'industrypress' ),
				'default'     => false,
			),
		),
	);

	if ( ! industrypress_toolkit_active() ) {
		$sections['social_sharing_note'] = array(
			'title'    => __( 'Social sharing', 'industrypress' ),
			'page'     => 'social',
			'priority' => 30,
			'fields'   => array(
				'social_sharing_info' => array(
					'type'        => 'info',
					'label'       => __( 'Share buttons', 'industrypress' ),
					'description' => __( 'Share buttons on articles are provided by the optional IndustryPress Toolkit plugin, because the WordPress.org theme guidelines classify share buttons as plugin functionality. Activate it under Plugins to configure sharing here.', 'industrypress' ),
				),
			),
		);
	}

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_social_settings_sections' );

/**
 * Whether the optional IndustryPress Toolkit companion plugin is active.
 *
 * @return bool
 */
function industrypress_toolkit_active() {
	return defined( 'INDUSTRYPRESS_TOOLKIT_VERSION' );
}
