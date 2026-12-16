<?php
/**
 * Homepage section layout: one large overlay story and up to four smaller ones.
 *
 * @package IndustryPress
 *
 * @var array $args { query: WP_Query, section: array, card: array }
 */

$industrypress_query = $args['query'];
$industrypress_index = 0;
?>
<div class="ip-posts ip-posts--mosaic">
	<?php
	while ( $industrypress_query->have_posts() ) {
		$industrypress_query->the_post();
		industrypress_render_card(
			array_merge(
				$args['card'],
				array(
					'style'      => 0 === $industrypress_index ? 'featured' : 'overlay',
					'heading'    => 'h3',
					'image_size' => 0 === $industrypress_index ? 'industrypress-wide' : 'industrypress-card',
					'sizes'      => 0 === $industrypress_index ? '(max-width: 767px) 100vw, 640px' : '(max-width: 767px) 100vw, 320px',
				)
			)
		);
		++$industrypress_index;
	}
	?>
</div>
