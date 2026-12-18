<?php
/** Manually controlled carousel with a native scrolling fallback. */
$industrypress_query = $args['query'];
?>
<div class="ip-carousel">
	<div class="ip-slide-controls" hidden>
		<button type="button" data-step="-1" aria-label="<?php esc_attr_e( 'Previous story', 'industrypress' ); ?>">←</button>
		<output aria-live="polite"></output>
		<button type="button" data-step="1" aria-label="<?php esc_attr_e( 'Next story', 'industrypress' ); ?>">→</button>
	</div>
	<div class="ip-slides" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Featured stories', 'industrypress' ); ?>">
		<?php
		while ( $industrypress_query->have_posts() ) {
			$industrypress_query->the_post();
			industrypress_render_card( array_merge( $args['card'], array( 'style' => 'featured', 'sizes' => '100vw' ) ) );
		}
		?>
	</div>
</div>
