=== IndustryPress Toolkit ===
Contributors: smartmithilesh
Tags: ads, advertisement, share buttons, industrypress
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Advertisement Manager and share links for the IndustryPress theme.

== Description ==

IndustryPress Toolkit is the optional companion plugin of the IndustryPress theme. It adds two features that the WordPress.org theme guidelines treat as plugin territory:

* **Advertisement Manager**: ad code for every placement the theme provides: header banner, homepage top, between homepage sections (every N sections), Advertisement sections of the Homepage Builder, sidebar, before and after the article, between article paragraphs and above the footer. Each placement can be shown or hidden on desktop, tablet and mobile.
* **Share buttons**: plain share links on single posts for Facebook, X, LinkedIn, WhatsApp, Pinterest, Reddit and email.

All settings appear in the theme's dashboard (Appearance › IndustryPress › Advertisement Manager and Social Media). They are included in the theme's settings export and import and removed by its "Reset all settings" tool.

= Privacy =

The plugin makes no external requests and loads no scripts of its own. Share links are ordinary links: nothing is sent to a network until a visitor clicks one. Ad code you paste is output as you entered it, so any requests it makes are those of your ad network.

= Security =

Ad code can contain scripts. It is saved unfiltered only for users with the `unfiltered_html` capability (administrators on a single site). For everyone else, including administrators on multisite networks and sites that define `DISALLOW_UNFILTERED_HTML`, the code is limited to the HTML allowed in posts. Saving requires the `edit_theme_options` capability and a valid nonce.

== Installation ==

1. Upload the `industrypress-toolkit` folder to `/wp-content/plugins/`, or open Appearance › IndustryPress › Advertisement Manager and click "Activate IndustryPress Toolkit".
2. Activate the plugin.
3. Paste your ad code into Appearance › IndustryPress › Advertisement Manager.
4. For the header banner, place the Advertisement element in the Header Builder.

== Frequently Asked Questions ==

= Does it work without IndustryPress? =

No. The settings and placements are provided by the IndustryPress theme (or a child theme of it). With another theme the plugin does nothing and shows a notice on the Plugins screen.

= I used the header ad field of IndustryPress 1.0. =

On activation, the plugin moves that code into the Header banner placement.

= Can I add my own output at a placement? =

Yes. Hook into the theme's `industrypress_ad_slot` action, which receives the placement id and a context array.

== Changelog ==

= 1.0.0 =
* First release.
