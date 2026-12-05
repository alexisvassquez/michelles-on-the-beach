<?php
/**
 * Title: House favorites carousel
 * Slug: michelles-on-the-beach/house-favorites
 * Categories: featured, gallery
 * Keywords: carousel, dishes, favorites, menu, slider
 * Viewport Width: 1440
 * Description: Dark section with a horizontally scrolling row of dish cards and previous/next buttons.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_dishes = array(
	array( '[Prime cut]', __( 'USDA Prime', 'michelles-on-the-beach' ), __( 'Photo: USDA Prime steak, sliced', 'michelles-on-the-beach' ) ),
	array( __( 'Whole lobster', 'michelles-on-the-beach' ), __( 'Seafood', 'michelles-on-the-beach' ), __( 'Photo: whole lobster', 'michelles-on-the-beach' ) ),
	array( __( 'Snow crab legs', 'michelles-on-the-beach' ), __( 'Seafood', 'michelles-on-the-beach' ), __( 'Photo: snow crab legs with drawn butter', 'michelles-on-the-beach' ) ),
	array( '[Signature cocktail]', __( 'Bar', 'michelles-on-the-beach' ), __( 'Photo: signature cocktail', 'michelles-on-the-beach' ) ),
	array( __( 'Seafood tower', 'michelles-on-the-beach' ), __( 'Raw bar', 'michelles-on-the-beach' ), __( 'Photo: seafood tower on ice', 'michelles-on-the-beach' ) ),
	array( __( 'Surf & turf', 'michelles-on-the-beach' ), __( 'Land & sea', 'michelles-on-the-beach' ), __( 'Photo: steak and lobster tail', 'michelles-on-the-beach' ) ),
	array( '[Cocktail]', __( 'Bar', 'michelles-on-the-beach' ), __( 'Photo: cocktail being poured', 'michelles-on-the-beach' ) ),
	array( '[Dessert]', __( 'Dessert', 'michelles-on-the-beach' ), __( 'Photo: dessert', 'michelles-on-the-beach' ) ),
);

$michelles_arrow = '<svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="%s"></path></svg>';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"michelles-carousel","backgroundColor":"ink-2","textColor":"text-light","style":{"border":{"top":{"color":"var:preset|color|rule-dark","width":"1px"},"bottom":{"color":"var:preset|color|rule-dark","width":"1px"}},"spacing":{"padding":{"top":"7rem","bottom":"7rem"},"blockGap":"3rem"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull michelles-carousel has-text-light-color has-ink-2-background-color has-text-color has-background" style="border-top-color:var(--wp--preset--color--rule-dark);border-top-width:1px;border-bottom-color:var(--wp--preset--color--rule-dark);border-bottom-width:1px;padding-top:7rem;padding-bottom:7rem"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"michelles-eyebrow","textColor":"accent-1"} -->
<p class="michelles-eyebrow has-accent-1-color has-text-color"><?php esc_html_e( 'From the kitchen & the bar', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"house-favorites","style":{"typography":{"fontSize":"3.5rem","lineHeight":"1"}}} -->
<h2 class="wp-block-heading" id="house-favorites" style="font-size:3.5rem;line-height:1"><?php esc_html_e( 'House favorites', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"michelles-more","textColor":"accent-1"} -->
<p class="michelles-more has-accent-1-color has-text-color"><a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>"><?php esc_html_e( 'Full menu →', 'michelles-on-the-beach' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="michelles-carousel__controls"><button type="button" class="michelles-carousel__btn" data-carousel="prev" aria-label="<?php esc_attr_e( 'Previous dishes', 'michelles-on-the-beach' ); ?>"><?php printf( $michelles_arrow, 'M15 5l-7 7 7 7' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button><button type="button" class="michelles-carousel__btn is-primary" data-carousel="next" aria-label="<?php esc_attr_e( 'Next dishes', 'michelles-on-the-beach' ); ?>"><?php printf( $michelles_arrow, 'M9 5l7 7-7 7' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></button></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"michelles-carousel__track","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group alignwide michelles-carousel__track">
<?php foreach ( $michelles_dishes as $michelles_dish ) : ?>
<!-- wp:group {"tagName":"article","className":"michelles-dish","style":{"border":{"top":{"color":"var:preset|color|accent-3","width":"2px"}},"spacing":{"padding":{"top":"1.25rem"},"blockGap":"1rem"}},"layout":{"type":"default"}} -->
<article class="wp-block-group michelles-dish" style="border-top-color:var(--wp--preset--color--accent-3);border-top-width:2px;padding-top:1.25rem"><!-- wp:cover {"dimRatio":0,"overlayColor":"ink-2","isUserOverlayColor":true,"minHeight":340,"minHeightUnit":"px","isDark":true,"className":"michelles-photo","layout":{"type":"constrained"}} -->
<div class="wp-block-cover michelles-photo" style="min-height:340px"><span aria-hidden="true" class="wp-block-cover__background has-ink-2-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","textColor":"accent-6","fontSize":"small"} -->
<p class="has-text-align-center has-accent-6-color has-text-color has-small-font-size"><?php echo esc_html( $michelles_dish[2] ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:paragraph {"className":"michelles-tag","textColor":"accent-1"} -->
<p class="michelles-tag has-accent-1-color has-text-color"><?php echo esc_html( $michelles_dish[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"className":"michelles-serif-heading","style":{"typography":{"fontSize":"1.75rem"}}} -->
<h3 class="wp-block-heading michelles-serif-heading" style="font-size:1.75rem"><?php echo esc_html( $michelles_dish[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-1","style":{"typography":{"fontSize":"1rem"}}} -->
<p class="has-accent-1-color has-text-color" style="font-size:1rem">[$00]</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"accent-6","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.6"}}} -->
<p class="has-accent-6-color has-text-color" style="font-size:0.9375rem;line-height:1.6">[Short description]</p>
<!-- /wp:paragraph --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
