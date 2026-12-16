<?php
/**
 * Front page: the Homepage Builder sections.
 *
 * When the builder is turned off, or on page 2+ of a latest-posts front page,
 * the template WordPress would otherwise use is loaded instead.
 *
 * @package IndustryPress
 */

if ( ! industrypress_is_homepage_builder() ) {
	if ( is_home() ) {
		get_template_part( 'index' );
	} else {
		get_template_part( 'page' );
	}
	return;
}

get_header();

$industrypress_page_content = industrypress_get_setting( 'homepage_page_content' );
$industrypress_show_page    = 'hide' !== $industrypress_page_content && is_page() && have_posts();
?>
<main id="primary" class="site-main ip-homepage">
	<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
	<?php
	if ( $industrypress_show_page && 'before' === $industrypress_page_content ) {
		get_template_part( 'template-parts/content/content', 'front-page' );
	}

	industrypress_render_homepage();

	if ( $industrypress_show_page && 'after' === $industrypress_page_content ) {
		get_template_part( 'template-parts/content/content', 'front-page' );
	}
	?>
</main>
<?php
get_footer();
