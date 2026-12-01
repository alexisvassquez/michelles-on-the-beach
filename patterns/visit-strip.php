<?php
/**
 * Title: Hours, location and phone strip
 * Slug: michelles-on-the-beach/visit-strip
 * Categories: text, featured
 * Keywords: hours, address, phone, location, visit
 * Viewport Width: 1440
 * Description: White strip with three columns for opening hours, address and phone number.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"michelles-visit","backgroundColor":"accent-5","textColor":"contrast","style":{"border":{"bottom":{"color":"var:preset|color|rule-light","width":"1px"}},"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull michelles-visit has-contrast-color has-accent-5-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--rule-light);border-bottom-width:1px;padding-top:0;padding-bottom:0"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"michelles-label","textColor":"accent-3"} -->
<p class="michelles-label has-accent-3-color has-text-color"><?php esc_html_e( 'Hours', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem"}}} -->
<p style="font-size:1.125rem">[Days] · [Open]–[Close]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"michelles-label","textColor":"accent-3"} -->
<p class="michelles-label has-accent-3-color has-text-color"><?php esc_html_e( 'Find us', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem"}}} -->
<p style="font-size:1.125rem">[Street address, City]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"michelles-label","textColor":"accent-3"} -->
<p class="michelles-label has-accent-3-color has-text-color"><?php esc_html_e( 'Call', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontSize":"1.125rem"}}} -->
<p style="font-size:1.125rem"><a href="tel:+10000000000">[(000) 000-0000]</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
