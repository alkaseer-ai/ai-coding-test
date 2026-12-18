<?php
/**
 * Najdi Lands theme functions.
 *
 * @package najdilands
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NAJDI_VERSION', '1.0.0' );
define( 'NAJDI_LOGO_URL', 'https://najdilands.sa/wp-content/uploads/2026/12/Logo.png' );

/**
 * Theme setup.
 */
function najdi_setup() {
	load_theme_textdomain( 'najdilands', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'najdilands' ),
		'footer'  => __( 'Footer Menu', 'najdilands' ),
	) );
}
add_action( 'after_setup_theme', 'najdi_setup' );

/**
 * Enqueue assets.
 */
function najdi_assets() {
	wp_enqueue_style(
		'najdi-fonts',
		'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'najdi-custom', get_template_directory_uri() . '/assets/css/custom.css', array( 'najdi-fonts' ), NAJDI_VERSION );
	wp_enqueue_script( 'najdi-main', get_template_directory_uri() . '/assets/js/main.js', array(), NAJDI_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'najdi_assets' );

/**
 * Preconnect hints for Google Fonts.
 */
function najdi_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'najdi_resource_hints', 10, 2 );

/**
 * Fallback favicon when no site icon is set.
 */
function najdi_fallback_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%1$s" sizes="any">' . "\n" . '<link rel="apple-touch-icon" href="%1$s">' . "\n", esc_url( NAJDI_LOGO_URL ) );
}
add_action( 'wp_head', 'najdi_fallback_favicon', 5 );
add_action( 'admin_head', 'najdi_fallback_favicon', 5 );
add_action( 'login_head', 'najdi_fallback_favicon', 5 );

/**
 * Detect Polylang / WPML language, else default to Arabic (client-side toggle).
 *
 * @return string 'ar' or 'en'.
 */
function najdi_default_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$l = pll_current_language();
		if ( $l ) {
			return 0 === strpos( $l, 'en' ) ? 'en' : 'ar';
		}
	}
	if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
		return 0 === strpos( ICL_LANGUAGE_CODE, 'en' ) ? 'en' : 'ar';
	}
	return 'ar';
}

/**
 * True when a multilingual plugin controls the language.
 */
function najdi_has_ml_plugin() {
	return function_exists( 'pll_current_language' ) || defined( 'ICL_LANGUAGE_CODE' );
}

/**
 * Bilingual text: both spans are output, CSS shows the active one.
 */
function najdi_t( $ar, $en ) {
	return '<span class="t" data-lang="ar" lang="ar">' . wp_kses_post( $ar ) . '</span><span class="t" data-lang="en" lang="en">' . wp_kses_post( $en ) . '</span>';
}

function najdi_e( $ar, $en ) {
	echo najdi_t( $ar, $en ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in najdi_t.
}

/**
 * Logo markup (custom logo, else bundled URL).
 */
function najdi_logo( $class = '' ) {
	$home = esc_url( home_url( '/' ) );
	$name = esc_attr( get_bloginfo( 'name' ) );
	if ( has_custom_logo() ) {
		$img = wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'logo-img ' . $class, 'alt' => $name ) );
	} else {
		$img = '<img class="logo-img ' . esc_attr( $class ) . '" src="' . esc_url( NAJDI_LOGO_URL ) . '" alt="' . $name . '" height="56">';
	}
	return '<a class="site-logo" href="' . $home . '" rel="home">' . $img . '</a>';
}

/**
 * Add language and direction to <html>.
 */
function najdi_language_attributes( $output ) {
	if ( is_admin() ) {
		return $output;
	}
	$lang   = najdi_default_lang();
	$output = trim( preg_replace( '/\s*(dir|lang)="[^"]*"/', '', $output ) );
	return $output . ' lang="' . $lang . '" dir="' . ( 'ar' === $lang ? 'rtl' : 'ltr' ) . '" data-ml="' . ( najdi_has_ml_plugin() ? '1' : '0' ) . '"';
}
add_filter( 'language_attributes', 'najdi_language_attributes' );

/**
 * Body class.
 */
function najdi_body_class( $classes ) {
	$classes[] = 'lang-' . najdi_default_lang();
	return $classes;
}
add_filter( 'body_class', 'najdi_body_class' );

/**
 * Fallback menu (bilingual) when no menu is assigned.
 */
function najdi_fallback_menu() {
	$base  = is_front_page() ? '' : home_url( '/' );
	$items = array(
		array( '#home', 'الرئيسية', 'Home' ),
		array( '#about', 'من نحن', 'About' ),
		array( '#services', 'خدماتنا', 'Services' ),
		array( '#clients', 'العملاء', 'Clients' ),
		array( '#contact', 'تواصل معنا', 'Contact' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $i ) {
		echo '<li><a href="' . esc_url( $base . $i[0] ) . '">' . najdi_t( $i[1], $i[2] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</ul>';
}
