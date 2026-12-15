<?php
/**
 * Single post template.
 *
 * @package IndustryPress
 */
get_header();
?>
<main id="primary" class="site-main">
	<div class="site-width content-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article content-column' ); ?>>
			<?php while ( have_posts() ) : the_post(); ?>
				<header class="entry-header">
					<?php industrypress_the_category(); ?>
					<h1 class="entry-title"><?php the_title(); ?></h1>
					<div class="entry-meta"><?php industrypress_posted_by(); ?> <?php industrypress_posted_on( true ); ?></div>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-thumbnail"><?php the_post_thumbnail( 'industrypress-wide' ); ?><?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption><?php endif; ?></figure>
				<?php endif; ?>
				<div class="entry-content"><?php the_content(); ?></div>
				<?php wp_link_pages( array( 'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'industrypress' ) . '">', 'after' => '</nav>' ) ); ?>
				<?php $industrypress_tags = get_the_tag_list( '', ' ' ); if ( $industrypress_tags ) : ?>
					<div class="entry-tags"><span><?php esc_html_e( 'Tags:', 'industrypress' ); ?></span> <?php echo wp_kses_post( $industrypress_tags ); ?></div>
				<?php endif; ?>
				<?php $industrypress_author_description = get_the_author_meta( 'description' ); if ( $industrypress_author_description ) : ?>
					<section class="author-bio" aria-label="<?php esc_attr_e( 'Author biography', 'industrypress' ); ?>">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 96 ); ?>
						<div><h2><?php echo esc_html( get_the_author() ); ?></h2><p><?php echo wp_kses_post( $industrypress_author_description ); ?></p></div>
					</section>
				<?php endif; ?>
				<?php
				$industrypress_categories = wp_get_post_categories( get_the_ID(), array( 'fields' => 'ids' ) );
				if ( $industrypress_categories ) {
					$industrypress_related = new WP_Query( array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 3,
						'post__not_in'        => array( get_the_ID() ),
						'category__in'        => $industrypress_categories,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					) );
					if ( $industrypress_related->have_posts() ) :
				?>
						<section class="related-posts" aria-labelledby="related-heading">
							<h2 id="related-heading" class="section-heading"><?php esc_html_e( 'Related Stories', 'industrypress' ); ?></h2>
							<div class="archive-grid">
								<?php while ( $industrypress_related->have_posts() ) : $industrypress_related->the_post(); get_template_part( 'template-parts/content/content', 'card' ); endwhile; ?>
							</div>
						</section>
					<?php endif; wp_reset_postdata();
				}
				?>
				<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'industrypress' ); ?>">
					<div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
					<div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
				</nav>
				<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
			<?php endwhile; ?>
		</article>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php get_footer(); ?>
