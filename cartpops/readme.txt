=== CartPops – WooCommerce Side Cart, Cart Drawer & Cart Popup ===
Contributors: cartpops, freemius
Tags: side cart, cart drawer, floating cart, woocommerce side cart, add to cart popup
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 2.0.21
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A fast WooCommerce side cart and cart drawer with coupons and upsells. Pro adds a free shipping bar, rewards, bundles and analytics.

== Description ==

**[Try the live demo](https://cartpops.com/demo/)** and add a product to see the cart drawer in action.

CartPops adds a slide-out side cart to your WooCommerce store, so shoppers no longer have to visit the cart page. Shoppers add a product, see their cart slide in, change quantities, apply a coupon and head straight to checkout, all without a page reload.

The drawer is light: no jQuery, and its styles and scripts only load where they are needed. It works with block themes, classic themes and the popular page builders.

= What you get for free =

* **Slide-out side cart.** The cart drawer opens as an add to cart popup when a product is added, including from the product page, or only when the shopper clicks the cart. Quantities, removals, totals and coupons update in place.
* **Floating cart launcher.** A floating cart icon with a live item count, like a mini cart that is always in reach. Place it anywhere with the Cart Launcher block or the `[cartpops_launcher]` shortcode, or let it appear automatically.
* **Upsells and cross-sells.** Suggest products inside the drawer from your cross-sells, upsells or related products, with a random fallback so the section is never empty.
* **Coupon form.** Shoppers apply and remove coupons right in the drawer. On small phone screens it folds into a "Have a coupon?" link.
* **Design that matches your store.** Start from a preset, then fine-tune 24+ colors, separate dark mode colors, button text and layout with a live preview. Add your own CSS when you need it.
* **Blocks and classic themes.** Cart Drawer and Cart Launcher blocks for the Site Editor, and automatic rendering on classic themes.
* **Settings import and export.** Copy your setup from a staging site to your live store in a few clicks.

= What Pro adds =

[CartPops Pro](https://cartpops.com/pricing) turns the drawer into a place where orders grow.

* **Free shipping bar and rewards.** A progress bar shows how close the shopper is to free shipping, read straight from your WooCommerce shipping zones. Add reward tiers that unlock a discount or a free gift as the cart grows.
* **Shipping calculator.** Shoppers can estimate shipping inside the drawer.
* **Bundle builder.** Offer "frequently bought together" products with an automatic bundle discount.
* **Smart add-ons.** Offer extras such as shipping protection, gift wrapping or priority handling, added to the order as a fee.
* **Smart Bar.** Show messages, a cart expiry timer or a product spotlight at the top of the drawer, based on cart total, products or categories.
* **Hand-picked recommendations.** Choose exactly which products to recommend, in your own order.
* **Conversion analytics.** See what the drawer, bundles, add-ons and Smart Bar add to your revenue.
* **Second drawer button.** Add a "Continue shopping", "View cart" or custom link next to Checkout.
* **Elementor cart widget.** Place the launcher with Elementor.

Every Pro plan includes every Pro feature. Plans differ only in the number of sites.

= Works with your setup =

CartPops is tested with the WooCommerce Cart and Checkout blocks and supports High-Performance Order Storage (HPOS). It works alongside themes and builders such as Storefront, Astra, Kadence, Blocksy, GeneratePress, Flatsome, Divi, Elementor and Bricks, and translation plugins such as WPML, Polylang and TranslatePress.

= For developers =

CartPops has PHP hooks and filters for its drawer markup, a `cartpops:open` JavaScript event, and a REST API for its settings. See the [developer docs](https://docs.cartpops.com) for the full list.

Source code: Authored JavaScript, JSX and SCSS are bundled edition-by-edition in this plugin package.
Build instructions: See BUILDING.md in the plugin root for the exact locked build commands.

== Installation ==

1. Make sure WooCommerce is installed and active.
2. In WordPress, go to Plugins → Add New, search for "CartPops", then install and activate it.
3. Go to WooCommerce → CartPops to set up the drawer, launcher and recommendations.
4. On a classic theme, the drawer and launcher appear automatically. On a block theme, add the Cart Drawer and Cart Launcher blocks in the Site Editor.

To upgrade to Pro, install the CartPops Pro plugin from your purchase email and activate your license.

== Frequently Asked Questions ==

= Does CartPops require WooCommerce? =

Yes. CartPops needs WooCommerce 9.0 or newer, WordPress 6.5 or newer and PHP 8.1 or newer.

= Does it work with my theme? =

CartPops works with block themes and classic themes. On classic themes the drawer and launcher appear automatically; on block themes you add them with blocks. If something looks off, you can adjust it with custom CSS or contact support.

= Does it work with the WooCommerce Cart and Checkout blocks? =

Yes. The drawer stays in sync with block-based carts and checkout.

= Will CartPops slow down my store? =

The drawer does not need jQuery, and its files load only on pages where the drawer can appear. Cart changes happen in place, without reloading the page.

= Can shoppers still use the regular cart page? =

Yes. The cart page keeps working. You can choose whether adding a product opens the drawer, and Pro lets you add a "View cart" button to the drawer.

= Is CartPops compatible with High-Performance Order Storage (HPOS)? =

Yes.

= What is the difference between Free and Pro? =

Free gives you the full cart drawer, launcher, coupons, design options and recommendations from your cross-sells and upsells. Pro adds the shipping and rewards meter, shipping calculator, bundles, add-ons, Smart Bar, hand-picked recommendations and analytics. See [cartpops.com/pricing](https://cartpops.com/pricing).

= What happens to my settings if I deactivate or delete CartPops? =

They are kept. Deactivating or deleting the plugin keeps your settings, analytics and license, so reinstalling picks up where you left off. To remove all CartPops data when you delete the plugin, first add `define( 'CARTPOPS_ALLOW_PERMANENT_DATA_PURGE', true );` to your `wp-config.php` file.

= I'm upgrading from CartPops 1.x. What changes? =

Your settings, styling and license carry over. Version 2 is built around the cart drawer: the old popup and top bar cart layouts are gone, and the Smart Bar now lives inside the drawer (Pro). Version 1 automation rules and custom JavaScript no longer run. Back up your site and try the update on a staging copy first.

== Screenshots ==

1. The slide-out cart drawer, launcher and added-to-cart notice.
2. Design presets with live preview, plus product recommendations in the drawer.
3. Pro cart rewards for free shipping, free gifts and discounts, with bundles.
4. Pro Smart Bar rules and Smart Add-ons such as shipping protection and gift wrapping.

== Changelog ==

= 2.0.21 =
* Fix: The cart launcher keeps its CartPops colours, shape and size at all times, instead of sometimes showing the theme's button style (for example Hello Elementor's pink-red border) when a theme or optimisation plugin loads its styles later.
* Fix: in Pro with Polylang, translated add-on names and descriptions and the bundle heading no longer switch back to the store's default language when the cart drawer refreshes.
* Fix: with TranslatePress, screen readers now hear the translated product name on the cart drawer's recommendation buttons.
* Fix: with Polylang, product recommendations and cart texts in the cart drawer now stay in the shopper's language after the cart changes, with translated button labels.
* Fix: On sites that run WordPress on SQLite, such as WordPress Playground, CartPops now explains that it needs a MySQL or MariaDB database instead of showing a general pause.
* Fix: in Pro with TranslatePress, the free shipping meter messages, add-on names and descriptions, bundle heading and notification bar texts in the cart drawer can now be translated and stay in the shopper's language.
* Fix: with TranslatePress, the cart drawer's recommendations heading now stays in the shopper's language instead of switching back to English once the page has loaded.
* Fix: with Polylang, cart items in the cart drawer now stay in the shopper's language after adding a product from a shop or category page.

= 2.0.20 =
* Fix: in Pro on multisite, the post and page editor on a site with its own domain no longer loads WordPress styles from the main site's domain, which could leave the editor unstyled.

= 2.0.19 =
* Fix: while CartPops is paused, the cart launcher shortcode in your header or pages shows nothing instead of its raw text.
* Fix: if an old CartPops 1 plugin is still active beside CartPops 2, for example after replacing the files by upload, it is now switched off the next time you open the admin, so CartPops 2 can run.

= 2.0.18 =
* Improved: when a shopper adds a product from a shop page or a product page, the cart drawer now opens straight away with a loading bar and fills in once the product is added, instead of staying closed until the store answers.
* Fix: in Pro, adding to the cart is quicker on slow hosting when the free shipping bar, add-ons, notification bar and bundles are all switched off.
* Improved: after adding to cart on a product page, the cart drawer shows the product as soon as the store confirms the add, which is several seconds sooner on slow hosting.
* Improved: removing a product from the cart drawer finishes updating sooner on slow hosting.
* Fix: on WordPress 6.5, CartPops → Settings no longer shows a blank page, and the CartPops blocks show up in the editor again.
* Fix: Activating CartPops 2 while an older CartPops 1 plugin was still active left the store paused. CartPops 2 now turns off the old copy for you, and otherwise tells you exactly which plugin to deactivate.

= 2.0.17 =
* Fix: CartPops Pro no longer stays paused with "upgrade_failed (pro_upgrade_incomplete)" after an update on stores with an older MySQL database.
* Fix: Stores updated from CartPops 1 no longer slow down every page view by re-checking their saved CartPops 1 settings.

= 2.0.16 =
* Fix: on some stores updated from version 1, CartPops re-checked the finished update on every page that was not served from cache, slowing those pages down.
* Fix: in Pro, pages no longer slow down on stores with many scheduled background tasks, because CartPops stopped re-checking all of them on every page view.

= 2.0.15 =
* Fix: on classic themes the cart drawer could show "requestFailed", ignore quantity changes or removals, and fall out of step with the cart, mostly on pages served from a page cache. Failed cart actions now always show a readable message.
* Fix: Pages no longer load slowly on stores updated from CartPops 1, especially stores with many other plugins installed.
* Fix: In Firefox, the cart drawer and cart buttons work again on classic themes when the page also has an embed like a newsletter form or captcha that loads before the cart.
* Fix: on an empty cart the cart button no longer flashes a "0" while the page loads. With "Hide when cart is empty" on, the button now stays hidden on cached pages until the shopper's cart has been read.
* Fix: on pages served from a full page cache, a shopper with items in the cart no longer sees a "0" on the cart button while their cart loads. The button shows without a count until the real count is known.
* Fix: on busy stores updated from version 1 with reviewed custom JavaScript, the cart drawer could be missing on some pages and a "CartPops is paused" notice could come and go. In Pro, features such as analytics could also stop on those pages.
* Fix: in Pro, a brief moment when your licence could not be checked no longer pauses CartPops on stores updated from version 1. If Pro keeps failing to start for 10 minutes, the "CartPops is paused" notice still appears.

= 2.0.14 =
* Fix: On multisite networks, CartPops no longer pauses every site when WordPress has saved duplicate copies of the same network setting. When CartPops does pause, the admin notice now shows a reason code to send to support.
* Fix: The cart drawer no longer shows an empty cart when another plugin or custom code loads the cart very early on the page. It now shows the items in the cart, or an error message if the cart cannot be read.
* Fix: CartPops no longer stays paused after updating on stores whose database tables have no prefix, so the cart drawer shows again.
* Fix: CartPops Pro no longer stays paused after you update from version 1 when a CartPops Pro setting from version 1 could not be carried over exactly. Once your Pro license is active, the update finishes by itself and your original settings are kept.
* Fix: the cart and checkout no longer show a critical error in CartPops Pro when another plugin changes how product quantities are displayed.

= 2.0.13 =
* Fix: when several visitors loaded the site at the same moment right after an update, some pages could show the cart launcher as plain text like `[cartpops_cart_launcher]` and miss the cart drawer.
* Fix: on sites with page caching, the cart drawer no longer sends two extra requests on every page view for visitors with an empty cart, and no longer loads recommendations while they are switched off. This reduces the load on busy stores.

= 2.0.12 =
* Fix: The cart drawer no longer shows "Request failed" with an empty item list when another plugin loads the cart early, such as delivery-slot plugins.

= 2.0.11 =
* Fix: The cart launcher keeps the colours set in CartPops when it is hovered or tapped, instead of switching to the theme's button colour (for example the pink-red of Hello Elementor).
* Fix: Updating from CartPops 1 could stay paused on some older databases. The update now finishes, and the default free shipping messages are carried over without their emoji on those sites.

= 2.0.10 =
* Improved: Updated Freemius SDK to the latest version.

= 2.0.9 =
* Fix: On a WordPress multisite where CartPops Pro is activated on a single site, Pro features stayed locked even though the license showed as active.

= 2.0.8 =
* Fix: On stores using LiteSpeed Cache or another server cache, the cart drawer could say the cart was empty right after a product was added, while the cart page showed it. The drawer now always shows the shopper's own cart.

= 2.0.7 =
* Fix: On some older sites, the update from version 1 stopped with "upgrade_failed (normalization_read)" or "(settings_migration_failed)" because of how the site's database handles special characters. The update now finishes by itself.

= 2.0.6 =
* Improved: When CartPops cannot finish updating because the site's database tables use the older MyISAM format, the notice now says so and explains how to convert them, and Tools → Site Health → Info shows the database format and the exact reason for any failed update.
* Improved: The CartPops details in Tools → Site Health → Info, the paused-notice help line and the new database notices are now translated into all 44 languages.
* Fix: When the cart drawer only shows "Request failed" because the site's database tables use the older MyISAM format, WordPress admin now shows a notice explaining how to fix it. The update notice now says to convert all tables, not just two.

= 2.0.5 =
* Improved: When CartPops is paused after an update, the notice now names the step that failed, and Tools → Site Health → Info has a CartPops section with the details support needs, ready to copy.

= 2.0.4 =
* Improved: The update notices and the "See which settings" list added in 2.0.3 are now translated into all 44 languages.

= 2.0.3 =
* Improved: After updating from CartPops 1.5, the upgrade notice names any settings that could not be carried over and links to help, and administrators can see and copy their old custom JavaScript before continuing.
* Fix: Stores updating from CartPops 1.5 no longer stay paused when an old setting can't be carried over. That setting uses its default, and stores that were paused start working again on their own.

= 2.0.2 =
* Improved: Changing the cart in the drawer makes fewer background requests.

= 2.0.1 =
* Fix: Cart buttons and theme code built for CartPops 1.x open the cart drawer again, including links with the `cpops-toggle-drawer` class. This older method still works but is deprecated; your browser console shows a notice with the replacement.
* Fix: Some stores updating from CartPops 1.x stayed paused after the update, with no CartPops menu. CartPops now finishes the update by itself and keeps your original settings; Pro stores need an active license.
* Improved: the WordPress.org plugin page now describes everything CartPops 2.0 does, and the settings location is corrected to WooCommerce → CartPops.

= 2.0.0 =
* Important: CartPops 2.0 needs PHP 8.1 or newer, WordPress 6.5 or newer and WooCommerce 9.0 or newer. Back up your site before updating from version 1.
* Important: updating keeps your settings, styling and license. Settings that version 2 can no longer use are kept in your database, so nothing is lost.
* Important: custom JavaScript added in version 1 no longer runs. If your site has some, CartPops pauses and asks a site administrator to review it in the WordPress dashboard before it continues.
* New: a rebuilt slide-out cart drawer, plus Cart Drawer and Cart Launcher blocks for the Site Editor.
* New: adding to cart on a product page opens the cart drawer without reloading the page. You can turn this off in CartPops → Advanced.
* New: product recommendations inside the drawer, based on your cross-sells, upsells or related products.
* New in Pro: Free Shipping Meter block and reward tiers that add free gifts or discounts as the cart grows.
* New in Pro: bundle builder with automatic bundle discounts, and smart add-ons.
* New in Pro: Smart Bar in the drawer for notices, product spotlights and discounts.
* New in Pro: conversion analytics dashboard.
* Improved: choosing products and categories, setting up rewards, keyboard navigation and applying coupons.
* Improved: applying a design preset can be undone in one step, and resetting settings updates the editor straight away.
* Improved: works with WooCommerce High-Performance Order Storage and the Cart and Checkout blocks.
* Removed: the beta popup and top bar cart layouts, and the separate notification pop-up and top bar.
* Removed: automation rules from version 1 no longer run. They stay in your database but are not converted.
* Changed: in Pro, the free shipping meter is a horizontal bar; the circular style is gone.
* Changed: deactivating or deleting CartPops keeps your settings and data.

= 1.5.45 =
* Earlier releases: see https://docs.cartpops.com/changelog

== Upgrade Notice ==

= 2.0.3 =
Fixes stores that stayed paused after updating from CartPops 1.5. Paused stores start working again by themselves; no action needed.

= 2.0.0 =
CartPops 2.0 needs PHP 8.1+, WordPress 6.5+ and WooCommerce 9.0+. Back up first. Settings and license carry over; version 1 popup and top bar layouts, automation rules and custom JavaScript no longer run.
