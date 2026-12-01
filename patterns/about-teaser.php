<?php
/**
 * Title: About teaser
 * Slug: michelles-on-the-beach/about-teaser
 * Categories: about, featured
 * Keywords: about, story, intro
 * Viewport Width: 1440
 * Description: White section with a photo beside a serif heading, short intro and a link to the About page.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-5","textColor":"contrast","style":{"spacing":{"padding":{"top":"7rem","bottom":"7rem"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-contrast-color has-accent-5-background-color has-text-color has-background" style="padding-top:7rem;padding-bottom:7rem"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"3rem","left":"4rem"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:cover {"dimRatio":0,"overlayColor":"accent-2","isUserOverlayColor":true,"minHeight":480,"minHeightUnit":"px","isDark":false,"className":"michelles-photo michelles-photo--light","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light michelles-photo michelles-photo--light" style="min-height:480px"><span aria-hidden="true" class="wp-block-cover__background has-accent-2-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"small"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-small-font-size"><?php esc_html_e( 'Photo: the bar, low light, bottles backlit', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"1.5rem"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"michelles-eyebrow","textColor":"accent-3"} -->
<p class="michelles-eyebrow has-accent-3-color has-text-color"><?php esc_html_e( 'About', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"michelles-serif-heading","style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 3.5rem)","lineHeight":"1.05"}}} -->
<h2 class="wp-block-heading michelles-serif-heading" style="font-size:clamp(2.5rem, 5vw, 3.5rem);line-height:1.05"><?php esc_html_e( 'Sand on the floor,', 'michelles-on-the-beach' ); ?><br><span class="michelles-accent is-maroon"><?php esc_html_e( 'a skyline in the glass.', 'michelles-on-the-beach' ); ?></span></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"body-dark","style":{"typography":{"fontSize":"1.0625rem","lineHeight":"1.7"}}} -->
<p class="has-body-dark-color has-text-color" style="font-size:1.0625rem;line-height:1.7">[Two or three sentences on the restaurant, the new owners and the room.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"michelles-more","textColor":"accent-3"} -->
<p class="michelles-more has-accent-3-color has-text-color"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Our story →', 'michelles-on-the-beach' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
