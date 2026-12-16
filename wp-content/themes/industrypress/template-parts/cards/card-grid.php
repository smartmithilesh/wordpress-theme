<?php
/**
 * Grid card: a dense tile with image, category and title only.
 *
 * @package IndustryPress
 *
 * @var array $args Card arguments (see industrypress_card_args()).
 */

$industrypress_card                      = industrypress_card_args( isset( $args ) ? $args : array() );
$industrypress_card['show']['excerpt']   = false;
$industrypress_card['show']['author']    = false;
$industrypress_card['show']['read_more'] = false;
?>
<article <?php post_class( industrypress_card_classes( $industrypress_card, 'grid' ) ); ?>>
	<?php industrypress_card_image( $industrypress_card ); ?>
	<div class="ip-card-body">
		<?php industrypress_card_category( $industrypress_card ); ?>
		<?php industrypress_card_title( $industrypress_card ); ?>
		<?php industrypress_card_meta( $industrypress_card ); ?>
	</div>
</article>
