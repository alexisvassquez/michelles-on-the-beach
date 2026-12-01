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
