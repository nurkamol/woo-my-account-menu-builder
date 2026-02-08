=== Woo My Account Menu Builder ===
Contributors: nurkamol
Tags: woocommerce, my account, menu builder, custom endpoints, drag and drop
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
WC requires at least: 5.0
WC tested up to: 9.6
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Universal GUI builder for WooCommerce My Account menu — drag & drop, custom endpoints, icons, badges, role-based visibility, and white-label support.

== Description ==

**Woo My Account Menu Builder** gives you full control over the WooCommerce My Account navigation through an intuitive drag & drop interface.

= Core Features =

* Add, edit, delete, and duplicate menu items
* Custom endpoints with HTML/shortcode content
* External links alongside account pages
* Drag & drop reorder
* Open in same tab or new tab
* Live preview sidebar

= Icons =

* Dashicons (WordPress native)
* Font Awesome 6 (solid + regular)
* Visual icon picker with 36+ icons
* Manual icon class input

= Access Control =

* Role-based visibility per item
* Enable/disable without deleting
* Works with all default and custom roles

= Premium Features =

* Separators / dividers
* Static badges (New, Pro, Hot)
* Dynamic counters (order count, download count)
* Description / subtitle per item
* Custom CSS classes
* One-click item duplication

= Configuration =

* Export / Import JSON
* White-label mode (rename, rebrand, hide from Plugins list)
* Settings link on Plugins page

== Installation ==

1. Upload `woo-my-account-menu-builder` to `/wp-content/plugins/`
2. Activate through the Plugins menu
3. Go to **WooCommerce → Settings → My Account Menu** tab
4. Build your menu and click Save

You can also find a quick "Settings" link on the **Plugins** page next to the plugin name.

== Frequently Asked Questions ==

= Does this work with custom WooCommerce endpoints from other plugins? =
Yes. Any registered WooCommerce endpoint can be managed through the builder.

= Can I show different items to different user roles? =
Yes. Each item has role-based visibility controls.

= How do I migrate to another site? =
Export JSON, then Import JSON on the target site.

= My custom endpoint returns a 404. =
Go to Settings → Permalinks and click Save to flush rewrite rules.

== Changelog ==

= 1.1.0 =
* Added separators, badges, dynamic counters, descriptions, custom CSS classes
* Added duplicate item, auto-slug generation, white-label hide plugin
* Fixed: Endpoints now use proper slug in URL
* Fixed: New tab links work reliably
* Complete architecture rewrite

= 1.0.0 =
* Initial release
