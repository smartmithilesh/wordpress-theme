<?php
/** IndustryPress editorial content, resources and submissions. */
defined( 'ABSPATH' ) || exit;

function ipt_publications() {
	return array(
		'ipt_event'     => array( __( 'Events and exhibitions', 'industrypress-toolkit' ), __( 'Event', 'industrypress-toolkit' ), 'calendar-alt' ),
		'ipt_company'   => array( __( 'Company directory', 'industrypress-toolkit' ), __( 'Company', 'industrypress-toolkit' ), 'building' ),
		'ipt_product'   => array( __( 'Products', 'industrypress-toolkit' ), __( 'Product', 'industrypress-toolkit' ), 'products' ),
		'ipt_interview' => array( __( 'Interviews', 'industrypress-toolkit' ), __( 'Interview', 'industrypress-toolkit' ), 'microphone' ),
		'ipt_opinion'   => array( __( 'Expert opinions', 'industrypress-toolkit' ), __( 'Opinion', 'industrypress-toolkit' ), 'format-quote' ),
		'ipt_report'    => array( __( 'Market reports', 'industrypress-toolkit' ), __( 'Report', 'industrypress-toolkit' ), 'chart-line' ),
		'ipt_edition'   => array( __( 'Digital editions', 'industrypress-toolkit' ), __( 'Edition', 'industrypress-toolkit' ), 'book' ),
		'ipt_release'   => array( __( 'Press releases', 'industrypress-toolkit' ), __( 'Press release', 'industrypress-toolkit' ), 'megaphone' ),
	);
}

function ipt_register_publications() {
	foreach ( ipt_publications() as $key => $type ) {
		register_post_type(
			$key,
			array(
				'labels'       => array( 'name' => $type[0], 'singular_name' => $type[1] ),
				'public'       => true,
				'show_in_rest' => true,
				'show_in_menu' => 'ipt-publishing',
				'menu_icon'    => 'dashicons-' . $type[2],
				'has_archive'  => true,
				'rewrite'      => array( 'slug' => 'industry/' . substr( $key, 4 ) ),
				'supports'     => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'revisions' ),
				'taxonomies'   => array( 'post_tag' ),
			)
		);
	}
}
add_action( 'init', 'ipt_register_publications' );

function ipt_publishing_menu() {
	add_menu_page( __( 'Industry publishing', 'industrypress-toolkit' ), __( 'Industry', 'industrypress-toolkit' ), 'edit_posts', 'ipt-publishing', 'ipt_publication_dashboard', 'dashicons-media-document', 26 );
}
add_action( 'admin_menu', 'ipt_publishing_menu', 9 );

function ipt_publication_dashboard() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Industry publishing', 'industrypress-toolkit' ) . '</h1>';
	echo '<p>' . esc_html__( 'Add these archive links to your menus, or place the shortcodes inside a page.', 'industrypress-toolkit' ) . '</p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Manage', 'industrypress-toolkit' ) . '</th><th>' . esc_html__( 'Archive', 'industrypress-toolkit' ) . '</th><th>' . esc_html__( 'Shortcode', 'industrypress-toolkit' ) . '</th></tr></thead><tbody>';
	foreach ( ipt_publications() as $key => $type ) {
		printf( '<tr><td><a href="%s">%s</a></td><td><a href="%s">%s</a></td><td><code>[industry_list type="%s"]</code></td></tr>',
			esc_url( admin_url( 'edit.php?post_type=' . $key ) ), esc_html( $type[0] ), esc_url( get_post_type_archive_link( $key ) ),
			esc_html__( 'View archive', 'industrypress-toolkit' ), esc_attr( substr( $key, 4 ) )
		);
	}
	echo '</tbody></table><p><code>[industry_submit]</code> ' . esc_html__( 'Signed-in contributors can submit a press release for review.', 'industrypress-toolkit' ) . '</p>';
	echo '<p><code>[industry_newsletter]</code> ' . esc_html__( 'Use the hosted signup URL configured in Social Media.', 'industrypress-toolkit' ) . '</p></div>';
}

function ipt_add_publication_details() {
	add_meta_box( 'ipt-details', __( 'Publication details', 'industrypress-toolkit' ), 'ipt_details_form', array_keys( ipt_publications() ), 'side' );
	add_meta_box( 'ipt-sponsor', __( 'Sponsorship', 'industrypress-toolkit' ), 'ipt_details_form', 'post', 'side' );
}
add_action( 'add_meta_boxes', 'ipt_add_publication_details' );

