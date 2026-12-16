<?php
/**
 * Page.
 *
 * @package IndustryPress
 */

get_header();
?>
<main id="primary" class="site-main">
	<div class="<?php echo esc_attr( industrypress_layout_classes() ); ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-page content-column ip-content--' . industrypress_get_setting( 'single_content_width' ) ); ?>>
				<header class="entry-header"><?php the_title( '<h1 class="entry-title">', '</h1>' ); ?></header>
				<?php get_template_part( 'template-parts/single/thumbnail' ); ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php wp_link_pages(); ?>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
		<?php endwhile; ?>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
