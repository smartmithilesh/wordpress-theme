<?php
/**
 * On-demand post previews for category links in the primary menu.
 *
 * @package IndustryPress
 */

defined( 'ABSPATH' ) || exit;

function industrypress_category_preview_link( $atts, $item, $args, $depth ) {
	if ( 0 !== $depth || 'primary' !== ( $args->theme_location ?? '' ) || 'category' !== $item->object
		|| ! industrypress_get_setting( 'nav_category_posts' ) || in_array( 'menu-item-has-children', $item->classes, true ) ) {
		return $atts;
	}

	$atts['data-ip-category'] = absint( $item->object_id );
	/* translators: %s: Category name in the navigation menu. */
	$atts['data-ip-preview-label'] = sprintf( __( 'Latest posts in %s', 'industrypress' ), wp_strip_all_tags( $item->title ) );
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'industrypress_category_preview_link', 10, 4 );

/** Read-only endpoint. Guests and signed-in users see only public posts. */
function industrypress_category_preview() {
	$id = isset( $_GET['category'] ) && is_string( $_GET['category'] ) ? absint( $_GET['category'] ) : 0;
	if ( ! $id || ! industrypress_get_setting( 'nav_category_posts' ) ) {
		wp_send_json_error( null, 404 );
	}
	$term = get_term( $id, 'category' );
	if ( ! $term || is_wp_error( $term ) ) {
		wp_send_json_error( null, 404 );
	}
	$url = get_term_link( $term );
	if ( is_wp_error( $url ) ) {
		wp_send_json_error( null, 404 );
	}

	$images = industrypress_get_setting( 'nav_category_images' );
	$query  = new WP_Query(
		array(
			'cat'                    => $id,
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'has_password'           => false,
			'posts_per_page'         => min( 5, max( 2, (int) industrypress_get_setting( 'nav_category_count' ) ) ),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => $images,
		)
	);
	if ( $images ) {
		update_post_thumbnail_cache( $query );
	}
	ob_start();
	?>
	<div class="ip-preview-heading">
		<strong><?php echo esc_html( $term->name ); ?></strong>
		<a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'View all', 'industrypress' ); ?> <span aria-hidden="true">→</span></a>
	</div>
	<?php if ( ! $query->posts ) : ?>
		<p><?php esc_html_e( 'No posts in this category yet.', 'industrypress' ); ?></p>
	<?php endif; ?>
	<div class="ip-preview-stories">
		<?php foreach ( $query->posts as $story ) : ?>
			<a class="ip-preview-story" href="<?php echo esc_url( get_permalink( $story ) ); ?>">
				<?php
				if ( $images ) {
					echo get_the_post_thumbnail( $story, 'industrypress-card', array( 'alt' => '', 'sizes' => '240px' ) );
				}
				?>
				<span><?php echo esc_html( get_the_title( $story ) ?: __( 'Untitled', 'industrypress' ) ); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $story ) ); ?>"><?php echo esc_html( get_the_date( '', $story ) ); ?></time>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
	wp_send_json_success( ob_get_clean() );
}
add_action( 'wp_ajax_industrypress_category_preview', 'industrypress_category_preview' );
add_action( 'wp_ajax_nopriv_industrypress_category_preview', 'industrypress_category_preview' );
