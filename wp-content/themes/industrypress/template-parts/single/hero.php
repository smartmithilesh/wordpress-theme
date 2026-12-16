<?php
/**
 * Hero article header: full-width image with the title over it.
 *
 * @package IndustryPress
 */

$industrypress_meta = (array) industrypress_get_setting( 'single_meta' );
?>
<header class="ip-article-hero entry-header<?php echo has_post_thumbnail() ? ' has-image' : ''; ?>">
	<?php
	if ( has_post_thumbnail() && ! post_password_required() ) {
		the_post_thumbnail(
			'full',
			array(
				'class'         => 'ip-article-hero-image',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'sizes'         => '100vw',
			)
		);
	}
	?>
	<div class="site-width ip-article-hero-copy">
		<?php
		if ( in_array( 'category', $industrypress_meta, true ) ) {
			industrypress_the_category();
		}
		the_title( '<h1 class="entry-title">', '</h1>' );
		industrypress_post_meta( array_fill_keys( $industrypress_meta, true ) );
		?>
	</div>
</header>
