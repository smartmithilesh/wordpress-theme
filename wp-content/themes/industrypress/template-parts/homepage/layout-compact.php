<?php
/**
 * Homepage section layout: numbered compact list.
 *
 * @package IndustryPress
 *
 * @var array $args { query: WP_Query, section: array, card: array }
 */

$industrypress_query = $args['query'];
$industrypress_cols  = min( 3, max( 1, industrypress_homepage_columns( $args['section'] ) ) );
$industrypress_grid  = industrypress_grid_columns( $industrypress_cols );
$industrypress_index = 0;
?>
<ol class="ip-posts ip-posts--compact" style="<?php echo esc_attr( $industrypress_grid[0] ); ?>">
	<?php
	while ( $industrypress_query->have_posts() ) {
		$industrypress_query->the_post();
		++$industrypress_index;
		echo '<li>';
		industrypress_render_card(
			array_merge(
				$args['card'],
				array(
					'style'  => 'list',
					'number' => $industrypress_index,
				)
			)
		);
		echo '</li>';
	}
	?>
</ol>
