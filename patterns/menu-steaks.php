<?php
/**
 * Title: Menu: USDA Prime steaks
 * Slug: michelles-on-the-beach/menu-steaks
 * Categories: michelles-menu
 * Keywords: menu, steak, filet, ribeye, surf and turf
 * Viewport Width: 1440
 * Description: Mahogany section with a card per cut (weight, name, note, price) and a surf & turf add-ons row.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_cuts = array(
	array( __( 'Filet mignon', 'michelles-on-the-beach' ), '[00 oz]' ),
	array( __( 'New York strip', 'michelles-on-the-beach' ), '[00 oz]' ),
	array( __( 'Ribeye', 'michelles-on-the-beach' ), '[00 oz]' ),
	array( __( 'Porterhouse', 'michelles-on-the-beach' ), '[00 oz]' ),
	array( __( 'Tomahawk', 'michelles-on-the-beach' ), __( '[00 oz] · for two', 'michelles-on-the-beach' ) ),
);

$michelles_addons = array(
	__( 'Add lobster tail [$00]', 'michelles-on-the-beach' ),
	__( 'Add snow crab [$00]', 'michelles-on-the-beach' ),
	__( 'Add [topping] [$00]', 'michelles-on-the-beach' ),
	__( '[Sauce options]', 'michelles-on-the-beach' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"steaks","align":"full","backgroundColor":"mahogany","textColor":"text-light","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem"},"blockGap":"2.75rem"}},"layout":{"type":"constrained"}} -->
<section id="steaks" class="wp-block-group alignfull has-text-light-color has-mahogany-background-color has-text-color has-background" style="padding-top:6rem;padding-bottom:6rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"1rem","left":"3rem"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"michelles-eyebrow","textColor":"accent-1"} -->
<p class="michelles-eyebrow has-accent-1-color has-text-color"><?php esc_html_e( 'USDA Prime', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"clamp(3.25rem, 7vw, 5.5rem)","lineHeight":"0.95"}}} -->
<h2 class="wp-block-heading" style="font-size:clamp(3.25rem, 7vw, 5.5rem);line-height:0.95"><?php esc_html_e( 'The steaks', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"text-soft","style":{"layout":{"selfStretch":"fixed","flexSize":"440px"},"typography":{"fontSize":"1rem","lineHeight":"1.65"}}} -->
<p class="has-text-soft-color has-text-color" style="font-size:1rem;line-height:1.65"><?php esc_html_e( '[How the steaks are sourced, aged and cooked — e.g. broiler temp, seasoning, butter.]', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"grid","minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group alignwide">
<?php foreach ( $michelles_cuts as $michelles_cut ) : ?>
<!-- wp:group {"tagName":"article","className":"michelles-steak-card","backgroundColor":"base","textColor":"contrast","style":{"border":{"top":{"color":"var:preset|color|accent-3","width":"3px"}},"spacing":{"padding":{"top":"1.75rem","bottom":"1.75rem","left":"1.5rem","right":"1.5rem"},"blockGap":"0.625rem"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
<article class="wp-block-group michelles-steak-card has-contrast-color has-base-background-color has-text-color has-background" style="border-top-color:var(--wp--preset--color--accent-3);border-top-width:3px;padding-top:1.75rem;padding-right:1.5rem;padding-bottom:1.75rem;padding-left:1.5rem"><!-- wp:paragraph {"className":"michelles-label","textColor":"accent-4"} -->
<p class="michelles-label has-accent-4-color has-text-color"><?php echo esc_html( $michelles_cut[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"michelles-serif-heading","style":{"typography":{"fontSize":"1.875rem","lineHeight":"1.1"}}} -->
<h3 class="wp-block-heading michelles-serif-heading" style="font-size:1.875rem;line-height:1.1"><?php echo esc_html( $michelles_cut[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4","style":{"layout":{"selfStretch":"fill"},"typography":{"fontSize":"0.875rem","lineHeight":"1.55"}}} -->
<p class="has-accent-4-color has-text-color" style="font-size:0.875rem;line-height:1.55"><?php esc_html_e( '[Short note on the cut]', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"accent-3","fontFamily":"big-shoulders-display","style":{"typography":{"fontSize":"1.625rem","fontWeight":"800"}}} -->
<p class="has-accent-3-color has-text-color has-big-shoulders-display-font-family" style="font-size:1.625rem;font-weight:800">[$00]</p>
<!-- /wp:paragraph --></article>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","textColor":"text-soft","style":{"border":{"top":{"color":"var:preset|color|accent-4","width":"1px"}},"spacing":{"padding":{"top":"1.5rem"},"blockGap":{"top":"0.75rem","left":"2.5rem"}},"typography":{"fontSize":"0.9375rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide has-text-soft-color has-text-color" style="border-top-color:var(--wp--preset--color--accent-4);border-top-width:1px;padding-top:1.5rem;font-size:0.9375rem"><!-- wp:paragraph {"className":"michelles-label","textColor":"accent-1"} -->
<p class="michelles-label has-accent-1-color has-text-color"><?php esc_html_e( 'Make it surf & turf', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->
<?php foreach ( $michelles_addons as $michelles_addon ) : ?>

<!-- wp:paragraph -->
<p><?php echo esc_html( $michelles_addon ); ?></p>
<!-- /wp:paragraph -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
