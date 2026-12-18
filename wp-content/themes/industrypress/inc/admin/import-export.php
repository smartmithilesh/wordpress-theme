<?php
/**
 * Settings import and export.
 *
 * Exports are JSON documents containing only registered settings. Imports are
 * parsed with json_decode() (never unserialize or include), every key is
 * checked against the schema, every value is sanitized by its field type, and
 * the uploaded file is read from PHP's temporary upload location and never
 * stored.
 *
 * @package IndustryPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'INDUSTRYPRESS_EXPORT_FORMAT', 'industrypress-settings' );

/**
 * Build the export document.
 *
 * @return array
 */
function industrypress_build_export() {
	$options = array();
	foreach ( industrypress_get_registered_options() as $option ) {
		$options[ $option ] = industrypress_get_settings( $option );
	}
	return array(
		'format'   => INDUSTRYPRESS_EXPORT_FORMAT,
		'version'  => 1,
		'theme'    => INDUSTRYPRESS_VERSION,
		'exported' => gmdate( 'c' ),
		'options'  => $options,
	);
}

/**
 * Send the settings as a JSON download.
 */
function industrypress_handle_export() {
	industrypress_verify_settings_request( 'industrypress_export' );

	$filename = 'industrypress-settings-' . sanitize_file_name( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '-' . gmdate( 'Y-m-d' ) . '.json';

	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
	header( 'X-Content-Type-Options: nosniff' );
	echo wp_json_encode( industrypress_build_export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	exit;
}
add_action( 'admin_post_industrypress_export', 'industrypress_handle_export' );

/**
 * Validate and apply an import document.
 *
 * @param string $json Raw JSON.
 * @return string Notice code.
 */
function industrypress_import_json( $json ) {
	if ( strlen( $json ) > MB_IN_BYTES ) {
		return 'import-too-large';
	}

	$data = json_decode( $json, true, 32 );
	if ( JSON_ERROR_NONE !== json_last_error() ) {
		return 'import-invalid';
	}
	if ( ! is_array( $data ) || ! isset( $data['format'], $data['options'] ) || INDUSTRYPRESS_EXPORT_FORMAT !== $data['format'] || ! is_array( $data['options'] ) ) {
		return 'import-structure';
	}

	$allowed  = industrypress_get_registered_options();
	$imported = 0;

	foreach ( $data['options'] as $option => $values ) {
		if ( ! in_array( $option, $allowed, true ) || ! is_array( $values ) ) {
			continue;
		}
		$fields = industrypress_get_fields( $option );
		$known  = array_intersect_key( $values, $fields );
		if ( ! $known ) {
			continue;
		}

		// Start from defaults so the import fully describes the result, then
		// sanitize every imported value by its declared field type.
		$clean = industrypress_get_defaults( $option );
		foreach ( $known as $key => $value ) {
			$clean[ $key ] = industrypress_sanitize_field( $value, $fields[ $key ], $clean[ $key ] );
		}

		industrypress_ensure_option_exists( $option );
		update_option( $option, $clean );
		++$imported;
	}

	return $imported ? 'imported' : 'import-no-keys';
}

/**
 * Handle the import form.
 */
function industrypress_handle_import() {
	industrypress_verify_settings_request( 'industrypress_import' );
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce and capability verified above.

	$json = '';

	if ( ! empty( $_FILES['ip_import_file']['name'] ) ) {
		$file = $_FILES['ip_import_file']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each part is validated below.

		if ( ! isset( $file['error'], $file['tmp_name'], $file['size'] ) || UPLOAD_ERR_OK !== (int) $file['error'] || ! is_uploaded_file( $file['tmp_name'] ) ) {
			industrypress_redirect_with_notice( 'import', 'import-upload' );
		}
		if ( (int) $file['size'] > MB_IN_BYTES ) {
			industrypress_redirect_with_notice( 'import', 'import-too-large' );
		}
		$name = sanitize_file_name( wp_unslash( $file['name'] ) );
		if ( 'json' !== strtolower( pathinfo( $name, PATHINFO_EXTENSION ) ) ) {
			industrypress_redirect_with_notice( 'import', 'import-file-type' );
		}
		$json = (string) file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reading PHP's temporary upload, not a remote URL.
	} elseif ( isset( $_POST['ip_import_json'] ) ) {
		// Raw JSON: decoded and validated per field, never output.
		$json = trim( wp_unslash( $_POST['ip_import_json'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	}

	// phpcs:enable WordPress.Security.NonceVerification.Missing

	if ( '' === $json ) {
		industrypress_redirect_with_notice( 'import', 'import-empty' );
	}

	industrypress_redirect_with_notice( 'import', industrypress_import_json( $json ) );
}
add_action( 'admin_post_industrypress_import', 'industrypress_handle_import' );

/**
 * Render the Import / Export page.
 */
function industrypress_render_import_export_page() {
	do_action( 'industrypress_import_tools' );
	$action = admin_url( 'admin-post.php' );
	?>
	<div class="ip-grid ip-grid-2">
		<section class="ip-panel" id="ip-export">
			<div class="ip-panel-head">
				<h2><?php esc_html_e( 'Export settings', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Download every IndustryPress setting as a JSON file, for a backup or to copy the design to another site. Posts, menus, widgets and images are not included.', 'industrypress' ); ?></p>
			</div>
			<div class="ip-panel-body">
				<form method="post" action="<?php echo esc_url( $action ); ?>">
					<?php wp_nonce_field( 'industrypress_export' ); ?>
					<input type="hidden" name="action" value="industrypress_export">
					<button type="submit" class="button button-primary"><span class="dashicons dashicons-download" aria-hidden="true"></span> <?php esc_html_e( 'Export JSON', 'industrypress' ); ?></button>
				</form>
			</div>
		</section>
		<section class="ip-panel" id="ip-import">
			<div class="ip-panel-head">
				<h2><?php esc_html_e( 'Import settings', 'industrypress' ); ?></h2>
				<p><?php esc_html_e( 'Replace the current settings with an IndustryPress export. Settings missing from the file are reset to their defaults. Export first if you may want to go back.', 'industrypress' ); ?></p>
			</div>
			<div class="ip-panel-body">
				<form method="post" action="<?php echo esc_url( $action ); ?>" enctype="multipart/form-data" class="ip-import-form">
					<?php wp_nonce_field( 'industrypress_import' ); ?>
					<input type="hidden" name="action" value="industrypress_import">
					<p>
						<label for="ip-import-file"><strong><?php esc_html_e( 'JSON file', 'industrypress' ); ?></strong></label><br>
						<input type="file" id="ip-import-file" name="ip_import_file" accept=".json,application/json">
					</p>
					<p>
						<label for="ip-import-json"><strong><?php esc_html_e( 'Or paste JSON', 'industrypress' ); ?></strong></label>
						<textarea id="ip-import-json" name="ip_import_json" rows="6" class="large-text code" spellcheck="false"></textarea>
					</p>
					<button type="submit" class="button button-primary" data-ip-confirm="<?php esc_attr_e( 'Replace the current IndustryPress settings with this import?', 'industrypress' ); ?>"><span class="dashicons dashicons-upload" aria-hidden="true"></span> <?php esc_html_e( 'Import settings', 'industrypress' ); ?></button>
				</form>
			</div>
		</section>
	</div>
	<?php
}
