<?php
/**
 * Header.
 *
 * @package najdilands
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#3B2417">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'najdilands' ); ?></a>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<?php echo najdi_logo(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<button class="nav-toggle" id="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php esc_attr_e( 'Menu', 'najdilands' ); ?>">
			<span></span><span></span><span></span>
		</button>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'najdilands' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'fallback_cb'    => 'najdi_fallback_menu',
				'depth'          => 2,
			) );
			?>
			<div class="nav-actions">
				<?php if ( ! najdi_has_ml_plugin() ) : ?>
					<div class="lang-switch" role="group" aria-label="Language">
						<button type="button" data-set-lang="ar" aria-pressed="true">AR</button>
						<span aria-hidden="true">|</span>
						<button type="button" data-set-lang="en" aria-pressed="false">EN</button>
					</div>
				<?php elseif ( function_exists( 'pll_the_languages' ) ) : ?>
					<ul class="lang-switch lang-switch--ml"><?php pll_the_languages( array( 'show_flags' => 0, 'show_names' => 0, 'display_names_as' => 'slug' ) ); ?></ul>
				<?php else : ?>
					<div class="lang-switch lang-switch--ml"><?php do_action( 'wpml_add_language_selector' ); ?></div>
				<?php endif; ?>
				<a class="btn btn-copper btn-sm" href="<?php echo esc_url( is_front_page() ? '#contact' : home_url( '/#contact' ) ); ?>"><?php najdi_e( 'اطلب عرض سعر', 'Request a Quote' ); ?></a>
			</div>
		</nav>
	</div>
</header>

<main id="main" class="site-main">
