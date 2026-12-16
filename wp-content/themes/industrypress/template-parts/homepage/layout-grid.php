<?php
/**
 * Homepage section layout: grid of cards.
 *
 * @package IndustryPress
 *
 * @var array $args { query: WP_Query, section: array, card: array }
 */

$industrypress_query = $args['query'];
$industrypress_cols  = industrypress_homepage_columns( $args['section'] );
$industrypress_grid  = industrypress_grid_columns( $industrypress_cols );
$industrypress_card  = array_merge(
	$args['card'],
	array( 'sizes' => industrypress_grid_sizes( $industrypress_cols, $industrypress_grid[1], $industrypress_grid[2] ) )
);
?>
<div class="ip-posts ip-posts--grid" style="<?php echo esc_attr( $industrypress_grid[0] ); ?>">
	<?php
	while ( $industrypress_query->have_posts() ) {
		$industrypress_query->the_post();
		industrypress_render_card( $industrypress_card );
	}
	?>
</div>