function ipt_details_form( $post ) {
	wp_nonce_field( 'ipt_details_' . $post->ID, 'ipt_details_nonce' );
	if ( 'post' !== $post->post_type ) {
		$resource = in_array( $post->post_type, array( 'ipt_report', 'ipt_edition' ), true );
		?>
		<p><label><?php esc_html_e( 'Location, company or subtitle', 'industrypress-toolkit' ); ?>
			<input class="widefat" name="ipt_summary" value="<?php echo esc_attr( get_post_meta( $post->ID, '_ipt_summary', true ) ); ?>"></label></p>
		<p><label><?php echo $resource ? esc_html__( 'PDF or report URL', 'industrypress-toolkit' ) : esc_html__( 'Website or registration URL', 'industrypress-toolkit' ); ?>
			<input class="widefat" type="url" name="ipt_url" value="<?php echo esc_attr( get_post_meta( $post->ID, '_ipt_url', true ) ); ?>"></label></p>
		<?php if ( 'ipt_event' === $post->post_type ) : ?>
			<p><label><?php esc_html_e( 'Event date', 'industrypress-toolkit' ); ?>
				<input type="date" name="ipt_date" value="<?php echo esc_attr( get_post_meta( $post->ID, '_ipt_date', true ) ); ?>"></label></p>
		<?php endif; ?>
		<?php
	}
	?>
	<p><label><?php esc_html_e( 'Sponsor name (leave empty for editorial content)', 'industrypress-toolkit' ); ?>
		<input class="widefat" name="ipt_sponsor" value="<?php echo esc_attr( get_post_meta( $post->ID, '_ipt_sponsor', true ) ); ?>"></label></p>
	<?php
}

function ipt_save_details( $id ) {
	if ( ! isset( $_POST['ipt_details_nonce'] ) || ! is_string( $_POST['ipt_details_nonce'] ) ||
		! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['ipt_details_nonce'] ) ), 'ipt_details_' . $id ) ||
		! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) || wp_is_post_autosave( $id ) ) {
		return;
	}
	foreach ( array( 'summary', 'url', 'date', 'sponsor' ) as $key ) {
		$field = 'ipt_' . $key;
		if ( ! isset( $_POST[ $field ] ) || ! is_string( $_POST[ $field ] ) ) {
			continue;
		}
		$value = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
		if ( 'url' === $key ) {
			$value = esc_url_raw( $value, array( 'https', 'http' ) );
		}
		if ( 'date' === $key && $value ) {
			$date = DateTimeImmutable::createFromFormat( '!Y-m-d', $value );
			if ( ! $date || $date->format( 'Y-m-d' ) !== $value ) {
				continue;
			}
		}
		if ( '' === $value ) {
			delete_post_meta( $id, '_' . $field );
		} else {
			update_post_meta( $id, '_' . $field, wp_slash( $value ) );
		}
	}
}
add_action( 'save_post', 'ipt_save_details' );

function ipt_publication_intro( $content ) {
	if ( ! is_singular() || ! is_main_query() || ! in_the_loop() || post_password_required() || is_feed() ) {
		return $content;
	}
	$id = get_the_ID();
	$sponsor = get_post_meta( $id, '_ipt_sponsor', true );
	$intro = $sponsor ? '<p class="post-category ip-badge">' . esc_html__( 'Sponsored by', 'industrypress-toolkit' ) . ' ' . esc_html( $sponsor ) . '</p>' : '';
	if ( ! isset( ipt_publications()[ get_post_type() ] ) ) {
		return $intro . $content;
	}
	$date = get_post_meta( $id, '_ipt_date', true );
	$summary = get_post_meta( $id, '_ipt_summary', true );
	$url = get_post_meta( $id, '_ipt_url', true );
	if ( $date || $summary ) {
		$intro .= '<p><strong>' . esc_html( implode( ' · ', array_filter( array( $date, $summary ) ) ) ) . '</strong></p>';
	}
	if ( $url ) {
		$label = in_array( get_post_type(), array( 'ipt_edition', 'ipt_report' ), true ) ? __( 'Read publication', 'industrypress-toolkit' ) : __( 'Visit website', 'industrypress-toolkit' );
		$content .= sprintf( '<p><a class="ip-button" href="%s">%s</a></p>', esc_url( $url ), esc_html( $label ) );
	}
	return $intro . $content;
}
add_filter( 'the_content', 'ipt_publication_intro', 30 );

