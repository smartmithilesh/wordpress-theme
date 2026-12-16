<?php
/**
 * Single Post Settings schema and the per-post layout override.
 *
 * The per-post override is stored in two protected post meta keys registered
 * with register_post_meta(), editable by users who can edit the post, and
 * exposed to the block editor through a standard meta box.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Single Post Settings sections.
 *
 * @param array $sections Sections.
 * @return array
 */
function industrypress_single_settings_sections( $sections ) {
	$sections['single_layout'] = array(
		'title'       => __( 'Article layout', 'industrypress' ),
		'description' => __( 'Global defaults. Individual posts can override the layout and sidebar from the "IndustryPress layout" box in the editor.', 'industrypress' ),
		'page'        => 'single',
		'priority'    => 10,
		'fields'      => array(
			'article_layout'          => array(
				'type'       => 'radio_image',
				'label'      => __( 'Article layout', 'industrypress' ),
				'default'    => 'standard',
				'choices'    => industrypress_article_layout_choices(),
				'customizer' => true,
			),
			'single_content_width'    => array(
				'type'        => 'radio',
				'label'       => __( 'Content width', 'industrypress' ),
				'description' => __( 'Contained limits text lines to the main content width for readability.', 'industrypress' ),
				'default'     => 'contained',
				'choices'     => array(
					'contained' => __( 'Contained', 'industrypress' ),
					'full'      => __( 'Full width of the column', 'industrypress' ),
				),
			),
			'single_sidebar'          => array(
				'type'    => 'radio',
				'label'   => __( 'Sidebar position', 'industrypress' ),
				'default' => 'default',
				'choices' => industrypress_choices( 'sidebar_default' ),
			),
			'featured_image_position' => array(
				'type'        => 'radio',
				'label'       => __( 'Featured image position', 'industrypress' ),
				'description' => __( 'Not used by the Hero layout, which places the image behind the title.', 'industrypress' ),
				'default'     => 'below_title',
				'choices'     => array(
					'above_title' => __( 'Above the title', 'industrypress' ),
					'below_title' => __( 'Below the title', 'industrypress' ),
					'hidden'      => __( 'Hidden', 'industrypress' ),
				),
			),
		),
	);

	$sections['single_meta'] = array(
		'title'    => __( 'Article information', 'industrypress' ),
		'page'     => 'single',
		'priority' => 20,
		'fields'   => array(
			'single_meta'   => array(
				'type'    => 'multicheck',
				'label'   => __( 'Show in the article header', 'industrypress' ),
				'default' => array( 'category', 'author', 'date', 'modified', 'reading_time' ),
				'choices' => array(
					'category'     => __( 'Category', 'industrypress' ),
					'author'       => __( 'Author information', 'industrypress' ),
					'avatar'       => __( 'Author avatar', 'industrypress' ),
					'date'         => __( 'Published date', 'industrypress' ),
					'modified'     => __( 'Modified date (when updated)', 'industrypress' ),
					'reading_time' => __( 'Reading time', 'industrypress' ),
					'comments'     => __( 'Comment count', 'industrypress' ),
				),
			),
			'reading_speed' => array(
				'type'        => 'number',
				'label'       => __( 'Reading speed', 'industrypress' ),
				'description' => __( 'Used to estimate reading time.', 'industrypress' ),
				'default'     => 220,
				'min'         => 100,
				'max'         => 400,
				'unit'        => __( 'words per minute', 'industrypress' ),
			),
		),
	);

	$sections['single_after'] = array(
		'title'    => __( 'After the article', 'industrypress' ),
		'page'     => 'single',
		'priority' => 30,
		'fields'   => array(
			'single_tags'     => array(
				'type'    => 'checkbox',
				'label'   => __( 'Tags', 'industrypress' ),
				'default' => true,
			),
			'author_bio'      => array(
				'type'        => 'checkbox',
				'label'       => __( 'Author biography', 'industrypress' ),
				'description' => __( 'Shown when the author has filled in Biographical Info in their profile.', 'industrypress' ),
				'default'     => true,
			),
			'post_navigation' => array(
				'type'    => 'checkbox',
				'label'   => __( 'Previous / next articles', 'industrypress' ),
				'default' => true,
			),
			'related_posts'   => array(
				'type'        => 'checkbox',
				'label'       => __( 'Related posts', 'industrypress' ),
				'description' => __( 'Runs one extra database query per article.', 'industrypress' ),
				'default'     => true,
			),
			'related_by'      => array(
				'type'    => 'radio',
				'label'   => __( 'Related posts match by', 'industrypress' ),
				'default' => 'category',
				'choices' => array(
					'category' => __( 'Category', 'industrypress' ),
					'tag'      => __( 'Tags', 'industrypress' ),
				),
				'show_if' => array( 'related_posts', true ),
			),
			'related_count'   => array(
				'type'    => 'number',
				'label'   => __( 'Number of related posts', 'industrypress' ),
				'default' => 3,
				'min'     => 1,
				'max'     => 12,
				'show_if' => array( 'related_posts', true ),
			),
			'single_comments' => array(
				'type'        => 'checkbox',
				'label'       => __( 'Comments', 'industrypress' ),
				'description' => __( 'Show the comments area when comments are open or exist. Discussion settings still control whether comments are accepted.', 'industrypress' ),
				'default'     => true,
			),
		),
	);

	$sections['single_compat'] = array(
		'title'    => __( 'Compatibility', 'industrypress' ),
		'page'     => 'single',
		'priority' => 40,
		'fields'   => array(
			'heading_anchors'   => array(
				'type'        => 'checkbox',
				'label'       => __( 'Table of contents compatibility', 'industrypress' ),
				'description' => __( 'Give article headings (H2–H4) an anchor ID when they have none, so table-of-contents blocks and plugins can link to them. Headings also leave room for the sticky header when jumped to.', 'industrypress' ),
				'default'     => true,
			),
			'single_share_note' => array(
				'type'        => 'info',
				'label'       => __( 'Social sharing', 'industrypress' ),
				'description' => __( 'Share buttons are provided by the optional IndustryPress Toolkit plugin, because the WordPress.org theme guidelines treat them as plugin functionality. When the plugin is active its sharing options appear under Social Media.', 'industrypress' ),
				'link'        => array( 'social', __( 'Open Social Media settings', 'industrypress' ) ),
			),
		),
	);

	return $sections;
}
add_filter( 'industrypress_settings_sections', 'industrypress_single_settings_sections' );

