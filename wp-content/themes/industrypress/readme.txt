=== IndustryPress ===
Contributors: smartmithilesh
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A fast, accessible news and magazine theme with a complete theme options dashboard.

== Description ==

IndustryPress provides responsive editorial layouts for newsrooms, magazines and industry publications. All theme settings are in one dashboard under Appearance › IndustryPress:

* Dashboard: theme status, quick actions and links to every settings page, with a search across all settings.
* General: site layout (full width or boxed), container width, sidebar position, back-to-top button.
* Header Builder: drag-and-drop elements into three rows (top bar, main, navigation), each with left, center and right zones, and choose whether each element shows on desktop, tablet and mobile. Sticky header, mobile header and search options.
* Footer Builder: one to four widget columns with adjustable widths, footer menu, social links and copyright text.
* Homepage Builder: build the front page from sections such as Breaking News, Featured News, Latest News, Hero, Category, Trending, Popular, Most Commented, Editors' Picks, Video, Sponsored, Custom HTML and Advertisement. Each section has its own layout, post source, number of posts and card style. Sections can be reordered, duplicated and disabled.
* Layout, Blog, Single Post and Archive: post layouts (grid, list, compact and others), card styles, columns per device, post meta, pagination or "load more", article layouts, related posts, author box and post navigation.
* Typography: system font stacks only (no font requests), with sizes for desktop, tablet and mobile.
* Colors & Styling: colors stored as CSS custom properties, color presets, and light, dark or automatic color mode.
* Social Media: profile links with rel="me noopener noreferrer".
* Performance: deferring the theme's own scripts, loading block styles only when used, skipping heavy homepage sections and turning off animations. No WordPress core feature is disabled, and nothing interferes with caching or optimization plugins.
* Import / Export: download all settings as a JSON file and import them on another site.
* Tools: reset a page, or every setting, to the defaults.
* Documentation: how each part works.

Most settings also appear in Appearance › Customize for a live preview.

The theme does not create SEO metadata, schemas, analytics, tracking, custom post types or sitemaps. SEO plugins remain responsible for their own metadata and structured data. It makes no requests to third-party services.

= IndustryPress Toolkit (optional) =

The Advertisement Manager and share buttons are provided by the optional IndustryPress Toolkit plugin, because the WordPress.org theme guidelines treat them as plugin territory. Without the plugin, the theme still provides every ad placement through the `industrypress_ad_slot` action and the Header Banner widget area.

== Installation ==

1. Upload the IndustryPress folder to `/wp-content/themes/` or install it through Appearance › Themes.
2. Activate IndustryPress.
3. Open Appearance › IndustryPress.
4. Create menus under Appearance › Menus and assign them to the Primary, Secondary and Footer Navigation locations.
5. Build your front page under Appearance › IndustryPress › Homepage Builder. While the builder is enabled, its sections are shown on the site's front page, whether Settings › Reading shows your latest posts or a static page.

== Frequently Asked Questions ==

= I used IndustryPress 1.0. Are my settings kept? =

Yes. The accent color, breaking-news visibility, featured category, number of latest posts and header ad code are moved into the new settings automatically.

= Can I use this theme with an SEO plugin? =

Yes. IndustryPress does not output SEO metadata or structured data that could conflict with SEO plugins.

= Does the theme require plugins? =

No. IndustryPress Toolkit is optional.

= Can I extend the dashboard from a child theme or plugin? =

Yes. See docs/theme-options.md for the settings schema, field types and hooks.

== Changelog ==

= 2.0.0 =
* Publication design presets, responsive previews, reader tools, dark mode switch, archive filters, infinite scrolling, gallery and carousel layouts.

= 1.3.0 =
* Optional category post previews in the desktop primary navigation, with adjustable post count and thumbnails.

= 1.2.2 =
* Live search now supports WordPress Search blocks, widget areas and dynamically inserted site search fields.

= 1.2.1 =
* Adds keyboard-accessible live suggestions to theme search forms. Toggle suggestions in Header Builder.

= 1.2.0 =
* Header Builder now controls primary menu states, item padding, dropdowns and mobile menu styling.
* Footer Builder adds column spacing, heading size and capitalization, and link hover color.
* Homepage Builder adds per-section card appearance, image size and spacing.
* Single Post Settings adds reading progress, author avatars and author archive links.
* Colors & Styling adds an editable device dark palette.
* Fixed font weight validation, section colors, dark link contrast and parent stylesheet loading under child themes.

= 1.1.0 =
* New Theme Options dashboard under Appearance › IndustryPress with settings search, per-setting and per-page reset, import and export.
* Header Builder with desktop, tablet and mobile visibility, and a sticky header.
* Homepage Builder with 13 section types.
* Footer Builder, typography, color presets and dark mode, layout, blog, single post, archive, social and performance settings.
* Seven post card styles and six homepage section layouts.
* Settings from 1.0 are migrated automatically.

= 1.0.0 =
* Initial release.

== Resources ==

All theme code and original assets were created for IndustryPress and are distributed under GPLv2 or later. Social icons come from WordPress core's Social Icons block. The dashboard uses jQuery UI Sortable and the color picker bundled with WordPress. No other third-party libraries or remotely hosted assets are included.

screenshot.png: original image created for IndustryPress, GPLv2 or later.
