<?php
/**
 * Archive Settings schema and the category image term meta.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Archive Settings sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_archive_settings_sections( $sections ) {
	$sections['archive_header'] = array(
		'title'       => __( 'Archive header', 'industrypress' ),
		'description' => __( 'Applies to category, tag, author and date archives and to search results.', 'industrypress' ),
		'page'        => 'archive',
		'priority'    => 10,
		'fields'      => array(
			'archive_show_title'       => array(
				'type'    => 'checkbox',
				'label'   => __( 'Archive title', 'industrypress' ),
				'default' => true,
			),
			'archive_title_prefix'     => array(
				'type'        => 'checkbox',
				'label'       => __( 'Title prefix', 'industrypress' ),
				'description' => __( 'Keep prefixes such as "Category:" and "Tag:" in archive titles.', 'industrypress' ),
				'default'     => false,
				'show_if'     => array( 'archive_show_title', true ),
			),
			'archive_show_description' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Archive description', 'industrypress' ),
				'description' => __( 'Category and tag descriptions, and the author biography on author archives.', 'industrypress' ),
				'default'     => true,
			),
			'archive_category_image'   => array(
				'type'        => 'checkbox',
				'label'       => __( 'Featured category image', 'industrypress' ),
				'description' => __( 'Show the image set on each category under Posts › Categories.', 'industrypress' ),
				'default'     => true,
			),
		),
	);

	$sections['archive_listing'] = array(
		'title'    => __( 'Archive listing', 'industrypress' ),
		'page'     => 'archive',
		'priority' => 20,
		'fields'   => array(
			'archive_layout'         => array(
				'type'       => 'radio_image',
				'label'      => __( 'Grid or list layout', 'industrypress' ),
				'default'    => 'grid',
				'choices'    => industrypress_listing_layout_choices(),
				'customizer' => true,
			),
			'archive_card_style'     => array(
				'type'    => 'select',
				'label'   => __( 'Card style', 'industrypress' ),
				'default' => 'default',
				'choices' => industrypress_card_style_choices_with_default(),
				'show_if' => array( 'archive_layout', array( 'grid', 'featured_grid' ) ),
			),
			'archive_columns'        => array(
				'type'    => 'select',
				'label'   => __( 'Number of columns', 'industrypress' ),
				'default' => '2',
				'choices' => industrypress_column_choices_with_default(),
				'show_if' => array( 'archive_layout', array( 'grid', 'featured_grid' ) ),
			),
			'archive_sidebar'        => array(
				'type'    => 'radio',
				'label'   => __( 'Sidebar', 'industrypress' ),
				'default' => 'default',
				'choices' => industrypress_choices( 'sidebar_default' ),
			),
			'archive_posts_per_page' => array(
				'type'        => 'number',
				'label'       => __( 'Posts per page', 'industrypress' ),
				'description' => __( '0 uses "Blog pages show at most" from Settings › Reading.', 'industrypress' ),
				'default'     => 0,
				'min'         => 0,
				'max'         => 50,
			),
			'archive_pagination'     => array(
				'type'    => 'radio',
				'label'   => __( 'Pagination', 'industrypress' ),
				'default' => 'numbered',
				'choices' => industrypress_choices( 'pagination' ),
			),
			'archive_meta'           => array(
				'type'    => 'multicheck',
				'label'   => __( 'Post metadata', 'industrypress' ),
				'default' => array( 'image', 'category', 'date', 'excerpt' ),
				'choices' => industrypress_choices( 'meta' ),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_archive_settings_sections' );

/**
 * Register the category image term meta.
 */
function industrypress_register_category_image_meta() {
	register_term_meta(
		'category',
		'industrypress_image',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => static function ( $allowed, $meta_key, $term_id ) {
				return current_user_can( 'edit_term', $term_id );
			},
		)
	);
}
add_action( 'init', 'industrypress_register_category_image_meta' );

/**
 * Category image field on the "Add category" form.
 */
function industrypress_category_image_add_field() {
	?>
	<div class="form-field term-industrypress-image-wrap">
		<label for="industrypress-term-image"><?php esc_html_e( 'Category image', 'industrypress' ); ?></label>
		<?php industrypress_render_term_image_control( 0 ); ?>
		<p><?php esc_html_e( 'Shown at the top of the category archive when enabled in IndustryPress › Archive Settings.', 'industrypress' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'industrypress_category_image_add_field' );

/**
 * Category image field on the "Edit category" form.
 *
 * @param WP_Term $term Term being edited.
 */
function industrypress_category_image_edit_field( $term ) {
	?>
	<tr class="form-field term-industrypress-image-wrap">
		<th scope="row"><label for="industrypress-term-image"><?php esc_html_e( 'Category image', 'industrypress' ); ?></label></th>
		<td>
			<?php industrypress_render_term_image_control( absint( get_term_meta( $term->term_id, 'industrypress_image', true ) ) ); ?>
			<p class="description"><?php esc_html_e( 'Shown at the top of the category archive when enabled in IndustryPress › Archive Settings.', 'industrypress' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'industrypress_category_image_edit_field' );

/**
 * Media picker used by the category image field.
 *
 * @param int $image_id Attachment ID.
 */
function industrypress_render_term_image_control( $image_id ) {
	wp_nonce_field( 'industrypress_term_image', 'industrypress_term_image_nonce' );
	industrypress_render_media_control( 'industrypress_image', 'industrypress-term-image', $image_id );
}

/**
 * Save the category image.
 *
 * @param int $term_id Term ID.
 */
function industrypress_save_category_image( $term_id ) {
	if ( ! isset( $_POST['industrypress_term_image_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['industrypress_term_image_nonce'] ) ), 'industrypress_term_image' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_term', $term_id ) || ! isset( $_POST['industrypress_image'] ) ) {
		return;
	}
	if ( isset( $_POST['industrypress_accent'] ) && is_string( $_POST['industrypress_accent'] ) ) {
		$accent = sanitize_hex_color( wp_unslash( $_POST['industrypress_accent'] ) );
		if ( $accent ) {
			update_term_meta( $term_id, 'industrypress_accent', $accent );
		} elseif ( '' === $accent ) {
			delete_term_meta( $term_id, 'industrypress_accent' );
		}
	}
	$image_id = absint( wp_unslash( $_POST['industrypress_image'] ) );
	if ( $image_id && wp_attachment_is_image( $image_id ) ) {
		update_term_meta( $term_id, 'industrypress_image', $image_id );
	} else {
		delete_term_meta( $term_id, 'industrypress_image' );
	}
}
add_action( 'created_category', 'industrypress_save_category_image' );
add_action( 'edited_category', 'industrypress_save_category_image' );

function industrypress_term_accent( $term ) {
	$edit = $term instanceof WP_Term;
	$value = $edit ? sanitize_hex_color( get_term_meta( $term->term_id, 'industrypress_accent', true ) ) : '';
	echo $edit ? '<tr class="form-field"><th>' : '<div class="form-field">';
	echo '<label for="industrypress-accent">' . esc_html__( 'Category accent', 'industrypress' ) . '</label>';
	echo $edit ? '</th><td>' : '';
	printf( '<input id="industrypress-accent" name="industrypress_accent" type="text" class="ip-color-input" placeholder="#1264ab" value="%s">', esc_attr( $value ) );
	echo $edit ? '</td></tr>' : '</div>';
}
add_action( 'category_add_form_fields', 'industrypress_term_accent' );
add_action( 'category_edit_form_fields', 'industrypress_term_accent' );
