<?php
/**
 * Title: Menu page
 * Slug: michelles-on-the-beach/menu-page
 * Categories: michelles-menu
 * Keywords: menu, page, starter, lunch, dinner, bar, tabs
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1440
 * Description: The full menu page: intro with Lunch / Dinner / Bar tabs, one panel per tab, and the advisory band.
 *
 * @package michelles-on-the-beach
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:pattern {"slug":"michelles-on-the-beach/menu-intro"} /-->

<!-- wp:group {"anchor":"lunch","align":"full","className":"michelles-tab-panel","metadata":{"name":"Lunch tab"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div id="lunch" class="wp-block-group alignfull michelles-tab-panel"><!-- wp:pattern {"slug":"michelles-on-the-beach/menu-lunch"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"dinner","align":"full","className":"michelles-tab-panel","metadata":{"name":"Dinner tab"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div id="dinner" class="wp-block-group alignfull michelles-tab-panel"><!-- wp:pattern {"slug":"michelles-on-the-beach/menu-dinner-nav"} /-->
<!-- wp:pattern {"slug":"michelles-on-the-beach/menu-raw-bar"} /-->
<!-- wp:pattern {"slug":"michelles-on-the-beach/menu-steaks"} /-->
<!-- wp:pattern {"slug":"michelles-on-the-beach/menu-seafood"} /-->
<!-- wp:pattern {"slug":"michelles-on-the-beach/menu-starters-sides"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"bar","align":"full","className":"michelles-tab-panel","metadata":{"name":"Bar tab"},"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div id="bar" class="wp-block-group alignfull michelles-tab-panel"><!-- wp:pattern {"slug":"michelles-on-the-beach/menu-bar"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"michelles-on-the-beach/menu-advisory"} /-->
