<?php
/**
 * Homepage section layout: lead story with a side list.
 *
 * @package IndustryPress
 *
 * @var array $args { query: WP_Query, section: array, card: array }
 */

$industrypress_query = $args['query'];
$industrypress_index = 0;
?>
<div class="ip-posts ip-posts--hero featured-grid">
	<?php
	while ( $industrypress_query->have_posts() ) {
		$industrypress_query->the_post();
		if ( 0 === $industrypress_index ) {
			echo '<div class="ip-hero-lead">';
			industrypress_render_card(
				array_merge(
					$args['card'],
					array(
						'style'   => 'featured',
						'heading' => 'h3',
						'sizes'   => '(max-width: 1024px) 100vw, 780px',
					)
				)
			);
			echo '</div>';
		} else {
			if ( 1 === $industrypress_index ) {
				echo '<div class="ip-hero-side">';
			}
			$industrypress_side                    = $args['card'];
			$industrypress_side['style']           = 'horizontal';
			$industrypress_side['sizes']           = '(max-width: 767px) 35vw, 140px';
			$industrypress_side['show']['excerpt'] = false;
			industrypress_render_card( $industrypress_side );
		}
		++$industrypress_index;
	}
	echo $industrypress_index > 1 ? '</div>' : '';
	?>
</div>