function ipt_publication_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'ipt_company' ) ) {
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'ipt_publication_query' );

function ipt_listing_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'type' => 'event', 'count' => 6 ), $atts );
	$key = 'ipt_' . sanitize_key( $atts['type'] );
	if ( ! isset( ipt_publications()[ $key ] ) ) {
		return '';
	}
	$args = array( 'post_type' => $key, 'numberposts' => max( 1, min( 24, absint( $atts['count'] ) ) ), 'has_password' => false );
	if ( 'ipt_company' === $key ) {
		$args['orderby'] = 'title';
		$args['order'] = 'ASC';
	}
	if ( 'ipt_event' === $key ) {
		$args['meta_key'] = '_ipt_date';
		$args['meta_value'] = current_time( 'Y-m-d' );
		$args['meta_compare'] = '>=';
		$args['orderby'] = 'meta_value';
		$args['order'] = 'ASC';
	}
	$html = '';
	foreach ( get_posts( $args ) as $entry ) {
		$date = get_post_meta( $entry->ID, '_ipt_date', true );
		$html .= sprintf( '<li>%s<a href="%s">%s</a></li>', $date ? esc_html( $date ) . ' · ' : '', esc_url( get_permalink( $entry ) ), esc_html( get_the_title( $entry ) ) );
	}
	return $html ? '<ul class="ipt-list">' . $html . '</ul>' : '<p>' . esc_html__( 'No listings available yet.', 'industrypress-toolkit' ) . '</p>';
}
add_shortcode( 'industry_list', 'ipt_listing_shortcode' );

function ipt_release_shortcode() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return esc_html__( 'Sign in with a contributor account to submit a press release.', 'industrypress-toolkit' );
	}
	if ( isset( $_GET['ipt_received'] ) ) {
		return esc_html__( 'Submitted for editorial review.', 'industrypress-toolkit' );
	}
	ob_start();
	?>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="ipt_release">
		<?php wp_nonce_field( 'ipt_release' ); ?>
		<p><label><?php esc_html_e( 'Headline', 'industrypress-toolkit' ); ?><input required maxlength="180" name="headline"></label></p>
		<p><label><?php esc_html_e( 'Release text', 'industrypress-toolkit' ); ?><textarea required rows="8" maxlength="20000" name="release"></textarea></label></p>
		<button class="ip-button"><?php esc_html_e( 'Submit for review', 'industrypress-toolkit' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'industry_submit', 'ipt_release_shortcode' );

function ipt_submit_release() {
	check_admin_referer( 'ipt_release' );
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Contributor access required.', 'industrypress-toolkit' ), '', array( 'response' => 403 ) );
	}
	$title = sanitize_text_field( wp_unslash( $_POST['headline'] ?? '' ) );
	$text = sanitize_textarea_field( wp_unslash( $_POST['release'] ?? '' ) );
	if ( ! $title || ! $text || strlen( $title ) > 720 || strlen( $text ) > 80000 ) {
		wp_die( esc_html__( 'Check the headline and release text.', 'industrypress-toolkit' ) );
	}
	$id = wp_insert_post( wp_slash( array(
		'post_type' => 'ipt_release',
		'post_status' => 'pending',
		'post_author' => get_current_user_id(),
		'post_title' => $title,
		'post_content' => str_replace( '[', '&#91;', $text ),
	) ), true );
	if ( is_wp_error( $id ) ) {
		wp_die( esc_html( $id->get_error_message() ) );
	}
	wp_safe_redirect( add_query_arg( 'ipt_received', '1', wp_get_referer() ?: home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_ipt_release', 'ipt_submit_release' );

function ipt_search_types( $types ) {
	return array_merge( $types, array_keys( ipt_publications() ) );
}
add_filter( 'industrypress_search_types', 'ipt_search_types' );

function ipt_refresh_archives() {
	if ( is_admin() && current_user_can( 'manage_options' ) && get_option( 'ipt_archive_version' ) !== INDUSTRYPRESS_TOOLKIT_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'ipt_archive_version', INDUSTRYPRESS_TOOLKIT_VERSION );
	}
}
add_action( 'wp_loaded', 'ipt_refresh_archives', 20 );
