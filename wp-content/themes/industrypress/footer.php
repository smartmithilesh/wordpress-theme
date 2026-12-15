<?php
/**
 * Site footer.
 *
 * @package IndustryPress
 */
?>
<footer class="site-footer">
	<div class="site-width footer-widgets">
		<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
			<div class="footer-column">
				<?php if ( is_active_sidebar( 'footer-' . $i ) ) : ?>
					<?php dynamic_sidebar( 'footer-' . $i ); ?>
				<?php endif; ?>
			</div>
		<?php endfor; ?>
	</div>
	<div class="footer-bottom">
		<div class="site-width footer-bottom-inner">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer',
				'menu_class'     => 'footer-menu',
				'container'      => false,
				'depth'          => 1,
			) );
			?>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
