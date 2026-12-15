<?php
/**
 * Search results template.
 *
 * @package IndustryPress
 */
get_header();
?>
<main id="primary" class="site-main">
	<div class="site-width content-layout">
		<section class="content-column">
			<header class="page-header"><h1><?php printf( esc_html__( 'Search results for: %s', 'industrypress' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1></header>
			<?php if ( have_posts() ) : ?>
				<div class="archive-grid">
					<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/content', 'card' ); endwhile; ?>
				</div>
				<?php industrypress_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</section>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php get_footer(); ?>
