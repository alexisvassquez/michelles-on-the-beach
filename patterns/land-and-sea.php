<?php
/**
 * Title: Land & sea
 * Slug: michelles-on-the-beach/land-and-sea
 * Categories: featured, columns
 * Keywords: steak, seafood, lobster, pasta, cards, land and sea
 * Viewport Width: 1440
 * Description: Ivory section with a serif heading and three photo cards: steaks (mahogany), lobster & seafood (maroon) and pasta (ink).
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_cards = array(
	array(
		'bg'    => 'mahogany',
		'photo' => __( 'Photo: prime steak, sliced, on a board', 'michelles-on-the-beach' ),
		'title' => __( 'USDA Prime Steaks', 'michelles-on-the-beach' ),
		'text'  => __( '[A sentence on the steak program: cuts, how they’re aged and cooked.]', 'michelles-on-the-beach' ),
		'link'  => __( 'See the cuts →', 'michelles-on-the-beach' ),
		'url'   => home_url( '/menu/#steaks' ),
	),
	array(
		'bg'    => 'accent-3',
		'photo' => __( 'Photo: whole lobster and snow crab legs on ice', 'michelles-on-the-beach' ),
		'title' => __( 'Lobster & Seafood', 'michelles-on-the-beach' ),
		'text'  => __( '[A sentence on the seafood: lobster, snow crab legs, raw bar, fresh catch.]', 'michelles-on-the-beach' ),
		'link'  => __( 'See the seafood →', 'michelles-on-the-beach' ),
		'url'   => home_url( '/menu/#seafood' ),
	),
	array(
		'bg'    => 'ink-2',
		'photo' => __( 'Photo: a plate of pasta', 'michelles-on-the-beach' ),
		'title' => __( 'Pasta', 'michelles-on-the-beach' ),
		'text'  => __( 'Classic pastas, from slow-simmered meat sauces to seafood favorites. Comforting, generous, and made to share.', 'michelles-on-the-beach' ),
		'link'  => __( 'See the pastas →', 'michelles-on-the-beach' ),
		'url'   => home_url( '/menu/#seafood' ),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"accent-2","textColor":"contrast","style":{"spacing":{"padding":{"top":"7rem","bottom":"7rem"},"blockGap":"3rem"}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-contrast-color has-accent-2-background-color has-text-color has-background" style="padding-top:7rem;padding-bottom:7rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"michelles-eyebrow","textColor":"accent-3"} -->
<p class="michelles-eyebrow has-accent-3-color has-text-color"><?php esc_html_e( 'Land & sea', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"michelles-serif-heading","style":{"typography":{"fontSize":"clamp(2.5rem, 5vw, 3.75rem)","lineHeight":"1.05"}}} -->
<h2 class="wp-block-heading michelles-serif-heading" style="font-size:clamp(2.5rem, 5vw, 3.75rem);line-height:1.05"><?php esc_html_e( 'Two kitchens’ worth of reasons to stay for dinner.', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"1.5rem","left":"1.5rem"}}}} -->
<div class="wp-block-columns alignwide">
<?php foreach ( $michelles_cards as $michelles_card ) : ?>
<!-- wp:column {"backgroundColor":"<?php echo esc_attr( $michelles_card['bg'] ); ?>","textColor":"text-light","style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-column has-text-light-color has-<?php echo esc_attr( $michelles_card['bg'] ); ?>-background-color has-text-color has-background"><!-- wp:cover {"dimRatio":0,"overlayColor":"ink-2","isUserOverlayColor":true,"minHeight":380,"minHeightUnit":"px","isDark":true,"className":"michelles-photo","layout":{"type":"constrained"}} -->
<div class="wp-block-cover michelles-photo" style="min-height:380px"><span aria-hidden="true" class="wp-block-cover__background has-ink-2-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","textColor":"accent-6","fontSize":"small"} -->
<p class="has-text-align-center has-accent-6-color has-text-color has-small-font-size"><?php echo esc_html( $michelles_card['photo'] ); ?></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.25rem","bottom":"2.25rem","left":"2.25rem","right":"2.25rem"},"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:2.25rem;padding-right:2.25rem;padding-bottom:2.25rem;padding-left:2.25rem"><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"2.75rem","lineHeight":"1"}}} -->
<h3 class="wp-block-heading" style="font-size:2.75rem;line-height:1"><?php echo esc_html( $michelles_card['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"text-soft","style":{"typography":{"lineHeight":"1.65","fontSize":"1rem"}}} -->
<p class="has-text-soft-color has-text-color" style="font-size:1rem;line-height:1.65"><?php echo esc_html( $michelles_card['text'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"michelles-more"} -->
<p class="michelles-more"><a href="<?php echo esc_url( $michelles_card['url'] ); ?>"><?php echo esc_html( $michelles_card['link'] ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
