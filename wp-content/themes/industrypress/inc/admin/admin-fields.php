<?php
/**
 * Dashboard field renderers.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the forms for a settings page.
 *
 * Sections stored in the same option share one form; each form posts the
 * list of its sections in `_sections` so only those fields change on save.
 *
 * @param string $page Page slug.
 */
function industrypress_render_settings_forms( $page ) {
	$sections = industrypress_get_page_sections( $page );
	$by_form  = array();

	foreach ( $sections as $id => $section ) {
		$by_form[ $section['option'] ][ $id ] = $section;
	}

	foreach ( $by_form as $option => $form_sections ) {
		$values    = industrypress_get_settings( $option );
		$group     = INDUSTRYPRESS_OPTION === $option ? 'industrypress_settings' : $option . '_group';
		$form_id   = 'ip-form-' . sanitize_html_class( $option );
		$reset_ids = implode( ',', array_keys( $form_sections ) );
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" class="ip-settings-form" id="<?php echo esc_attr( $form_id ); ?>" data-ip-settings-form>
			<?php settings_fields( $group ); ?>
			<input type="hidden" name="<?php echo esc_attr( $option ); ?>[_sections]" value="<?php echo esc_attr( $reset_ids ); ?>">

			<?php foreach ( $form_sections as $section_id => $section ) : ?>
				<section class="ip-panel" id="ip-section-<?php echo esc_attr( $section_id ); ?>">
					<div class="ip-panel-head">
						<h2><?php echo esc_html( $section['title'] ); ?></h2>
						<?php if ( $section['description'] ) : ?>
							<p><?php echo esc_html( $section['description'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="ip-panel-body ip-fields">
						<?php
						foreach ( $section['fields'] as $key => $field ) {
							industrypress_render_field_row( $option, $key, $field, isset( $values[ $key ] ) ? $values[ $key ] : $field['default'] );
						}
						?>
					</div>
				</section>
			<?php endforeach; ?>

			<div class="ip-savebar" data-ip-savebar>
				<?php
				if ( INDUSTRYPRESS_OPTION === $option ) {
					industrypress_preview_button( $page );
				}
				?>
				<span class="ip-savebar-status" data-ip-dirty-status aria-live="polite"></span>
				<button type="submit" form="ip-reset-<?php echo esc_attr( $form_id ); ?>" class="button ip-button-quiet" data-ip-confirm="<?php esc_attr_e( 'Reset every setting on this page to its default value?', 'industrypress' ); ?>"><?php esc_html_e( 'Reset section', 'industrypress' ); ?></button>
				<?php submit_button( __( 'Save settings', 'industrypress' ), 'primary', 'submit', false, array( 'id' => 'ip-submit-' . sanitize_html_class( $option ) ) ); ?>
			</div>
		</form>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="ip-reset-<?php echo esc_attr( $form_id ); ?>" hidden>
			<?php wp_nonce_field( 'industrypress_reset_sections' ); ?>
			<input type="hidden" name="action" value="industrypress_reset_sections">
			<input type="hidden" name="ip_page" value="<?php echo esc_attr( $page ); ?>">
			<input type="hidden" name="ip_sections" value="<?php echo esc_attr( $reset_ids ); ?>">
		</form>
		<?php
	}

	if ( 'colors' === $page ) {
		// Target of the preset buttons, which sit inside the settings form but
		// submit this separate form through their `form` attribute.
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="ip-preset-form" hidden>
			<?php wp_nonce_field( 'industrypress_apply_preset', 'ip_preset_nonce' ); ?>
			<input type="hidden" name="action" value="industrypress_apply_preset">
		</form>
		<?php
	}
}

/**
 * Render one field row: label, description, control and reset button.
 *
 * @param string $option Option name.
 * @param string $key    Field key.
 * @param array  $field  Field definition.
 * @param mixed  $value  Current value.
 */
function industrypress_render_field_row( $option, $key, $field, $value ) {
	$type    = $field['type'];
	$name    = $option . '[' . $key . ']';
	$id      = 'ip-' . $key;
	$wide    = in_array( $type, array( 'header_builder', 'homepage_builder', 'typography', 'color_presets' ), true );
	$has_val = ! in_array( $type, array( 'info', 'color_presets', 'header_builder', 'homepage_builder' ), true );
	$show_if = '';
	$classes = array( 'ip-field', 'ip-field-' . $type );

	if ( $wide ) {
		$classes[] = 'ip-field-wide';
	}
	if ( ! empty( $field['show_if'] ) ) {
		$show_if = wp_json_encode(
			array(
				'name'   => $option . '[' . $field['show_if'][0] . ']',
				'values' => array_values( (array) $field['show_if'][1] ),
			)
		);
	}

	$is_group = in_array( $type, array( 'radio', 'radio_image', 'multicheck', 'typography' ), true );
	?>
	<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" id="ip-field-<?php echo esc_attr( $key ); ?>"
		<?php if ( $has_val ) : ?>
			data-ip-field="<?php echo esc_attr( $key ); ?>" data-type="<?php echo esc_attr( $type ); ?>" data-default="<?php echo esc_attr( wp_json_encode( $field['default'] ) ); ?>"
		<?php endif; ?>
		<?php if ( $show_if ) : ?>
			data-show-if="<?php echo esc_attr( $show_if ); ?>"
		<?php endif; ?>
		>
		<?php if ( ! $wide || 'typography' === $type ) : ?>
			<div class="ip-field-label">
				<?php if ( $is_group || 'info' === $type ) : ?>
					<span class="ip-label" id="<?php echo esc_attr( $id ); ?>-label"><?php echo esc_html( $field['label'] ); ?></span>
				<?php else : ?>
					<label class="ip-label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
				<?php endif; ?>
				<?php if ( $field['description'] ) : ?>
					<p class="ip-description" id="<?php echo esc_attr( $id ); ?>-desc"><?php echo esc_html( $field['description'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="ip-field-control">
			<?php industrypress_render_control( $name, $id, $key, $field, $value ); ?>
		</div>
		<?php if ( $has_val ) : ?>
			<button type="button" class="ip-reset-field" data-ip-reset-field title="<?php esc_attr_e( 'Reset to default', 'industrypress' ); ?>">
				<span class="dashicons dashicons-image-rotate" aria-hidden="true"></span>
				<span class="screen-reader-text">
					<?php
					/* translators: %s: setting label. */
					echo esc_html( sprintf( __( 'Reset %s to its default value', 'industrypress' ), $field['label'] ) );
					?>
				</span>
			</button>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render a control by field type.
 *
 * @param string $name  Input name.
 * @param string $id    Input id.
 * @param string $key   Field key.
 * @param array  $field Field definition.
 * @param mixed  $value Current value.
 */
function industrypress_render_control( $name, $id, $key, $field, $value ) {
	$described = $field['description'] ? ' aria-describedby="' . esc_attr( $id . '-desc' ) . '"' : '';

	switch ( $field['type'] ) {
		case 'checkbox':
			?>
			<label class="ip-toggle">
				<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( (bool) $value ); ?><?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
				<span aria-hidden="true"></span>
			</label>
			<?php
			break;

		case 'select':
		case 'category':
		case 'font':
			$choices = 'font' === $field['type'] ? industrypress_get_font_choices() : ( isset( $field['choices'] ) ? $field['choices'] : array() );
			if ( 'category' === $field['type'] ) {
				$choices = array( 0 => __( 'None', 'industrypress' ) );
				foreach ( get_categories( array( 'hide_empty' => false ) ) as $category ) {
					$choices[ $category->term_id ] = $category->name;
				}
			}
			?>
			<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
				<?php foreach ( $choices as $choice => $label ) : ?>
					<option value="<?php echo esc_attr( $choice ); ?>" <?php selected( (string) $value, (string) $choice ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<?php
			break;

		case 'radio':
		case 'radio_image':
			$visual = 'radio_image' === $field['type'];
			?>
			<div class="ip-choices<?php echo $visual ? ' ip-choices-visual' : ''; ?>" role="radiogroup" aria-labelledby="<?php echo esc_attr( $id ); ?>-label">
				<?php foreach ( $field['choices'] as $choice => $label ) : ?>
					<label class="ip-choice">
						<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $choice ); ?>" <?php checked( (string) $value, (string) $choice ); ?>>
						<?php if ( $visual ) : ?>
							<span class="ip-thumb ip-thumb-<?php echo esc_attr( $key ); ?> ip-thumb-<?php echo esc_attr( $key . '-' . $choice ); ?>" aria-hidden="true"><?php industrypress_render_choice_thumbnail( $key, $choice ); ?></span>
						<?php endif; ?>
						<span class="ip-choice-label"><?php echo esc_html( $label ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
			<?php
			break;

		case 'multicheck':
			$value = (array) $value;
			?>
			<div class="ip-checks" role="group" aria-labelledby="<?php echo esc_attr( $id ); ?>-label">
				<?php foreach ( $field['choices'] as $choice => $label ) : ?>
					<label class="ip-check"><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( $choice ); ?>" <?php checked( in_array( (string) $choice, $value, true ) ); ?>> <?php echo esc_html( $label ); ?></label>
				<?php endforeach; ?>
			</div>
			<?php
			break;

		case 'color':
			?>
			<input type="text" class="ip-color-input" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" data-default-color="<?php echo esc_attr( $field['default'] ); ?>"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
			<?php
			break;

		case 'number':
			?>
			<span class="ip-number">
				<input type="number" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>"
					<?php echo isset( $field['min'] ) ? ' min="' . esc_attr( $field['min'] ) . '"' : ''; ?>
					<?php echo isset( $field['max'] ) ? ' max="' . esc_attr( $field['max'] ) . '"' : ''; ?>
					step="<?php echo esc_attr( isset( $field['step'] ) ? $field['step'] : 1 ); ?>"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
				<?php if ( ! empty( $field['unit'] ) ) : ?>
					<span class="ip-unit"><?php echo esc_html( $field['unit'] ); ?></span>
				<?php endif; ?>
			</span>
			<?php
			break;

		case 'textarea':
		case 'html':
		case 'code':
			?>
			<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="<?php echo 'textarea' === $field['type'] ? 4 : 6; ?>" class="<?php echo 'textarea' === $field['type'] ? '' : 'code'; ?>" spellcheck="<?php echo 'code' === $field['type'] ? 'false' : 'true'; ?>"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>><?php echo esc_textarea( $value ); ?></textarea>
			<?php
			break;

		case 'url':
			?>
			<input type="url" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text" placeholder="https://"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
			<?php
			break;

		case 'media':
			industrypress_render_media_control( $name, $id, absint( $value ) );
			break;

		case 'typography':
			industrypress_render_typography_control( $name, $id, $value, $field['default'] );
			break;

		case 'header_builder':
			industrypress_render_header_builder_field( $name, $value, $field );
			break;

		case 'homepage_builder':
			industrypress_render_homepage_builder_field( $name, $value );
			break;

		case 'color_presets':
			industrypress_render_color_presets_control();
			break;

		case 'info':
			if ( ! empty( $field['link'] ) ) {
				printf(
					'<a class="button" href="%1$s">%2$s</a>',
					esc_url( industrypress_admin_url( $field['link'][0] ) ),
					esc_html( $field['link'][1] )
				);
			}
			break;

		case 'text':
		default:
			?>
			<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" class="regular-text"<?php echo $described; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
			<?php
			break;
	}
}

/**
 * Media picker control.
 *
 * @param string $name     Input name.
 * @param string $id       Input id.
 * @param int    $image_id Attachment ID.
 */
function industrypress_render_media_control( $name, $id, $image_id ) {
	$preview = $image_id ? wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'alt' => '' ) ) : '';
	?>
	<div class="ip-media" data-ip-media>
		<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $image_id ? $image_id : '' ); ?>" data-ip-media-input>
		<div class="ip-media-preview" data-ip-media-preview><?php echo wp_kses_post( $preview ); ?></div>
		<button type="button" class="button" data-ip-media-select data-title="<?php esc_attr_e( 'Select image', 'industrypress' ); ?>"><?php esc_html_e( 'Select image', 'industrypress' ); ?></button>
		<button type="button" class="button-link ip-media-remove" data-ip-media-remove<?php echo $image_id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove', 'industrypress' ); ?></button>
	</div>
	<?php
}

/**
 * Typography group control.
 *
 * @param string $name    Base input name.
 * @param string $id      Base id.
 * @param array  $value   Current value.
 * @param array  $default Default value.
 */
function industrypress_render_typography_control( $name, $id, $value, $default ) {
	$value = wp_parse_args( (array) $value, $default );
	$parts = array(
		'family'         => __( 'Font family', 'industrypress' ),
		'size'           => __( 'Size (desktop)', 'industrypress' ),
		'size_tablet'    => __( 'Size (tablet)', 'industrypress' ),
		'size_mobile'    => __( 'Size (mobile)', 'industrypress' ),
		'weight'         => __( 'Font weight', 'industrypress' ),
		'line_height'    => __( 'Line height', 'industrypress' ),
		'letter_spacing' => __( 'Letter spacing (em)', 'industrypress' ),
		'transform'      => __( 'Text transform', 'industrypress' ),
	);
	?>
	<div class="ip-typography" role="group" aria-labelledby="<?php echo esc_attr( $id ); ?>-label">
		<?php foreach ( $parts as $part => $label ) : ?>
			<?php $part_id = $id . '-' . str_replace( '_', '-', $part ); ?>
			<p class="ip-typography-part ip-typography-<?php echo esc_attr( $part ); ?>">
				<label for="<?php echo esc_attr( $part_id ); ?>"><?php echo esc_html( $label ); ?></label>
				<?php if ( 'family' === $part || 'weight' === $part || 'transform' === $part ) : ?>
					<?php
					if ( 'family' === $part ) {
						$choices = industrypress_get_font_choices();
					} elseif ( 'weight' === $part ) {
						$choices = industrypress_font_weight_choices();
					} else {
						$choices = industrypress_text_transform_choices();
					}
					?>
					<select id="<?php echo esc_attr( $part_id ); ?>" name="<?php echo esc_attr( $name . '[' . $part . ']' ); ?>" data-part="<?php echo esc_attr( $part ); ?>">
						<?php foreach ( $choices as $choice => $choice_label ) : ?>
							<option value="<?php echo esc_attr( $choice ); ?>"<?php echo 'family' === $part ? ' data-stack="' . esc_attr( industrypress_font_stack( $choice ) ) . '"' : ''; ?> <?php selected( (string) $value[ $part ], (string) $choice ); ?>><?php echo esc_html( $choice_label ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<?php
					$limits = array(
						'size'           => array( 8, 120, 0.5 ),
						'size_tablet'    => array( 8, 120, 0.5 ),
						'size_mobile'    => array( 8, 120, 0.5 ),
						'line_height'    => array( 0.8, 3, 0.05 ),
						'letter_spacing' => array( -0.2, 0.5, 0.005 ),
					);
					$limit  = $limits[ $part ];
					?>
					<input type="number" id="<?php echo esc_attr( $part_id ); ?>" name="<?php echo esc_attr( $name . '[' . $part . ']' ); ?>" value="<?php echo esc_attr( $value[ $part ] ); ?>" min="<?php echo esc_attr( $limit[0] ); ?>" max="<?php echo esc_attr( $limit[1] ); ?>" step="<?php echo esc_attr( $limit[2] ); ?>" data-part="<?php echo esc_attr( $part ); ?>"<?php echo in_array( $part, array( 'size_tablet', 'size_mobile' ), true ) ? ' placeholder="' . esc_attr__( 'Same', 'industrypress' ) . '"' : ''; ?>>
				<?php endif; ?>
			</p>
		<?php endforeach; ?>
		<p class="ip-typography-preview" data-ip-typography-preview aria-hidden="true"><?php esc_html_e( 'The quick brown fox jumps over the lazy dog', 'industrypress' ); ?></p>
	</div>
	<?php
}

/**
 * Color preset buttons. Through their `form` attribute they submit the
 * separate #ip-preset-form to admin-post.php, where the preset is applied.
 */
function industrypress_render_color_presets_control() {
	?>
	<div class="ip-presets">
		<?php foreach ( industrypress_color_presets() as $id => $preset ) : ?>
			<button type="submit" class="ip-preset" form="ip-preset-form" name="ip_preset" value="<?php echo esc_attr( $id ); ?>" data-ip-confirm="<?php esc_attr_e( 'Apply this preset? It replaces the current site colors, including header and footer colors. Unsaved changes on this page are discarded.', 'industrypress' ); ?>">
				<span class="ip-preset-swatches" aria-hidden="true">
					<?php foreach ( array( 'body_background', 'primary_color', 'secondary_color', 'text_color', 'footer_background' ) as $swatch ) : ?>
						<span style="background:<?php echo esc_attr( $preset['colors'][ $swatch ] ); ?>"></span>
					<?php endforeach; ?>
				</span>
				<span class="ip-preset-name"><?php echo esc_html( $preset['label'] ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Small diagrams for visual radio choices.
 *
 * @param string $key    Field key.
 * @param string $choice Choice value.
 */
function industrypress_render_choice_thumbnail( $key, $choice ) {
	if ( 'footer_columns_layout' === $key ) {
		$layouts = industrypress_footer_layouts();
		$columns = isset( $layouts[ $choice ] ) ? $layouts[ $choice ] : array( 1 );
		echo '<span class="ip-thumb-cols">';
		foreach ( $columns as $fraction ) {
			echo '<span style="flex-grow:' . absint( $fraction ) . '"></span>';
		}
		echo '</span>';
		return;
	}
	// Other diagrams are drawn in CSS from the ip-thumb-{key}-{choice} class.
	echo '<span class="ip-thumb-art"><i></i><i></i><i></i><i></i><i></i></span>';
}
