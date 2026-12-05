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
 * Enqueue the Lunch / Dinner / Bar tab script on pages whose content has menu tab panels.
 */
function michelles_enqueue_menu_tabs() {
	if ( ! is_singular() || false === strpos( (string) get_post_field( 'post_content' ), 'michelles-tab-panel' ) ) {
		return;
	}
	wp_enqueue_script(
		'michelles-menu-tabs',
		get_stylesheet_directory_uri() . '/assets/js/menu-tabs.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'michelles_enqueue_menu_tabs' );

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
 * Add a "Menu" category to the pattern inserter for the menu-page sections.
 */
function michelles_register_pattern_categories() {
	register_block_pattern_category(
		'michelles-menu',
		array( 'label' => __( 'Menu', 'michelles-on-the-beach' ) )
	);
}
add_action( 'init', 'michelles_register_pattern_categories' );

/**
 * Print the block markup for one menu line: dish name, dotted leader, price, optional description.
 *
 * Used by the menu patterns so every line has the same editable block structure.
 *
 * @param string $name  Dish name.
 * @param string $price Price text, e.g. "$38" or "MP".
 * @param string $desc  Short description; empty for none.
 * @param string $tone  'light' or 'dark' section background.
 */
function michelles_the_menu_item( $name, $price, $desc = '', $tone = 'light' ) {
	$price_color = 'dark' === $tone ? 'accent-1' : 'accent-3';
	$desc_color  = 'dark' === $tone ? 'text-soft' : 'accent-4';
	?>
<!-- wp:group {"className":"michelles-menu-item","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group michelles-menu-item"><!-- wp:group {"className":"michelles-leader","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group michelles-leader"><!-- wp:heading {"level":3,"className":"michelles-serif-heading","style":{"typography":{"fontSize":"1.625rem","lineHeight":"1.2"}}} -->
<h3 class="wp-block-heading michelles-serif-heading" style="font-size:1.625rem;line-height:1.2"><?php echo esc_html( $name ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"michelles-price","textColor":"<?php echo esc_attr( $price_color ); ?>"} -->
<p class="michelles-price has-<?php echo esc_attr( $price_color ); ?>-color has-text-color"><?php echo esc_html( $price ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php if ( '' !== $desc ) : ?>

<!-- wp:paragraph {"textColor":"<?php echo esc_attr( $desc_color ); ?>","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.6"}}} -->
<p class="has-<?php echo esc_attr( $desc_color ); ?>-color has-text-color" style="font-size:0.9375rem;line-height:1.6"><?php echo esc_html( $desc ); ?></p>
<!-- /wp:paragraph -->
	<?php endif; ?>
</div>
<!-- /wp:group -->
	<?php
}

/**
 * Load the child stylesheet in the block editor so patterns preview as they render.
 */
function michelles_editor_styles() {
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'michelles_editor_styles' );
