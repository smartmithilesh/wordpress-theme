<?php
/**
 * Breaking news ticker.
 *
 * @package IndustryPress
 */
$industrypress_breaking = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 5,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
if ( $industrypress_breaking->have_posts() ) :
?>
<section class="breaking-news" aria-label="<?php esc_attr_e( 'Breaking news', 'industrypress' ); ?>">
	<div class="site-width breaking-news-inner">
		<h2><?php esc_html_e( 'Breaking', 'industrypress' ); ?></h2>
		<ul>
			<?php while ( $industrypress_breaking->have_posts() ) : $industrypress_breaking->the_post(); ?>
				<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
			<?php endwhile; ?>
		</ul>
	</div>
</section>
<?php
endif;
wp_reset_postdata();
