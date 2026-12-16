<?php
/**
 * Overlay card: text over the image on a dark gradient.
 *
 * Falls back to a solid panel when the post has no featured image.
 *
 * @package IndustryPress
 *
 * @var array $args Card arguments (see industrypress_card_args()).
 */

$industrypress_card                    = industrypress_card_args( isset( $args ) ? $args : array() );
$industrypress_card['show']['excerpt'] = false;
?>
<article <?php post_class( industrypress_card_classes( $industrypress_card, 'overlay' ) ); ?>>
	<?php industrypress_card_image( $industrypress_card ); ?>
	<div class="ip-card-body ip-card-overlay">
		<?php industrypress_card_category( $industrypress_card ); ?>
		<?php industrypress_card_title( $industrypress_card ); ?>
		<?php industrypress_card_meta( $industrypress_card ); ?>
	</div>
</article>
