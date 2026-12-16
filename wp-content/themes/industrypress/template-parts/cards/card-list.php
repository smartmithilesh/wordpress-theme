<?php
/**
 * Compact list item: optional number, small thumbnail, title and date.
 *
 * @package IndustryPress
 *
 * @var array $args Card arguments (see industrypress_card_args()).
 */

$industrypress_card                      = industrypress_card_args( isset( $args ) ? $args : array() );
$industrypress_card['image_size']        = 'thumbnail';
$industrypress_card['sizes']             = '96px';
$industrypress_card['show']['excerpt']   = false;
$industrypress_card['show']['read_more'] = false;
?>
<article <?php post_class( industrypress_card_classes( $industrypress_card, 'list' ) ); ?>>
	<?php if ( $industrypress_card['number'] ) : ?>
		<span class="ip-card-number" aria-hidden="true"><?php echo esc_html( number_format_i18n( $industrypress_card['number'] ) ); ?></span>
	<?php endif; ?>
	<?php industrypress_card_image( $industrypress_card ); ?>
	<div class="ip-card-body">
		<?php industrypress_card_category( $industrypress_card ); ?>
		<?php industrypress_card_title( $industrypress_card ); ?>
		<?php industrypress_card_meta( $industrypress_card ); ?>
	</div>
</article>
