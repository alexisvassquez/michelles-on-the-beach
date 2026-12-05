<?php
/**
 * Title: Menu: lobster & seafood
 * Slug: michelles-on-the-beach/menu-seafood
 * Categories: michelles-menu
 * Keywords: menu, lobster, snow crab, seafood, fish
 * Viewport Width: 1440
 * Description: Ivory section with two maroon feature cards (whole lobster, snow crab) and a priced seafood list.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_features = array(
	array( __( 'Whole lobster', 'michelles-on-the-beach' ), __( '[Size range, preparation options]', 'michelles-on-the-beach' ), __( 'Photo: whole lobster', 'michelles-on-the-beach' ) ),
	array( __( 'Snow crab legs', 'michelles-on-the-beach' ), __( '[By the pound / cluster, served with drawn butter]', 'michelles-on-the-beach' ), __( 'Photo: snow crab legs', 'michelles-on-the-beach' ) ),
);

$michelles_items = array(
	array( __( 'Lobster tail', 'michelles-on-the-beach' ), '[$00]', '[Size, broiled or grilled]' ),
	array( __( 'Surf & turf', 'michelles-on-the-beach' ), '[$00]', '[Cut + lobster tail]' ),
	array( '[Fresh catch]', '[MP]', '[Preparation]' ),
	array( '[Seafood entrée]', '[$00]', '[Short description]' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"seafood","align":"full","backgroundColor":"accent-2","textColor":"contrast","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"},"blockGap":"2.75rem"}},"layout":{"type":"constrained"}} -->
<section id="seafood" class="wp-block-group alignfull has-contrast-color has-accent-2-background-color has-text-color has-background" style="padding-top:6rem;padding-bottom:6rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"michelles-eyebrow","textColor":"accent-3"} -->
<p class="michelles-eyebrow has-accent-3-color has-text-color"><?php esc_html_e( 'From the water', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(3.25rem, 7vw, 5.5rem)","lineHeight":"0.95"}}} -->
<h2 class="wp-block-heading" style="font-size:clamp(3.25rem, 7vw, 5.5rem);line-height:0.95"><?php esc_html_e( 'Lobster & seafood', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"grid","minimumColumnWidth":"30rem"}} -->
<div class="wp-block-group alignwide">
<?php foreach ( $michelles_features as $michelles_feature ) : ?>
<!-- wp:group {"tagName":"article","backgroundColor":"accent-3","textColor":"text-light","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"grid","minimumColumnWidth":"14rem"}} -->
<article class="wp-block-group has-text-light-color has-accent-3-background-color has-text-color has-background"><!-- wp:cover {"dimRatio":0,"overlayColor":"accent-2","isUserOverlayColor":true,"minHeight":280,"minHeightUnit":"px","className":"michelles-photo michelles-photo--light","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-light michelles-photo michelles-photo--light" style="min-height:280px"><span aria-hidden="true" class="wp-block-cover__background has-accent-2-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","textColor":"accent-4","fontSize":"small"} -->
<p class="has-text-align-center has-accent-4-color has-text-color has-small-font-size"><?php echo esc_html( $michelles_feature[2] ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"2rem","bottom":"2rem","left":"2rem","right":"2rem"},"blockGap":"0.75rem"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-group" style="padding-top:2rem;padding-right:2rem;padding-bottom:2rem;padding-left:2rem"><!-- wp:heading {"level":3,"className":"michelles-serif-heading","style":{"typography":{"fontSize":"2.25rem","lineHeight":"1.1"}}} -->
<h3 class="wp-block-heading michelles-serif-heading" style="font-size:2.25rem;line-height:1.1"><?php echo esc_html( $michelles_feature[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"text-soft","style":{"typography":{"fontSize":"0.9375rem","lineHeight":"1.6"}}} -->
<p class="has-text-soft-color has-text-color" style="font-size:0.9375rem;line-height:1.6"><?php echo esc_html( $michelles_feature[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontFamily":"big-shoulders-display","style":{"typography":{"fontSize":"1.5rem","fontWeight":"800"}}} -->
<p class="has-big-shoulders-display-font-family" style="font-size:1.5rem;font-weight:800"><?php esc_html_e( '[Market price]', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"1.625rem","left":"5rem"}}},"layout":{"type":"grid","minimumColumnWidth":"26rem"}} -->
<div class="wp-block-group alignwide">
<?php
foreach ( $michelles_items as $michelles_item ) {
	michelles_the_menu_item( $michelles_item[0], $michelles_item[1], $michelles_item[2] );
}
?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
