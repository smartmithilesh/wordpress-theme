<?php
/**
 * Category template.
 *
 * @package IndustryPress
 */
get_header();
?>
<main id="primary" class="site-main">
	<div class="site-width content-layout">
		<section class="content-column">
			<header class="page-header">
				<?php the_archive_title( '<h1>', '</h1>' ); ?>
				<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
			</header>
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
