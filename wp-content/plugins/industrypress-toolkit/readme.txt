=== IndustryPress Toolkit ===
Contributors: smartmithilesh
Tags: ads, advertisement, share buttons, industrypress
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Industry publishing, advertising, newsletter and sharing features for IndustryPress.

== Description ==

IndustryPress Toolkit is the optional companion plugin of the IndustryPress theme. Open Industry in the WordPress admin to manage events, companies, products, interviews, expert opinions, reports, digital editions and press releases. Each content type has a public archive. Use Publication details to add event dates, links, PDF URLs and sponsor names.

* [industry_list type="event" count="6"] lists dated upcoming events. Replace event with company, product, interview, opinion, report, edition or release.
* [industry_submit] gives signed-in contributors a plain text press release form. Submissions await editorial review.
* [industry_newsletter] links to your hosted signup page configured under Social Media. No subscriber list is stored locally.
* Import / Export offers six optional text examples, saved as drafts unless immediate publication is explicitly selected.

* **Advertisement Manager**: ad code for every placement the theme provides: header banner, homepage top, between homepage sections (every N sections), Advertisement sections of the Homepage Builder, sidebar, before and after the article, between article paragraphs and above the footer. Each placement can be shown or hidden on desktop, tablet and mobile.
* **Share buttons**: plain share links on single posts for Facebook, X, LinkedIn, WhatsApp, Pinterest, Reddit and email.

All settings appear in the theme's dashboard (Appearance › IndustryPress › Advertisement Manager and Social Media). They are included in the theme's settings export and import and removed by its "Reset all settings" tool.

= Privacy =

AdSense Auto ads are off by default. When configured and enabled, the Google advertising script contacts Google. Arrange consent before enabling it. The ipt_allow_adsense filter can suppress loading. Share links are ordinary links: nothing is sent to a network until a visitor clicks one. Ad code you paste is output as you entered it, so any requests it makes are those of your ad network.

= Security =

Ad code can contain scripts. It is saved unfiltered only for users with the `unfiltered_html` capability (administrators on a single site). For everyone else, including administrators on multisite networks and sites that define `DISALLOW_UNFILTERED_HTML`, the code is limited to the HTML allowed in posts. Saving requires the `edit_theme_options` capability and a valid nonce.

== Installation ==

1. Upload the `industrypress-toolkit` folder to `/wp-content/plugins/`, or open Appearance › IndustryPress › Advertisement Manager and click "Activate IndustryPress Toolkit".
2. Activate the plugin.
3. Paste your ad code into Appearance › IndustryPress › Advertisement Manager.
4. For the header banner, place the Advertisement element in the Header Builder.

== Frequently Asked Questions ==

= Does it work without IndustryPress? =

Publishing types remain registered with other themes. The settings dashboard, design integration and ad placements require IndustryPress or its child theme.

= I used the header ad field of IndustryPress 1.0. =

On activation, the plugin moves that code into the Header banner placement.

= Can I add my own output at a placement? =

Yes. Hook into the theme's `industrypress_ad_slot` action, which receives the placement id and a context array.

== Changelog ==

= 2.0.0 =
* Publishing archives, resources, moderated press releases, optional demo drafts, hosted newsletter links, sponsorship, floating share bar and opt-in Auto ads.

= 1.0.0 =
* First release.
