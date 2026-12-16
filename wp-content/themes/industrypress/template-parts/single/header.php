<?php
/**
 * Article header for the Standard and Centered layouts.
 *
 * @package IndustryPress
 */

$industrypress_meta     = (array) industrypress_get_setting( 'single_meta' );
$industrypress_position = industrypress_get_setting( 'featured_image_position' );

if ( 'above_title' === $industrypress_position ) {
	get_template_part( 'template-parts/single/thumbnail' );
}
?>
<header class="entry-header">
	<?php
	if ( in_array( 'category', $industrypress_meta, true ) ) {
		industrypress_the_category();
	}
	the_title( '<h1 class="entry-title">', '</h1>' );
	if ( has_excerpt() ) {
		echo '<div class="entry-standfirst">' . wp_kses_post( wpautop( get_the_excerpt() ) ) . '</div>';
	}
	industrypress_post_meta( array_fill_keys( $industrypress_meta, true ) );
	?>
</header>
<?php
if ( 'below_title' === $industrypress_position ) {
	get_template_part( 'template-parts/single/thumbnail' );
}
