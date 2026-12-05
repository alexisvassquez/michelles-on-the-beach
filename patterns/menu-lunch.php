<?php
/**
 * Title: Menu: lunch
 * Slug: michelles-on-the-beach/menu-lunch
 * Categories: michelles-menu
 * Keywords: menu, lunch, sandwiches, salads, midday
 * Viewport Width: 1440
 * Description: White section with the lunch heading, serving hours, and two priced lists side by side.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;

$michelles_lists = array(
	__( 'Starters & salads', 'michelles-on-the-beach' )   => array( '[Starter]', '[Starter]', '[Salad]', '[Salad]' ),
	__( 'Sandwiches & plates', 'michelles-on-the-beach' ) => array( '[Sandwich]', '[Sandwich]', '[Lunch plate]', '[Lunch plate]' ),
);
?>
<!-- wp:group {"tagName":"section","anchor":"lunch-menu","align":"full","backgroundColor":"accent-5","textColor":"contrast","style":{"spacing":{"padding":{"top":"5.5rem","bottom":"5.5rem"},"blockGap":"3.5rem"}},"layout":{"type":"constrained"}} -->
<section id="lunch-menu" class="wp-block-group alignfull has-contrast-color has-accent-5-background-color has-text-color has-background" style="padding-top:5.5rem;padding-bottom:5.5rem"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"typography":{"fontSize":"3.25rem","lineHeight":"1"}}} -->
<h2 class="wp-block-heading" style="font-size:3.25rem;line-height:1"><?php esc_html_e( 'Lunch', 'michelles-on-the-beach' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"michelles-serif-heading","textColor":"accent-3","style":{"typography":{"fontSize":"1.375rem","fontStyle":"italic"}}} -->
<p class="michelles-serif-heading has-accent-3-color has-text-color" style="font-size:1.375rem;font-style:italic"><?php esc_html_e( '[Served daily, 00:00 – 00:00]', 'michelles-on-the-beach' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":{"top":"4rem","left":"6rem"}}},"layout":{"type":"grid","minimumColumnWidth":"26rem"}} -->
<div class="wp-block-group alignwide">
<?php foreach ( $michelles_lists as $michelles_title => $michelles_list ) : ?>
<!-- wp:group {"style":{"spacing":{"blockGap":"1.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"border":{"bottom":{"color":"var:preset|color|accent-3","width":"2px"}},"spacing":{"padding":{"bottom":"0.875rem"}},"typography":{"fontSize":"2.5rem"}}} -->
<h3 class="wp-block-heading" style="border-bottom-color:var(--wp--preset--color--accent-3);border-bottom-width:2px;padding-bottom:0.875rem;font-size:2.5rem"><?php echo esc_html( $michelles_title ); ?></h3>
<!-- /wp:heading -->
	<?php
	foreach ( $michelles_list as $michelles_name ) {
		michelles_the_menu_item( $michelles_name, '[$00]', '[Ingredients]' );
	}
	?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
