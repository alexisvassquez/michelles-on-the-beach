<?php
/**
 * Title: Menu: advisory band
 * Slug: michelles-on-the-beach/menu-advisory
 * Categories: michelles-menu, call-to-action
 * Keywords: menu, advisory, allergy, raw, reservation
 * Viewport Width: 1440
 * Description: Maroon band with the raw-food / allergy advisory and a reservation button.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-3","textColor":"text-light","style":{"spacing":{"padding":{"top":"3rem","bottom":"3rem"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-text-light-color has-accent-3-background-color has-text-color has-background" style="padding-top:3rem;padding-bottom:3rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"textColor":"text-soft","style":{"layout":{"selfStretch":"fixed","flexSize":"720px"},"typography":{"fontSize":"0.875rem","lineHeight":"1.6"}}} -->
<p class="has-text-soft-color has-text-color" style="font-size:0.875rem;line-height:1.6"><?php esc_html_e( '[Raw / undercooked food advisory · allergy note · market price explanation]', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"text-light","textColor":"ink","className":"michelles-btn-light"} -->
<div class="wp-block-button michelles-btn-light"><a class="wp-block-button__link has-ink-color has-text-light-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Reserve a table', 'michelles-on-the-beach' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
