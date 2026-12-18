<?php
/**
 * Site header. The header markup is built from the Header Builder layout in
 * inc/frontend/header.php.
 *
 * @package IndustryPress
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'industrypress' ); ?></a>
<?php
industrypress_render_header();
industrypress_edition_tools();
industrypress_breadcrumbs();
?>
