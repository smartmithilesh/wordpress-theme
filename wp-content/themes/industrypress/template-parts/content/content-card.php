<?php
/**
 * Card post partial.
 *
 * @package IndustryPress
 */
?>
<article <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php the_post_thumbnail( 'industrypress-card' ); ?></a>
	<?php endif; ?>
	<div class="post-card-copy">
		<?php industrypress_the_category(); ?>
		<h2 class="entry-title"><a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
		<div class="entry-meta"><?php industrypress_posted_on(); ?></div>
		<div class="entry-summary"><?php the_excerpt(); ?></div>
	</div>
</article>
