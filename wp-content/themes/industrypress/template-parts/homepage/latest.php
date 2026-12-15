<?php
/**
 * Latest news homepage section.
 *
 * @package IndustryPress
 */
$industrypress_count = industrypress_sanitize_post_count( get_theme_mod( 'industrypress_post_count', 6 ) );
$industrypress_latest = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $industrypress_count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
?>
<section class="latest-news" aria-labelledby="latest-heading">
	<h2 id="latest-heading" class="section-heading"><?php esc_html_e( 'Latest News', 'industrypress' ); ?></h2>
	<?php if ( $industrypress_latest->have_posts() ) : ?>
		<div class="archive-grid">
			<?php while ( $industrypress_latest->have_posts() ) : $industrypress_latest->the_post(); ?>
				<?php get_template_part( 'template-parts/content/content', 'card' ); ?>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'No posts have been published yet.', 'industrypress' ); ?></p>
	<?php endif; ?>
</section>
<?php wp_reset_postdata(); ?>
