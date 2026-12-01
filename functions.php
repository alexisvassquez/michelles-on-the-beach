<?php
/**
 * Theme functions for the Michelle's on the Beach child theme.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue the child theme stylesheet.
 *
 * The parent's styles come from theme.json, so the parent style.css is not enqueued.
 */
function michelles_enqueue_styles() {
	wp_enqueue_style(
		'michelles-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'michelles_enqueue_styles' );

/**
 * Enqueue the house-favorites carousel script on the front page only.
 */
function michelles_enqueue_carousel() {
	if ( ! is_front_page() ) {
		return;
	}
	wp_enqueue_script(
		'michelles-carousel',
		get_stylesheet_directory_uri() . '/assets/js/carousel.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'michelles_enqueue_carousel' );

/**
 * Register the "Lockup" style for the Site Title block.
 */
function michelles_register_block_styles() {
	register_block_style(
		'core/site-title',
		array(
			'name'  => 'lockup',
			'label' => __( 'Lockup', 'michelles-on-the-beach' ),
		)
	);
}
add_action( 'init', 'michelles_register_block_styles' );

/**
 * Split the site title into the two-line logo lockup.
 *
 * With the "Lockup" style, a title like "Michelle's On The Beach" renders as a large
 * "Michelle's" over a small "On The Beach", split at the first " on ". The name
 * itself still comes from Settings > General, so a rename needs no code change.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function michelles_site_title_lockup( $block_content, $block ) {
	$class_name = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $class_name, 'is-style-lockup' ) ) {
		return $block_content;
	}
	return preg_replace(
		'/>([^<]+?)\s+(on\s[^<]+)</i',
		'><span class="michelles-lockup__main">$1</span> <span class="michelles-lockup__sub">$2</span><',
		$block_content,
		1
	);
}
add_filter( 'render_block_core/site-title', 'michelles_site_title_lockup', 10, 2 );

/**
 * Load the child stylesheet in the block editor so patterns preview as they render.
 */
function michelles_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'michelles_editor_styles' );
