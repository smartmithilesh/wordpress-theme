<?php
/**
 * Sidebar. Its position comes from the layout settings for the current view.
 *
 * @package IndustryPress
 */

if ( 'none' === industrypress_get_sidebar_position() ) {
	return;
}
?>
<aside class="sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'industrypress' ); ?>">
	<div class="sidebar-inner">
		<?php industrypress_ad_slot( 'sidebar' ); ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div>
</aside>