/**
 * Article layout choices.
 *
 * @return array
 */
function industrypress_article_layout_choices() {
	return array(
		'standard' => __( 'Standard', 'industrypress' ),
		'centered' => __( 'Centered header', 'industrypress' ),
		'hero'     => __( 'Hero image', 'industrypress' ),
	);
}

/**
 * Register the per-post layout override meta.
 */
function industrypress_register_post_layout_meta() {
	$layouts  = array_merge( array( 'default' ), array_keys( industrypress_article_layout_choices() ) );
	$sidebars = array_keys( industrypress_choices( 'sidebar_default' ) );

	register_post_meta(
		'post',
		'_industrypress_layout',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => 'default',
			'show_in_rest'      => true,
			'sanitize_callback' => static function ( $value ) use ( $layouts ) {
				return in_array( $value, $layouts, true ) ? $value : 'default';
			},
			'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);

	register_post_meta(
		'post',
		'_industrypress_sidebar',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => 'default',
			'show_in_rest'      => true,
			'sanitize_callback' => static function ( $value ) use ( $sidebars ) {
				return in_array( $value, $sidebars, true ) ? $value : 'default';
			},
			'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'industrypress_register_post_layout_meta' );

/**
 * Add the layout override meta box to posts.
 */
function industrypress_add_layout_meta_box() {
	add_meta_box(
		'industrypress-layout',
		__( 'IndustryPress layout', 'industrypress' ),
		'industrypress_render_layout_meta_box',
		'post',
		'side',
		'low'
	);
}
add_action( 'add_meta_boxes', 'industrypress_add_layout_meta_box' );

/**
 * Render the layout override meta box.
 *
 * @param WP_Post $post Current post.
 */
function industrypress_render_layout_meta_box( $post ) {
	$layout  = get_post_meta( $post->ID, '_industrypress_layout', true );
	$sidebar = get_post_meta( $post->ID, '_industrypress_sidebar', true );
	wp_nonce_field( 'industrypress_layout_meta', 'industrypress_layout_meta_nonce' );
	?>
	<p>
		<label for="industrypress-post-layout"><strong><?php esc_html_e( 'Article layout', 'industrypress' ); ?></strong></label><br>
		<select id="industrypress-post-layout" name="industrypress_layout" class="widefat">
			<option value="default" <?php selected( $layout, 'default' ); ?>><?php esc_html_e( 'Use theme setting', 'industrypress' ); ?></option>
			<?php foreach ( industrypress_article_layout_choices() as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $layout, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="industrypress-post-sidebar"><strong><?php esc_html_e( 'Sidebar', 'industrypress' ); ?></strong></label><br>
		<select id="industrypress-post-sidebar" name="industrypress_sidebar" class="widefat">
			<?php foreach ( industrypress_choices( 'sidebar_default' ) as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $sidebar, $value ); ?>><?php echo esc_html( 'default' === $value ? __( 'Use theme setting', 'industrypress' ) : $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

/**
 * Save the layout override meta box.
 *
 * @param int $post_id Post ID.
 */
function industrypress_save_layout_meta_box( $post_id ) {
	if ( ! isset( $_POST['industrypress_layout_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['industrypress_layout_meta_nonce'] ) ), 'industrypress_layout_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	// Values are validated by the sanitize callbacks registered with the meta.
	if ( isset( $_POST['industrypress_layout'] ) ) {
		update_post_meta( $post_id, '_industrypress_layout', sanitize_key( wp_unslash( $_POST['industrypress_layout'] ) ) );
	}
	if ( isset( $_POST['industrypress_sidebar'] ) ) {
		update_post_meta( $post_id, '_industrypress_sidebar', sanitize_key( wp_unslash( $_POST['industrypress_sidebar'] ) ) );
	}
}
add_action( 'save_post_post', 'industrypress_save_layout_meta_box' );
