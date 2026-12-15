<?php
/**
 * Template Name: Full Width Page
 *
 * @package IndustryPress
 */
get_header();
?>
<main id="primary" class="site-main">
	<div class="site-width narrow-content">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-page' ); ?>>
			<?php while ( have_posts() ) : the_post(); ?>
				<header class="entry-header"><h1 class="entry-title"><?php the_title(); ?></h1></header>
				<?php if ( has_post_thumbnail() ) : ?><figure class="entry-thumbnail"><?php the_post_thumbnail( 'industrypress-wide' ); ?></figure><?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php wp_link_pages(); ?>
				<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
			<?php endwhile; ?>
		</article>
	</div>
</main>
<?php get_footer(); ?>
