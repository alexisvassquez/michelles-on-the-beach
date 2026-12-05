<?php
/**
 * Title: Menu: raw bar
 * Slug: michelles-on-the-beach/menu-raw-bar
 * Categories: michelles-menu
 * Keywords: menu, raw bar, oysters, shrimp, seafood tower
 * Viewport Width: 1440
 * Description: White section with a photo beside a priced list of raw-bar items.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_items = array(
	array( __( 'Oysters', 'michelles-on-the-beach' ), '[$00 / half dozen]', '[Varieties, mignonette, cocktail sauce]' ),
	array( __( 'Shrimp cocktail', 'michelles-on-the-beach' ), '[$00]', '[Count, sauce]' ),
	array( __( 'Chilled snow crab', 'michelles-on-the-beach' ), '[MP]', '[Portion, sauce]' ),
	array( __( 'Seafood tower', 'michelles-on-the-beach' ), '[$00]', '[What is on it, serves 2–4]' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"raw-bar","align":"full","backgroundColor":"accent-5","textColor":"contrast","style":{"spacing":{"padding":{"top":"5.5rem","bottom":"5.5rem"}}},"layout":{"type":"constrained"}} -->
<section id="raw-bar" class="wp-block-group alignfull has-contrast-color has-accent-5-background-color has-text-color has-background" style="padding-top:5.5rem;padding-bottom:5.5rem"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"3rem","left":"5rem"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%","style":{"spacing":{"blockGap":"1.25rem"}}} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"style":{"typography":{"fontSize":"3.25rem","lineHeight":"1"}}} -->
<h2 class="wp-block-heading" style="font-size:3.25rem;line-height:1"><?php esc_html_e( 'Raw bar', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"michelles-serif-heading","textColor":"accent-3","style":{"typography":{"fontSize":"1.375rem","fontStyle":"italic"}}} -->
<p class="michelles-serif-heading has-accent-3-color has-text-color" style="font-size:1.375rem;font-style:italic"><?php esc_html_e( 'on ice, from the bar', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:cover {"dimRatio":0,"overlayColor":"accent-2","isUserOverlayColor":true,"minHeight":300,"minHeightUnit":"px","className":"michelles-photo michelles-photo--light","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light michelles-photo michelles-photo--light" style="min-height:300px"><span aria-hidden="true" class="wp-block-cover__background has-accent-2-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"small"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Photo: seafood tower', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%","style":{"spacing":{"blockGap":"1.625rem"}}} -->
<div class="wp-block-column" style="flex-basis:58%">
<?php
foreach ( $michelles_items as $michelles_item ) {
	michelles_the_menu_item( $michelles_item[0], $michelles_item[1], $michelles_item[2] );
}
?>
</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
