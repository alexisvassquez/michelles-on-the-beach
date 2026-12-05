<?php
/**
 * Title: Menu intro
 * Slug: michelles-on-the-beach/menu-intro
 * Categories: michelles-menu
 * Keywords: menu, title, section navigation
 * Viewport Width: 1440
 * Description: Ivory intro with the "The menu" title and links that jump to each menu section.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_sections = array(
	'raw-bar' => __( 'Raw bar', 'michelles-on-the-beach' ),
	'steaks'  => __( 'Prime steaks', 'michelles-on-the-beach' ),
	'seafood' => __( 'Lobster & seafood', 'michelles-on-the-beach' ),
	'sides'   => __( 'Starters & sides', 'michelles-on-the-beach' ),
	'bar'     => __( 'Cocktails & wine', 'michelles-on-the-beach' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-2","textColor":"contrast","style":{"border":{"bottom":{"color":"var:preset|color|rule-light","width":"1px"}},"spacing":{"padding":{"top":"6rem","bottom":"3.5rem"},"blockGap":"1.75rem"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-contrast-color has-accent-2-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--rule-light);border-bottom-width:1px;padding-top:6rem;padding-bottom:3.5rem"><!-- wp:paragraph {"align":"wide","className":"michelles-eyebrow","textColor":"accent-3"} -->
<p class="alignwide michelles-eyebrow has-accent-3-color has-text-color"><?php esc_html_e( 'Steak · Seafood · Bar', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"align":"wide","style":{"typography":{"fontSize":"clamp(4rem, 10vw, 8.75rem)","lineHeight":"0.9"}}} -->
<h1 class="wp-block-heading alignwide" style="font-size:clamp(4rem, 10vw, 8.75rem);line-height:0.9"><?php esc_html_e( 'The menu', 'michelles-on-the-beach' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:buttons {"align":"wide","className":"michelles-chips","style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-buttons alignwide michelles-chips">
<?php foreach ( $michelles_sections as $michelles_anchor => $michelles_label ) : ?>
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#<?php echo esc_attr( $michelles_anchor ); ?>"><?php echo esc_html( $michelles_label ); ?></a></div>
<!-- /wp:button -->
<?php endforeach; ?>
</div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
