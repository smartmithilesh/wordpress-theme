<?php
/**
 * Homepage section layout: stacked horizontal cards.
 *
 * @package IndustryPress
 *
 * @var array $args { query: WP_Query, section: array, card: array }
 */

$industrypress_query = $args['query'];
$industrypress_card  = $args['card'];
if ( 'default' === $args['section']['card_style'] || in_array( $industrypress_card['style'], array( 'standard', 'vertical', 'grid' ), true ) ) {
	$industrypress_card['style'] = 'horizontal';
}
$industrypress_card['sizes'] = '(max-width: 767px) 40vw, 320px';
?>
<div class="ip-posts ip-posts--list">
	<?php
	while ( $industrypress_query->have_posts() ) {
		$industrypress_query->the_post();
		industrypress_render_card( $industrypress_card );
	}
	?>
</div>
