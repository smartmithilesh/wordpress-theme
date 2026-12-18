<?php
/**
 * Site footer.
 *
 * @package IndustryPress
 */

$industrypress_s = industrypress_get_settings();
do_action( 'industrypress_before_footer' );

if ( $industrypress_s['footer_enabled'] ) :
	$industrypress_layouts = industrypress_footer_layouts();
	$industrypress_columns = isset( $industrypress_layouts[ $industrypress_s['footer_columns_layout'] ] ) ? $industrypress_layouts[ $industrypress_s['footer_columns_layout'] ] : array( 1, 1, 1 );
	$industrypress_has     = false;
	foreach ( array_keys( $industrypress_columns ) as $industrypress_i ) {
		$industrypress_has = $industrypress_has || is_active_sidebar( 'footer-' . ( $industrypress_i + 1 ) );
	}
	?>
	<footer class="site-footer ip-footer-<?php echo esc_attr( $industrypress_s['footer_bottom_layout'] ); ?>">
		<?php industrypress_ad_slot( 'footer' ); ?>
		<?php if ( $industrypress_s['footer_widgets'] && $industrypress_has ) : ?>
			<div class="site-width footer-widgets" style="<?php echo esc_attr( '--ip-footer-columns:' . implode( 'fr ', array_map( 'absint', $industrypress_columns ) ) . 'fr' ); ?>">
				<?php foreach ( array_keys( $industrypress_columns ) as $industrypress_i ) : ?>
					<div class="footer-column footer-column-<?php echo absint( $industrypress_i + 1 ); ?>">
						<?php dynamic_sidebar( 'footer-' . ( $industrypress_i + 1 ) ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<div class="footer-bottom">
			<div class="site-width footer-bottom-inner">
				<div class="site-info"><?php echo wp_kses_post( industrypress_copyright_text() ); ?></div>
				<?php
				if ( $industrypress_s['footer_menu'] && has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location'       => 'footer',
							'menu_class'           => 'footer-menu',
							'container'            => 'nav',
							'container_class'      => 'footer-navigation',
							'container_aria_label' => __( 'Footer', 'industrypress' ),
							'depth'                => 1,
						)
					);
				}
				if ( $industrypress_s['social_footer'] ) {
					industrypress_social_links( 'footer' );
				}
				?>
			</div>
		</div>
	</footer>
<?php endif; ?>
<?php if ( $industrypress_s['back_to_top'] ) : ?>
	<a href="#page" class="ip-back-to-top" data-ip-back-to-top>
		<?php industrypress_icon( 'arrow-up' ); ?>
		<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'industrypress' ); ?></span>
	</a>
<?php endif; ?>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
