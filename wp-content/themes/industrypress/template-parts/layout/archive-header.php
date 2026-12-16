<?php
/**
 * Archive and search page header.
 *
 * @package IndustryPress
 */

$industrypress_s = industrypress_get_settings();

if ( ! $industrypress_s['archive_show_title'] && ! $industrypress_s['archive_show_description'] && ! is_search() ) {
	return;
}

$industrypress_image = 0;
if ( is_category() && $industrypress_s['archive_category_image'] ) {
	$industrypress_image = absint( get_term_meta( get_queried_object_id(), 'industrypress_image', true ) );
}
?>
<header class="page-header ip-archive-header<?php echo $industrypress_image ? ' has-image' : ''; ?>">
	<?php
	if ( $industrypress_image ) {
		echo wp_get_attachment_image(
			$industrypress_image,
			'industrypress-wide',
			false,
			array(
				'class'         => 'ip-archive-image',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
	}
	?>
	<div class="ip-archive-copy">
		<?php
		if ( is_search() ) {
			/* translators: %s: search query. */
			printf( '<h1 class="page-title">' . esc_html__( 'Search results for: %s', 'industrypress' ) . '</h1>', '<span>' . esc_html( get_search_query() ) . '</span>' );
		} elseif ( $industrypress_s['archive_show_title'] ) {
			the_archive_title( '<h1 class="page-title">', '</h1>' );
		}

		if ( $industrypress_s['archive_show_description'] && ! is_search() ) {
			if ( is_author() ) {
				$industrypress_author = get_queried_object();
				if ( $industrypress_author instanceof WP_User && $industrypress_author->description ) {
					echo '<div class="archive-description ip-author-box">' . get_avatar( $industrypress_author->ID, 72 ) . wp_kses_post( wpautop( $industrypress_author->description ) ) . '</div>';
				}
			} else {
				the_archive_description( '<div class="archive-description">', '</div>' );
			}
		}
		?>
	</div>
</header>
