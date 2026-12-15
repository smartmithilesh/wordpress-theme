<?php
/**
 * Site header.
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
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'industrypress' ); ?></a>
<header class="site-header">
	<div class="top-bar">
		<div class="site-width top-bar-inner">
			<p class="top-bar-date" aria-label="<?php esc_attr_e( 'Today', 'industrypress' ); ?>"><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></p>
			<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
				<span class="top-bar-label"><?php esc_html_e( 'News Desk', 'industrypress' ); ?></span>
			<?php endif; ?>
		</div>
	</div>
	<div class="masthead">
		<div class="site-width masthead-inner">
			<div class="site-branding">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php endif; ?>
				<div class="brand-copy">
					<?php if ( is_front_page() && is_home() ) : ?>
						<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
					<?php else : ?>
						<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php endif; ?>
					<?php $industrypress_description = get_bloginfo( 'description', 'display' ); ?>
					<?php if ( $industrypress_description ) : ?>
						<p class="site-description"><?php echo esc_html( $industrypress_description ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Toggle menu', 'industrypress' ); ?></span>
				<span class="menu-icon" aria-hidden="true"></span>
			</button>
			<?php get_search_form(); ?>
		</div>
	</div>
	<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'industrypress' ); ?>">
		<div class="site-width">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu',
				'menu_class'     => 'primary-menu',
				'container'      => false,
				'fallback_cb'    => 'industrypress_fallback_menu',
			) );
			?>
		</div>
	</nav>
	<?php $industrypress_header_ad = get_theme_mod( 'industrypress_header_ad', '' ); if ( $industrypress_header_ad ) : ?>
		<aside class="header-ad" aria-label="<?php esc_attr_e( 'Advertisement', 'industrypress' ); ?>">
			<div class="site-width"><?php echo wp_kses_post( $industrypress_header_ad ); ?></div>
		</aside>
	<?php endif; ?>
</header>
