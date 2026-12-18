<?php
/** Natural-height cards arranged in responsive columns. */
$industrypress_query = $args['query'];
$industrypress_cols  = industrypress_homepage_columns( $args['section'] );
$industrypress_grid  = industrypress_grid_columns( $industrypress_cols );
?>
<div class="ip-masonry" style="<?php echo esc_attr( $industrypress_grid[0] ); ?>">
	<?php
	while ( $industrypress_query->have_posts() ) {
		$industrypress_query->the_post();
		industrypress_render_card( $args['card'] );
	}
	?>
</div>
