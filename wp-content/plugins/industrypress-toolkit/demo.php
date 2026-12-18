<?php
/** Opt-in demo import. Never changes existing posts, settings or menus. */
defined( 'ABSPATH' ) || exit;

function ipt_demo_panel() {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_posts' ) ) {
		return;
	}
	?>
	<section class="ip-panel">
		<div class="ip-panel-head">
			<h2><?php esc_html_e( 'Industry demo stories', 'industrypress-toolkit' ); ?></h2>
			<p><?php esc_html_e( 'Import six text articles in three demo categories. Existing stories, menus, settings and images are untouched. Repeating the import skips existing samples.', 'industrypress-toolkit' ); ?></p>
		</div>
		<div class="ip-panel-body">
			<?php if ( isset( $_GET['ipt_added'] ) ) : ?>
				<p><?php echo esc_html( sprintf( __( 'Stories added: %d', 'industrypress-toolkit' ), absint( $_GET['ipt_added'] ) ) ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'ipt_demo' ); ?>
				<input type="hidden" name="action" value="ipt_demo">
				<label><input name="publish_samples" type="checkbox" value="1"> <?php esc_html_e( 'Publish samples immediately instead of saving drafts', 'industrypress-toolkit' ); ?></label>
				<button class="button"><?php esc_html_e( 'Import demo stories', 'industrypress-toolkit' ); ?></button>
			</form>
		</div>
	</section>
	<?php
}
add_action( 'industrypress_import_tools', 'ipt_demo_panel' );

function ipt_demo_stories( $publish ) {
	$samples = array(
		array( 'Production', 'Inside a weaving studio', 'A weaver threads each warp end through a heddle before the first shuttle crosses the loom.', 'A short trial reveals missed threads. The team keeps the first strip beside the finished cloth to compare tension.' ),
		array( 'Production', 'From yarn samples to a full dye lot', 'Dyers compare lab samples in daylight and under shop lighting.', 'Once the shade is approved, the team records the fibre blend, water temperature and time in the bath.' ),
		array( 'Markets', 'Why buyers visit regional trade fairs', 'A fabric buyer can compare hundreds of samples during a short walk through an exhibition hall.', 'The useful conversations often start with a small detail, such as the minimum length a supplier can weave.' ),
		array( 'Markets', 'Making room for shorter runs', 'A small shop needs a different delivery schedule from a national chain.', 'By grouping orders for the same base cloth, a mill can offer more colours without starting a separate warp.' ),
		array( 'Design', 'How knitwear designers test a cuff', 'Rib samples are stretched and washed before a sleeve pattern is finalised.', 'A cuff that springs back after washing can keep its shape through a longer season.' ),
		array( 'Design', 'A second use for sample books', 'Small swatches become a useful reference library for students.', 'Sorting the cloth by weave makes the differences between a twill and a plain weave easier to see.' ),
	);
	$count = 0;
	foreach ( $samples as $index => $sample ) {
		$slug = 'industrypress-sample-' . ( $index + 1 );
		if ( get_page_by_path( $slug, OBJECT, 'post' ) || get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'meta_key' => '_ipt_sample', 'meta_value' => $slug, 'numberposts' => 1 ) ) ) {
			continue;
		}
		$name = 'Demo ' . $sample[0];
		$term = term_exists( $name, 'category' ) ?: wp_insert_term( $name, 'category' );
		if ( is_wp_error( $term ) ) {
			return $term;
		}
		$id = wp_insert_post( array(
			'post_type' => 'post',
			'post_title' => $sample[1],
			'post_name' => $slug,
			'post_status' => $publish ? 'publish' : 'draft',
			'post_category' => array( $term['term_id'] ),
			'post_content' => '<p>' . $sample[2] . '</p><p>' . $sample[3] . '</p><p><em>IndustryPress demo article</em></p>',
			'meta_input' => array( '_ipt_sample' => $slug ),
		), true );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		++$count;
	}
	return $count;
}

function ipt_import_demo() {
	check_admin_referer( 'ipt_demo' );
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_posts' ) ) {
		wp_die( esc_html__( 'Administrator access required.', 'industrypress-toolkit' ), '', array( 'response' => 403 ) );
	}
	$result = ipt_demo_stories( ! empty( $_POST['publish_samples'] ) );
	if ( is_wp_error( $result ) ) {
		wp_die( esc_html( $result->get_error_message() ) );
	}
	wp_safe_redirect( add_query_arg( 'ipt_added', $result, wp_get_referer() ?: admin_url() ) );
	exit;
}
add_action( 'admin_post_ipt_demo', 'ipt_import_demo' );
