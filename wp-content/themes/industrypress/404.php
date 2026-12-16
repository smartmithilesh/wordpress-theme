<?php
/**
 * 404 template.
 *
 * @package IndustryPress
 */

get_header();
?>
<main id="primary" class="site-main">
	<div class="site-width narrow-content">
		<section class="error-404 not-found">
			<header class="page-header"><p class="section-kicker"><?php esc_html_e( 'Error 404', 'industrypress' ); ?></p><h1 class="page-title"><?php esc_html_e( 'Page not found', 'industrypress' ); ?></h1></header>
			<div class="page-content"><p><?php esc_html_e( 'The page you requested could not be found. Search or return to the homepage.', 'industrypress' ); ?></p><?php get_search_form(); ?></div>
		</section>
	</div>
</main>
<?php
get_footer();
