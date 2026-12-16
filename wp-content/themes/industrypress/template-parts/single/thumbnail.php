<?php
/**
 * Featured image of an article.
 *
 * @package IndustryPress
 */

if ( ! has_post_thumbnail() || post_password_required() ) {
	return;
}
$industrypress_caption = get_the_post_thumbnail_caption();
?>
<figure class="entry-thumbnail">
	<?php
	the_post_thumbnail(
		'industrypress-wide',
		array(
			'loading'       => 'eager',
			'fetchpriority' => 'high',
		)
	);
	?>
	<?php if ( $industrypress_caption ) : ?>
		<figcaption><?php echo wp_kses_post( $industrypress_caption ); ?></figcaption>
	<?php endif; ?>
</figure>
