<?php
/** Publication layout and reader controls. */
defined( 'ABSPATH' ) || exit;

function industrypress_publication_controls( $sections ) {
	$toggle = static function ( $label ) {
		return array( 'type' => 'checkbox', 'label' => $label, 'default' => false );
	};
	$number = static function ( $label, $default, $min, $max ) {
		return array( 'type' => 'number', 'label' => $label, 'default' => $default, 'min' => $min, 'max' => $max, 'unit' => 'px' );
	};
	$sections['edition_navigation'] = array(
		'page' => 'header',
		'title' => __( 'Edition navigation', 'industrypress' ),
		'priority' => 85,
		'fields' => array(
			'wide_previews' => $toggle( __( 'Full-width category previews', 'industrypress' ) ),
			'reader_theme' => $toggle( __( 'Let readers toggle light and dark modes', 'industrypress' ) ),
			'topic_strip' => $toggle( __( 'Show recent topics from the most discussed posts this month', 'industrypress' ) ),
			'ticker_speed' => array(
				'type' => 'select',
				'label' => __( 'Headline ticker speed', 'industrypress' ),
				'default' => 'normal',
				'choices' => array(
					'still' => __( 'No motion', 'industrypress' ),
					'slow' => __( 'Slow', 'industrypress' ),
					'normal' => __( 'Normal', 'industrypress' ),
					'fast' => __( 'Fast', 'industrypress' ),
				),
			),
		),
	);
	$sections['publication_design'] = array(
		'page' => 'general',
		'title' => __( 'Publication design', 'industrypress' ),
		'priority' => 85,
		'fields' => array(
			'publication_type' => array(
				'type' => 'select',
				'label' => __( 'Typography preset', 'industrypress' ),
				'description' => __( 'Select Custom to use your individual Typography settings again.', 'industrypress' ),
				'default' => 'custom',
				'choices' => array(
					'custom' => __( 'Custom', 'industrypress' ),
					'editorial' => __( 'Editorial serif', 'industrypress' ),
					'modern' => __( 'Modern sans serif', 'industrypress' ),
					'journal' => __( 'Print journal', 'industrypress' ),
				),
			),
			'mobile_gutter' => $number( __( 'Mobile page gutter', 'industrypress' ), 16, 8, 40 ),
			'tablet_gutter' => $number( __( 'Tablet page gutter', 'industrypress' ), 24, 8, 64 ),
			'card_padding' => $number( __( 'Card text inset', 'industrypress' ), 0, 0, 36 ),
			'button_padding' => $number( __( 'Button horizontal padding', 'industrypress' ), 18, 6, 48 ),
			'site_crumbs' => $toggle( __( 'Show breadcrumb navigation on articles and category pages', 'industrypress' ) ),
		),
	);
	$sections['edition_reading'] = array(
		'page' => 'single',
		'title' => __( 'Reader tools', 'industrypress' ),
		'priority' => 80,
		'fields' => array(
			'reader_controls' => $toggle( __( 'Text size and print buttons', 'industrypress' ) ),
			'reader_contents' => $toggle( __( 'Table of contents for articles with two or more subheadings', 'industrypress' ) ),
			'reader_related' => $toggle( __( 'Related article after the second paragraph', 'industrypress' ) ),
			'reader_adjacent' => $toggle( __( 'Include thumbnails on previous and next links', 'industrypress' ) ),
		),
	);
	$sections['category_filter'] = array(
		'page' => 'archive',
		'title' => __( 'Category browsing', 'industrypress' ),
		'priority' => 80,
		'fields' => array(
			'archive_filter' => $toggle( __( 'Filter and sort category posts without reloading', 'industrypress' ) ),
		),
	);
	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_publication_controls' );

/** Overlay unsaved options for the lifetime of an authenticated iframe request. */
function industrypress_preview_request() {
	if ( is_admin() || ! isset( $_POST['ip_preview_nonce'], $_POST[ INDUSTRYPRESS_OPTION ] ) ||
		! is_string( $_POST['ip_preview_nonce'] ) || ! current_user_can( 'edit_theme_options' ) ||
		! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['ip_preview_nonce'] ) ), 'industrypress_preview' ) ) {
		return;
	}
	$input = wp_unslash( $_POST[ INDUSTRYPRESS_OPTION ] );
	if ( ! is_array( $input ) || empty( $input['_sections'] ) ) {
		return;
	}
	// The same validator as options.php reports invalid fields with add_settings_error().
	if ( ! function_exists( 'add_settings_error' ) ) {
		require_once ABSPATH . 'wp-admin/includes/template.php';
	}
	$preview = industrypress_sanitize_option_input( $input );
	add_filter(
		'pre_option_' . INDUSTRYPRESS_OPTION,
		static function () use ( $preview ) {
			return $preview;
		}
	);
	add_filter( 'show_admin_bar', '__return_false' );
	nocache_headers();
}
add_action( 'wp_loaded', 'industrypress_preview_request' );

function industrypress_preview_button( $page ) {
	$url = home_url( '/' );
	if ( 'single' === $page ) {
		$stories = get_posts( array( 'numberposts' => 1, 'has_password' => false ) );
		if ( $stories ) {
			$url = get_permalink( $stories[0] );
		}
	} elseif ( 'archive' === $page ) {
		$terms = get_categories( array( 'number' => 1, 'orderby' => 'count', 'order' => 'DESC' ) );
		if ( $terms ) {
			$url = get_category_link( $terms[0] );
		}
	} elseif ( 'blog' === $page && get_option( 'page_for_posts' ) ) {
		$url = get_permalink( get_option( 'page_for_posts' ) );
	}
	?>
	<button type="button" class="button" data-ip-preview="<?php echo esc_url( $url ); ?>" data-token="<?php echo esc_attr( wp_create_nonce( 'industrypress_preview' ) ); ?>"><?php esc_html_e( 'Preview changes', 'industrypress' ); ?></button>
	<dialog class="ip-preview-dialog" aria-label="<?php esc_attr_e( 'Preview changes', 'industrypress' ); ?>">
		<div class="ip-device-bar">
			<button type="button" class="button" data-size="100%"><?php esc_html_e( 'Desktop', 'industrypress' ); ?></button>
			<button type="button" class="button" data-size="820px"><?php esc_html_e( 'Tablet', 'industrypress' ); ?></button>
			<button type="button" class="button" data-size="390px"><?php esc_html_e( 'Mobile', 'industrypress' ); ?></button>
			<button type="button" class="button" data-close><?php esc_html_e( 'Close preview', 'industrypress' ); ?></button>
		</div>
		<iframe title="<?php esc_attr_e( 'Site preview', 'industrypress' ); ?>" name="ip_site_preview"></iframe>
	</dialog>
	<?php
}
