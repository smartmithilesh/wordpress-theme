<?php
/**
 * Homepage section layout: headline ticker (breaking news bar).
 *
 * The list scrolls when animations are enabled and the visitor has not asked
 * for reduced motion; hovering or focusing it pauses the movement.
 *
 * @package IndustryPress
 *
 * @var array $args { query: WP_Query, section: array, card: array }
 */

$industrypress_query = $args['query'];
$industrypress_label = '' !== $args['section']['title'] ? $args['section']['title'] : __( 'Breaking', 'industrypress' );
?>
<div class="ip-ticker breaking-news-inner" data-speed="<?php echo esc_attr( industrypress_get_setting( 'ticker_speed' ) ); ?>">
	<h2 class="ip-ticker-label"><?php echo esc_html( $industrypress_label ); ?></h2>
	<div class="ip-ticker-track">
		<ul class="ip-ticker-list">
			<?php
			while ( $industrypress_query->have_posts() ) {
				$industrypress_query->the_post();
				printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink() ), esc_html( get_the_title() ) );
			}
			?>
		</ul>
	</div>
</div>
