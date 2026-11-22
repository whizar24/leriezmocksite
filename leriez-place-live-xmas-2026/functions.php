<?php
/**
 * Live-storefront Christmas skin. Does not modify the parent theme.
 *
 * @package Leriez_Place_Live_Xmas_2026
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LERIEZ_LIVE_XMAS_2026_VERSION', '1.1.0' );

function leriez_live_xmas_2026_setup() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'leriez_live_xmas_2026_setup' );

function leriez_live_xmas_2026_assets() {
	wp_enqueue_style(
		'leriez-place-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		defined( 'LERIEZ_PLACE_VERSION' ) ? LERIEZ_PLACE_VERSION : '1.9.7'
	);
	wp_enqueue_style(
		'leriez-live-xmas-2026',
		get_stylesheet_uri(),
		array( 'leriez-place-parent' ),
		LERIEZ_LIVE_XMAS_2026_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'leriez_live_xmas_2026_assets', 20 );

function leriez_live_xmas_2026_body_class( $classes ) {
	$classes[] = 'leriez-live-xmas-2026';
	return $classes;
}
add_filter( 'body_class', 'leriez_live_xmas_2026_body_class' );

function leriez_live_xmas_2026_show_banner() {
	return true;
}
add_filter( 'theme_mod_leriez_show_sale_banner', 'leriez_live_xmas_2026_show_banner' );

function leriez_live_xmas_2026_banner_text() {
	return '✨ The Christmas Edit · Complimentary festive gift wrapping & priority December dispatch on selected units · Book holiday installs early';
}
add_filter( 'theme_mod_leriez_sale_banner_text', 'leriez_live_xmas_2026_banner_text' );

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

function leriez_live_xmas_2026_hero_subtitle() {
	return 'Curated donor units, festive gift wrapping all wrapped and ready for December.';
}
add_filter( 'theme_mod_leriez_hero_subtitle', 'leriez_live_xmas_2026_hero_subtitle' );
