<?php
/**
 * Single post.
 *
 * @package IndustryPress
 */

get_header();

while ( have_posts() ) :
	the_post();
	$industrypress_layout = industrypress_get_article_layout();
	$industrypress_width  = industrypress_get_setting( 'single_content_width' );
	?>
	<main id="primary" class="site-main">
		<?php
		if ( 'hero' === $industrypress_layout ) {
			get_template_part( 'template-parts/single/hero' );
		}
		?>
		<div class="<?php echo esc_attr( industrypress_layout_classes() ); ?>">
			<article id="post-<?php the_ID(); ?>" <?php post_class( array( 'single-article', 'content-column', 'ip-article--' . $industrypress_layout, 'ip-content--' . $industrypress_width ) ); ?>>
				<?php
				if ( 'hero' !== $industrypress_layout ) {
					get_template_part( 'template-parts/single/header' );
				}

				industrypress_ad_slot( 'before_content' );

				/**
				 * Fires before the article text.
				 */
				do_action( 'industrypress_before_entry_content' );
				?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
				<?php
				wp_link_pages(
					array(
						'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'industrypress' ) . '">',
						'after'  => '</nav>',
					)
				);

				/**
				 * Fires after the article text, before tags and the author box.
				 * The IndustryPress Toolkit adds share buttons here.
				 */
				do_action( 'industrypress_after_entry_content' );

				industrypress_ad_slot( 'after_content' );

				get_template_part( 'template-parts/single/footer' );
				?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</main>
	<?php
endwhile;

get_footer();
