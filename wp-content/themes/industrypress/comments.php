<?php
/**
 * Comments template.
 *
 * @package IndustryPress
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area" aria-label="<?php esc_attr_e( 'Comments', 'industrypress' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$industrypress_comments_number = get_comments_number();
			printf(
				/* translators: %1$s: number of comments. */
				esc_html( _nx( '%1$s Comment', '%1$s Comments', $industrypress_comments_number, 'comments title', 'industrypress' ) ),
				esc_html( number_format_i18n( $industrypress_comments_number ) )
			);
			?>
		</h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 56 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'industrypress' ); ?></p>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
