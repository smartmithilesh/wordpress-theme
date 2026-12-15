<?php
/**
 * No content partial.
 *
 * @package IndustryPress
 */
?>
<section class="no-results not-found">
	<header class="page-header"><h1><?php esc_html_e( 'Nothing found', 'industrypress' ); ?></h1></header>
	<div class="page-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'No results matched your search. Try a different term.', 'industrypress' ); ?></p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'There is currently no content to display.', 'industrypress' ); ?></p>
		<?php endif; ?>
	</div>
</section>
