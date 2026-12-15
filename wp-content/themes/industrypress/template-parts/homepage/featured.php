<?php
/**
 * Featured homepage section.
 *
 * @package IndustryPress
 */
$industrypress_featured_category = absint( get_theme_mod( 'industrypress_featured_category', 0 ) );
$industrypress_featured_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 5,
	'ignore_sticky_posts' => false,
	'no_found_rows'       => true,
);
if ( $industrypress_featured_category ) {
	$industrypress_featured_args['cat'] = $industrypress_featured_category;
}
$industrypress_featured = new WP_Query( $industrypress_featured_args );
if ( ! $industrypress_featured->have_posts() ) {
	wp_reset_postdata();
	return;
}
?>
<section class="featured-grid" aria-labelledby="featured-heading">
	<h2 id="featured-heading" class="section-heading"><?php esc_html_e( 'Top Stories', 'industrypress' ); ?></h2>
	<?php $industrypress_featured_index = 0; ?>
	<?php while ( $industrypress_featured->have_posts() ) : $industrypress_featured->the_post(); ?>
		<?php if ( 0 === $industrypress_featured_index ) : ?>
			<article <?php post_class( 'featured-primary' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?><a class="featured-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'industrypress-wide' ); ?></a><?php endif; ?>
				<div class="featured-primary-copy">
					<?php industrypress_the_category(); ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<div class="entry-meta"><?php industrypress_posted_on(); ?> <?php industrypress_posted_by(); ?></div>
				</div>
			</article>
		<?php else : ?>
			<article <?php post_class( 'featured-secondary' ); ?>>
				<?php if ( has_post_thumbnail() ) : ?><a class="featured-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'industrypress-card' ); ?></a><?php endif; ?>
				<div>
					<?php industrypress_the_category(); ?>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					<div class="entry-meta"><?php industrypress_posted_on(); ?></div>
				</div>
			</article>
		<?php endif; ?>
		<?php $industrypress_featured_index++; ?>
	<?php endwhile; ?>
</section>
<?php wp_reset_postdata(); ?>
