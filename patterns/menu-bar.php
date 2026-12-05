<?php
/**
 * Title: Menu: cocktails & wine
 * Slug: michelles-on-the-beach/menu-bar
 * Categories: michelles-menu
 * Keywords: menu, bar, cocktails, wine, drinks
 * Viewport Width: 1440
 * Description: White section with two priced lists side by side: cocktails and wine by the glass.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_lists = array(
	__( 'Cocktails', 'michelles-on-the-beach' )         => array( '[Signature cocktail]', '[Signature cocktail]', '[Classic]', '[Classic]' ),
	__( 'Wine by the glass', 'michelles-on-the-beach' ) => array( '[Cabernet]', '[Red]', '[Chardonnay]', '[Sparkling]' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"cocktails","align":"full","backgroundColor":"accent-5","textColor":"contrast","style":{"spacing":{"padding":{"top":"5.5rem","bottom":"5.5rem"}}},"layout":{"type":"constrained"}} -->
<section id="cocktails" class="wp-block-group alignfull has-contrast-color has-accent-5-background-color has-text-color has-background" style="padding-top:5.5rem;padding-bottom:5.5rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"4rem","left":"6rem"}}},"layout":{"type":"grid","minimumColumnWidth":"26rem"}} -->
<div class="wp-block-group alignwide">
<?php foreach ( $michelles_lists as $michelles_title => $michelles_list ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"border":{"bottom":{"color":"var:preset|color|accent-3","width":"2px"}},"spacing":{"padding":{"bottom":"0.875rem"}},"typography":{"fontSize":"2.5rem"}}} -->
<h2 class="wp-block-heading" style="border-bottom-color:var(--wp--preset--color--accent-3);border-bottom-width:2px;padding-bottom:0.875rem;font-size:2.5rem"><?php echo esc_html( $michelles_title ); ?></h2>
<!-- /wp:heading -->
	<?php
	foreach ( $michelles_list as $michelles_name ) {
		michelles_the_menu_item( $michelles_name, '[$00]', '[Ingredients / region]' );
	}
	?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
