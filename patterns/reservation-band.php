<?php
/**
 * Title: Reservation band
 * Slug: michelles-on-the-beach/reservation-band
 * Categories: call-to-action, featured
 * Keywords: reserve, reservation, booking, call to action
 * Viewport Width: 1440
 * Description: Maroon band with a large heading and a reservation button.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-3","textColor":"text-light","style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-text-light-color has-accent-3-background-color has-text-color has-background" style="padding-top:5rem;padding-bottom:5rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 4rem)","lineHeight":"1"}}} -->
<h2 class="wp-block-heading" style="font-size:clamp(2.5rem, 5vw, 4rem);line-height:1"><?php esc_html_e( 'Save a seat by the water', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"text-light","textColor":"ink","className":"michelles-btn-light","style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}}}} -->
<div class="wp-block-button michelles-btn-light"><a class="wp-block-button__link has-ink-color has-text-light-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" style="padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem"><?php esc_html_e( 'Reserve a table', 'michelles-on-the-beach' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
