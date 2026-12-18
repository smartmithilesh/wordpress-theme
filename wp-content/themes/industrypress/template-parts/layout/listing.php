<?php
/**
 * Post listing used by the blog, archives and search results.
 *
 * @package IndustryPress
 *
 * @var array $args { context: blog|archive }
 */

$industrypress_context = isset( $args['context'] ) ? $args['context'] : 'archive';
?>
<main id="primary" class="site-main">
	<div class="<?php echo esc_attr( industrypress_layout_classes() ); ?>">
		<section class="content-column" aria-label="<?php esc_attr_e( 'Posts', 'industrypress' ); ?>">
			<?php
			if ( 'blog' === $industrypress_context ) {
				$industrypress_posts_page = (int) get_option( 'page_for_posts' );
				$industrypress_title      = is_home() && $industrypress_posts_page && ! is_front_page() ? get_the_title( $industrypress_posts_page ) : industrypress_get_setting( 'blog_title' );
				if ( $industrypress_title ) {
					echo '<header class="page-header"><h1 class="page-title">' . esc_html( $industrypress_title ) . '</h1></header>';
				}
			} else {
				get_template_part( 'template-parts/layout/archive-header' );
				industrypress_category_browse();
			}

			if ( have_posts() ) {
				industrypress_render_listing( $industrypress_context );
			} else {
				get_template_part( 'template-parts/content/content', 'none' );
			}
			?>
		</section>
		<?php get_sidebar(); ?>
	</div>
</main>
