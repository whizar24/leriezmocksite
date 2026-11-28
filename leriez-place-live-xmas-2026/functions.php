<?php
/**
 * Live-storefront Christmas skin. Does not modify the parent theme.
 *
 * @package Leriez_Place_Live_Xmas_2026
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LERIEZ_LIVE_XMAS_2026_VERSION', '1.2.0' );

require_once get_stylesheet_directory() . '/inc/lookbook.php';

function leriez_live_xmas_2026_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'leriez_live_xmas_2026_setup' );

function leriez_live_xmas_2026_assets() {
	$parent_ver = defined( 'LERIEZ_PLACE_VERSION' ) ? LERIEZ_PLACE_VERSION : '1.9.7';
	$child_ver  = LERIEZ_LIVE_XMAS_2026_VERSION;
	$style_path = get_stylesheet_directory() . '/style.css';
	if ( file_exists( $style_path ) ) {
		$child_ver = $child_ver . '.' . (string) filemtime( $style_path );
	}

	wp_dequeue_style( 'leriez-place-style' );
	wp_deregister_style( 'leriez-place-style' );

	$parent_deps = wp_style_is( 'leriez-place-fonts', 'registered' ) ? array( 'leriez-place-fonts' ) : array();
	wp_enqueue_style(
		'leriez-place-parent',
		get_template_directory_uri() . '/style.css',
		$parent_deps,
		$parent_ver
	);
	wp_enqueue_style(
		'leriez-live-xmas-2026',
		get_stylesheet_uri(),
		array( 'leriez-place-parent' ),
		$child_ver
	);

	if ( is_front_page() ) {
		wp_dequeue_script( 'leriez-place-hero-slideshow' );
		wp_enqueue_script(
			'leriez-live-xmas-lookbook',
			get_stylesheet_directory_uri() . '/assets/js/lookbook.js',
			array(),
			$child_ver,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'leriez_live_xmas_2026_assets', 20 );

function leriez_live_xmas_2026_body_class( $classes ) {
	$classes[] = 'leriez-live-xmas-2026';
	return $classes;
}
add_filter( 'body_class', 'leriez_live_xmas_2026_body_class' );

function leriez_live_xmas_2026_hero_badge() {
	return '✦ THE CHRISTMAS EDIT 2026';
}
add_filter( 'theme_mod_leriez_hero_badge', 'leriez_live_xmas_2026_hero_badge' );

function leriez_live_xmas_2026_hero_title() {
	return 'Make Your Entrance Loud This';
}
add_filter( 'theme_mod_leriez_hero_title', 'leriez_live_xmas_2026_hero_title' );

function leriez_live_xmas_2026_hero_emphasis() {
	return 'December';
}
add_filter( 'theme_mod_leriez_hero_emphasis', 'leriez_live_xmas_2026_hero_emphasis' );

/**
 * Seasonal gift-wrap cue on WooCommerce loops without replacing Add to cart / SKU.
 */
function leriez_live_xmas_gift_badge() {
	echo '<span class="xmas-gift-badge">' . esc_html__( '🎁 Gift-Wrap Ready', 'leriez-place' ) . '</span>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'leriez_live_xmas_gift_badge', 12 );
