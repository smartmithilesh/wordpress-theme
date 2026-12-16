<?php
/**
 * Social profile links.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SVG icon for a social service, from WordPress core's Social Icons block.
 *
 * @param string $service Core social-link service name.
 * @return string Trusted SVG markup from core, or an empty string.
 */
function industrypress_social_icon( $service ) {
	if ( ! function_exists( 'block_core_social_link_get_icon' ) ) {
		return '';
	}
	return (string) block_core_social_link_get_icon( $service );
}

/**
 * Configured social profiles.
 *
 * @return array key => array( label, url, service )
 */
function industrypress_get_social_profiles() {
	$profiles = array();
	foreach ( industrypress_social_networks() as $key => $network ) {
		$url = industrypress_get_setting( 'social_' . $key, '' );
		if ( $url ) {
			$profiles[ $key ] = array( $network[0], $url, $network[1] );
		}
	}
	return $profiles;
}

/**
 * Print the social links list.
 *
 * @param string $context header|footer|menu.
 */
function industrypress_social_links( $context = 'header' ) {
	$profiles = industrypress_get_social_profiles();
	if ( ! $profiles ) {
		return;
	}

	$s       = industrypress_get_settings();
	$new_tab = (bool) $s['social_new_tab'];
	$classes = array(
		'ip-social',
		'ip-social--' . $context,
		'ip-social--' . sanitize_html_class( $s['social_style'] ),
		'ip-social--' . sanitize_html_class( $s['social_shape'] ),
		'ip-social--' . sanitize_html_class( $s['social_colors'] ),
	);
	?>
	<ul class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" aria-label="<?php esc_attr_e( 'Social media', 'industrypress' ); ?>">
		<?php foreach ( $profiles as $key => $profile ) : ?>
			<li class="ip-social-item ip-social-item--<?php echo esc_attr( $key ); ?>">
				<a href="<?php echo esc_url( $profile[1] ); ?>" rel="noopener noreferrer me"<?php echo $new_tab ? ' target="_blank"' : ''; ?>>
					<?php if ( 'labels' !== $s['social_style'] ) : ?>
						<span class="ip-social-icon" aria-hidden="true"><?php echo industrypress_social_icon( $profile[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG markup bundled with WordPress core. ?></span>
					<?php endif; ?>
					<span class="<?php echo 'icons' === $s['social_style'] ? 'screen-reader-text' : 'ip-social-label'; ?>"><?php echo esc_html( $profile[0] ); ?></span>
					<?php if ( $new_tab ) : ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'industrypress' ); ?></span>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
