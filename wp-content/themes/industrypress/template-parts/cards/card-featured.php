<?php
/**
 * Featured card: a large lead story with the title over a wide image.
 *
 * @package IndustryPress
 *
 * @var array $args Card arguments (see industrypress_card_args()).
 */

$industrypress_card = industrypress_card_args( isset( $args ) ? $args : array() );
if ( 'industrypress-card' === $industrypress_card['image_size'] ) {
	$industrypress_card['image_size'] = 'industrypress-wide';
}
?>
<article <?php post_class( industrypress_card_classes( $industrypress_card, 'featured' ) ); ?>>
	<?php industrypress_card_image( $industrypress_card ); ?>
	<div class="ip-card-body ip-card-overlay featured-primary-copy">
		<?php industrypress_card_category( $industrypress_card ); ?>
		<?php industrypress_card_title( $industrypress_card ); ?>
		<?php industrypress_card_meta( $industrypress_card ); ?>
		<?php industrypress_card_footer( $industrypress_card ); ?>
	</div>
</article>
