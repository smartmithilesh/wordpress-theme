<?php
/**
 * Everything after the article text: tags, author box, post navigation,
 * related posts and comments.
 *
 * @package IndustryPress
 */

$industrypress_s = industrypress_get_settings();

if ( $industrypress_s['single_tags'] ) {
	$industrypress_tags = get_the_tag_list( '', ' ' );
	if ( $industrypress_tags && ! is_wp_error( $industrypress_tags ) ) {
		echo '<div class="entry-tags"><span class="entry-tags-label">' . esc_html__( 'Tags:', 'industrypress' ) . '</span> ' . wp_kses_post( $industrypress_tags ) . '</div>';
	}
}

if ( $industrypress_s['author_bio'] ) {
	$industrypress_bio = get_the_author_meta( 'description' );
	if ( $industrypress_bio || $industrypress_s['author_more'] ) {
		$industrypress_avatar = $industrypress_s['author_avatar'] ? get_avatar( get_the_author_meta( 'ID' ), 96 ) : '';
		$industrypress_url    = get_author_posts_url( get_the_author_meta( 'ID' ) );
		?>
		<section class="author-bio<?php echo $industrypress_avatar ? '' : ' ip-no-avatar'; ?>" aria-label="<?php esc_attr_e( 'About the author', 'industrypress' ); ?>">
			<?php echo wp_kses_post( $industrypress_avatar ); ?>
			<div>
				<h2><a href="<?php echo esc_url( $industrypress_url ); ?>"><?php echo esc_html( get_the_author() ); ?></a></h2>
				<?php if ( $industrypress_bio ) : ?>
					<p><?php echo wp_kses_post( $industrypress_bio ); ?></p>
				<?php endif; ?>
				<?php if ( $industrypress_s['author_more'] ) : ?>
					<a href="<?php echo esc_url( $industrypress_url ); ?>"><?php esc_html_e( 'More articles by this author', 'industrypress' ); ?></a>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}

if ( $industrypress_s['post_navigation'] ) {
	the_post_navigation(
		array(
			'prev_text'          => '<span class="ip-nav-direction">' . esc_html__( 'Previous article', 'industrypress' ) . '</span> <span class="ip-nav-title">%title</span>',
			'next_text'          => '<span class="ip-nav-direction">' . esc_html__( 'Next article', 'industrypress' ) . '</span> <span class="ip-nav-title">%title</span>',
			'screen_reader_text' => __( 'Post navigation', 'industrypress' ),
		)
	);
}

$industrypress_related = industrypress_related_query();
if ( $industrypress_related ) {
	$industrypress_cols = min( 3, $industrypress_related->post_count );
	$industrypress_grid = industrypress_grid_columns( $industrypress_cols );
	?>
	<section class="related-posts" aria-labelledby="related-heading">
		<h2 id="related-heading" class="ip-section-title section-heading"><?php esc_html_e( 'Related Stories', 'industrypress' ); ?></h2>
		<div class="ip-posts ip-posts--grid" style="<?php echo esc_attr( $industrypress_grid[0] ); ?>">
			<?php
			while ( $industrypress_related->have_posts() ) {
				$industrypress_related->the_post();
				industrypress_render_card(
					array(
						'style'   => 'grid',
						'heading' => 'h3',
						'sizes'   => industrypress_grid_sizes( $industrypress_cols, $industrypress_grid[1], $industrypress_grid[2], 72 ),
					)
				);
			}
			wp_reset_postdata();
			?>
		</div>
	</section>
	<?php
}

if ( $industrypress_s['single_comments'] && ( comments_open() || get_comments_number() ) ) {
	comments_template();
}
