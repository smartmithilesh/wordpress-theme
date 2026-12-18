<?php
/** Publication-wide navigation, palette and typography. */
defined( 'ABSPATH' ) || exit;

function industrypress_edition_tools() {
	$topics = array();
	if ( industrypress_is_homepage_builder() && industrypress_get_setting( 'topic_strip' ) ) {
		$posts = get_posts(
			array(
				'numberposts'  => 12,
				'has_password' => false,
				'orderby'      => array( 'comment_count' => 'DESC', 'date' => 'DESC' ),
				'date_query'   => array( array( 'after' => '30 days ago' ) ),
			)
		);
		foreach ( $posts as $post ) {
			$tags = get_the_tags( $post );
			foreach ( is_array( $tags ) && $tags ? $tags : get_the_category( $post->ID ) as $term ) {
				if ( 'category' === $term->taxonomy && (int) get_option( 'default_category' ) === $term->term_id ) {
					continue;
				}
				$topics[ $term->term_id ] = $term;
			}
		}
	}
	if ( ! $topics ) {
		return;
	}
	?>
	<div class="ip-edition-tools"><div class="site-width">
		<?php if ( $topics ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Recent topics', 'industrypress' ); ?>">
				<strong><?php esc_html_e( 'In focus', 'industrypress' ); ?></strong>
				<?php foreach ( array_slice( $topics, 0, 6 ) as $term ) : ?>
					<?php $url = get_term_link( $term ); ?>
					<?php if ( ! is_wp_error( $url ) ) : ?>
						<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $term->name ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
	</div></div>
	<?php
}

function industrypress_breadcrumbs() {
	if ( ! industrypress_get_setting( 'site_crumbs' ) || ( ! is_singular( 'post' ) && ! is_category() ) ) {
		return;
	}
	$term = is_category() ? get_queried_object() : ( get_the_category( get_queried_object_id() )[0] ?? null );
	$ids = $term ? array_reverse( get_ancestors( $term->term_id, 'category' ) ) : array();
	if ( $term && ! is_category() ) {
		$ids[] = $term->term_id;
	}
	?>
	<nav class="site-width ip-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumbs', 'industrypress' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'industrypress' ); ?></a>
		<?php foreach ( $ids as $id ) : ?>
			<a href="<?php echo esc_url( get_category_link( $id ) ); ?>"><?php echo esc_html( get_cat_name( $id ) ); ?></a>
		<?php endforeach; ?>
		<span aria-current="page"><?php echo esc_html( is_category() ? single_cat_title( '', false ) : get_the_title( get_queried_object_id() ) ); ?></span>
	</nav>
	<?php
}

function industrypress_publication_assets() {
	$s = industrypress_get_settings();
	$uri = get_template_directory_uri() . '/assets/js/';
	if ( $s['reader_theme'] || ( is_single() && ( $s['reader_controls'] || $s['reader_contents'] ) ) || industrypress_is_homepage_builder() ) {
		wp_enqueue_script( 'industrypress-edition', $uri . 'edition.js', array(), INDUSTRYPRESS_VERSION, true );
	}
	if ( is_category() && $s['archive_filter'] ) {
		wp_enqueue_script( 'industrypress-filter', $uri . 'archive-filter.js', array(), INDUSTRYPRESS_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'industrypress_publication_assets' );

function industrypress_edition_classes( $classes ) {
	if ( industrypress_get_setting( 'wide_previews' ) ) {
		$classes[] = 'ip-wide-previews';
	}
	return $classes;
}
add_filter( 'body_class', 'industrypress_edition_classes' );

function industrypress_category_browse() {
	if ( ! is_category() || ! industrypress_get_setting( 'archive_filter' ) ) {
		return;
	}
	$url = get_category_link( get_queried_object_id() );
	?>
	<form class="ip-browse" action="<?php echo esc_url( $url ); ?>" method="get">
		<?php if ( ! get_option( 'permalink_structure' ) ) : ?>
			<input type="hidden" name="cat" value="<?php echo absint( get_queried_object_id() ); ?>">
		<?php endif; ?>
		<label><?php esc_html_e( 'Format', 'industrypress' ); ?>
			<select name="ip_format">
				<?php foreach ( array( '' => __( 'All', 'industrypress' ), 'video' => __( 'Video', 'industrypress' ), 'gallery' => __( 'Gallery', 'industrypress' ), 'audio' => __( 'Audio', 'industrypress' ) ) as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( get_query_var( 'ip_format' ), $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php esc_html_e( 'Sort', 'industrypress' ); ?>
			<select name="ip_sort">
				<?php foreach ( array( '' => __( 'Newest', 'industrypress' ), 'oldest' => __( 'Oldest', 'industrypress' ), 'popular' => __( 'Most discussed', 'industrypress' ) ) as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( get_query_var( 'ip_sort' ), $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<button type="submit" class="ip-button"><?php esc_html_e( 'Apply', 'industrypress' ); ?></button>
	</form>
	<?php
}

function industrypress_browse_vars( $vars ) {
	return array_merge( $vars, array( 'ip_format', 'ip_sort' ) );
}
add_filter( 'query_vars', 'industrypress_browse_vars' );

function industrypress_browse_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_category() || ! industrypress_get_setting( 'archive_filter' ) ) {
		return;
	}
	$format = $query->get( 'ip_format' );
	if ( in_array( $format, array( 'gallery', 'video', 'audio' ), true ) ) {
		$tax = (array) $query->get( 'tax_query', array() );
		$tax[] = array( 'taxonomy' => 'post_format', 'field' => 'slug', 'terms' => array( 'post-format-' . $format ) );
		$query->set( 'tax_query', $tax );
	}
	if ( 'oldest' === $query->get( 'ip_sort' ) ) {
		$query->set( 'order', 'ASC' );
	} elseif ( 'popular' === $query->get( 'ip_sort' ) ) {
		$query->set( 'orderby', array( 'comment_count' => 'DESC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'industrypress_browse_query' );

function industrypress_mode_button() {
	if ( industrypress_get_setting( 'reader_theme' ) ) {
		?>
		<button type="button" class="ip-mode" aria-pressed="false" hidden><span aria-hidden="true">◐</span> <?php esc_html_e( 'Dark mode', 'industrypress' ); ?></button>
		<?php
	}
}
add_action( 'industrypress_header_element_mode', 'industrypress_mode_button' );

function industrypress_saved_palette() {
	if ( industrypress_get_setting( 'reader_theme' ) ) {
		wp_print_inline_script_tag( "try{const m=localStorage.getItem('industrypress-mode');if(m==='dark'||m==='light')document.documentElement.dataset.ipMode=m;}catch(e){}" );
	}
}
add_action( 'wp_head', 'industrypress_saved_palette', 1 );
