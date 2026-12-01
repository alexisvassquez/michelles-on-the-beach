<?php
/**
 * Title: Home hero
 * Slug: michelles-on-the-beach/hero
 * Categories: banner, featured
 * Keywords: hero, cover, banner, home
 * Block Types: core/cover
 * Viewport Width: 1440
 * Description: Full-width dark hero with a background photo, headline, welcome line, and menu and reservation buttons.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"dimRatio":60,"overlayColor":"ink-2","isUserOverlayColor":true,"minHeight":700,"minHeightUnit":"px","contentPosition":"bottom left","isDark":true,"align":"full","className":"michelles-hero","style":{"spacing":{"padding":{"top":"5.5rem","bottom":"5.5rem","left":"2rem","right":"2rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left michelles-hero" style="padding-top:5.5rem;padding-right:2rem;padding-bottom:5.5rem;padding-left:2rem;min-height:700px"><span aria-hidden="true" class="wp-block-cover__background has-ink-2-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"constrained","contentSize":"800px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"michelles-eyebrow","textColor":"accent-1"} -->
<p class="michelles-eyebrow has-accent-1-color has-text-color"><?php esc_html_e( 'Steak · Seafood · On the beach', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"textColor":"text-light","style":{"typography":{"fontSize":"clamp(3.5rem, 9vw, 7.5rem)","lineHeight":"0.92"}}} -->
<h1 class="wp-block-heading has-text-light-color has-text-color" style="font-size:clamp(3.5rem, 9vw, 7.5rem);line-height:0.92"><?php esc_html_e( 'USDA Prime.', 'michelles-on-the-beach' ); ?><br><span class="michelles-accent"><?php esc_html_e( 'Lobster by the water.', 'michelles-on-the-beach' ); ?></span></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"text-soft","style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.6"}}} -->
<p class="has-text-soft-color has-text-color" style="font-size:1.125rem;line-height:1.6"><?php esc_html_e( 'Prime steaks, lobster and crab, and cocktails at the bar.', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>"><?php esc_html_e( 'View the menu', 'michelles-on-the-beach' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"text-light","className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-light-color has-text-color wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Reserve a table', 'michelles-on-the-beach' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
