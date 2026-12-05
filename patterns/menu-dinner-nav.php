<?php
/**
 * Title: Menu: dinner section links
 * Slug: michelles-on-the-beach/menu-dinner-nav
 * Categories: michelles-menu
 * Keywords: menu, dinner, section navigation
 * Viewport Width: 1440
 * Description: Cream strip at the top of the Dinner tab with links that jump to each dinner section.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_sections = array(
	'raw-bar' => __( 'Raw bar', 'michelles-on-the-beach' ),
	'steaks'  => __( 'Prime steaks', 'michelles-on-the-beach' ),
	'seafood' => __( 'Lobster & seafood', 'michelles-on-the-beach' ),
	'sides'   => __( 'Starters & sides', 'michelles-on-the-beach' ),
);
?>
<!-- wp:group {"tagName":"nav","align":"full","backgroundColor":"base","textColor":"contrast","style":{"border":{"bottom":{"color":"var:preset|color|rule-light","width":"1px"}},"spacing":{"padding":{"top":"1.75rem","bottom":"1.75rem"}}},"layout":{"type":"constrained"},"ariaLabel":"<?php esc_attr_e( 'Dinner sections', 'michelles-on-the-beach' ); ?>"} -->
<nav class="wp-block-group alignfull has-contrast-color has-base-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--rule-light);border-bottom-width:1px;padding-top:1.75rem;padding-bottom:1.75rem" aria-label="<?php esc_attr_e( 'Dinner sections', 'michelles-on-the-beach' ); ?>"><!-- wp:buttons {"align":"wide","className":"michelles-chips","style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-buttons alignwide michelles-chips">
<?php foreach ( $michelles_sections as $michelles_anchor => $michelles_label ) : ?>
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#<?php echo esc_attr( $michelles_anchor ); ?>"><?php echo esc_html( $michelles_label ); ?></a></div>
<!-- /wp:button -->
<?php endforeach; ?>
</div>
<!-- /wp:buttons --></nav>
<!-- /wp:group -->
