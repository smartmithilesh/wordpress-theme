<?php
/**
 * Front page template.
 *
 * @package IndustryPress
 */
get_header();
?>
<main id="primary" class="site-main">
	<?php if ( get_theme_mod( 'industrypress_breaking_news', true ) ) : ?>
		<?php get_template_part( 'template-parts/homepage/breaking-news' ); ?>
	<?php endif; ?>
	<div class="site-width">
		<?php get_template_part( 'template-parts/homepage/featured' ); ?>
		<div class="content-layout homepage-layout">
			<div class="content-column">
				<?php get_template_part( 'template-parts/homepage/latest' ); ?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</main>
<?php get_footer(); ?>
