# IndustryPress theme options: developer guide

This guide is for developers who extend IndustryPress from a child theme or a plugin. For using the dashboard, see **Appearance › IndustryPress › Documentation**.

## Where settings live

| What | Where |
| --- | --- |
| Theme settings | One autoloaded option, `industrypress_options` (constant `INDUSTRYPRESS_OPTION`) |
| Companion plugin settings | `industrypress_toolkit_options`, owned by the IndustryPress Toolkit plugin |
| Per-post overrides | Post meta `_industrypress_layout` and `_industrypress_sidebar` |
| Category header image | Term meta on categories |
| Dashboard | `themes.php?page=industrypress&tab=<page>`; requires `edit_theme_options` |

Settings saved by IndustryPress 1.0 as theme mods are migrated into `industrypress_options` the first time the new settings are read.

Read values with:

```php
$width = industrypress_get_setting( 'container_width' );        // Theme option, with its default.
$all   = industrypress_get_settings();                          // Every theme setting merged over the defaults.
$ads   = industrypress_get_settings( 'industrypress_toolkit_options' );
```

## The schema

Every setting is declared once, through the `industrypress_settings_sections` filter. The schema drives the defaults, sanitization, the dashboard fields, settings search, the Customizer controls and import/export. The core declarations live in `inc/admin/*-settings.php`, and `inc/admin/settings-schema.php` documents the full shape.

```php
add_filter( 'industrypress_settings_sections', function ( $sections ) {
	$sections['mychild_banner'] = array(
		'title'       => __( 'Promo banner', 'mychild' ),
		'description' => __( 'A strip above the header.', 'mychild' ),
		'page'        => 'general',          // Dashboard page the section appears on.
		'priority'    => 90,                 // Order within the page.
		// 'option'   => 'mychild_options',  // Optional: store in your own option (see below).
		'fields'      => array(
			'mychild_banner_on'   => array(
				'type'    => 'checkbox',
				'label'   => __( 'Show banner', 'mychild' ),
				'default' => false,
			),
			'mychild_banner_text' => array(
				'type'    => 'text',
				'label'   => __( 'Text', 'mychild' ),
				'default' => '',
				'show_if' => array( 'mychild_banner_on', true ),
			),
		),
	);
	return $sections;
} );
```

Prefix field keys with your own slug: all sections on the same option share one key space.

### Field types

| Type | Stored value | Sanitized with |
| --- | --- | --- |
| `text` | string | `sanitize_text_field()` |
| `textarea` | string | `sanitize_textarea_field()` |
| `html` | string | `wp_kses_post()` |
| `code` | string | Kept unfiltered only if the saving user has `unfiltered_html`; otherwise `wp_kses_post()` |
| `url` | string | `esc_url_raw()`, http and https only |
| `number` | int or float | Clamped to `min`/`max`, rounded to `step` |
| `select`, `radio`, `radio_image` | string | Must be a key of `choices`; otherwise the default |
| `checkbox` | bool | |
| `multicheck` | array | Only keys of `choices` |
| `color` | string | `sanitize_hex_color()`; empty only when the field sets `allow_empty` |
| `media` | int | ID of an image attachment, or 0 |
| `category` | int | An existing category ID, or 0 |
| `font` | string | A key of the bundled system font stacks |
| `typography` | array | Family, size, weight, line height and transform, each checked |
| `header_builder` | array | Rows, zones and elements checked against `industrypress_header_elements()` |
| `homepage_builder` | array | Section types, ids and every section field checked |
| `color_presets` | (none) | Buttons only; presets are applied by a separate, nonce-protected request |
| `info` | (none) | Text with an optional `link => array( page_slug, label )` |

Other field keys:

- `label`, `description`
- `default`
- `choices` (value => label)
- `min`, `max`, `step`, `unit`
- `show_if => array( field_key, value_or_values )`, which hides the field in the dashboard unless the other field has one of the values
- `customizer => true`, which also shows the field in **Appearance › Customize** (panel *IndustryPress*) with live preview

### Storing a plugin's settings in its own option

Set `'option' => 'myplugin_options'` on your sections and register the option with the theme's validator:

```php
add_action( 'init', function () {
	register_setting( 'myplugin_options_group', 'myplugin_options', array(
		'type'              => 'object',
		'sanitize_callback' => function ( $input ) {
			return industrypress_sanitize_option_input( $input, 'myplugin_options' );
		},
		'show_in_rest'      => false,
	) );
}, 20 );

add_filter( 'option_page_capability_myplugin_options_group', function () {
	return 'edit_theme_options';
} );
```

The dashboard renders a separate form for each option on a page. The option is then included automatically in export, import, section reset and **Reset all settings**. IndustryPress Toolkit works exactly this way.

## Dashboard pages

`industrypress_admin_pages` filters the dashboard navigation. Each page has a `title`, an `icon` (a dashicon class) and either sections (assigned through the schema) or a `render` callback. IndustryPress Toolkit removes the `render` callback of the `advertisement` page so that its sections show instead of the "install the plugin" placeholder.

## Front-end hooks

| Hook | Type | Arguments | Use |
| --- | --- | --- | --- |
| `industrypress_ad_slot` | action | `$placement`, `$context` | Print content at an ad placement (see below). Output is wrapped in `<div class="ip-ad ip-ad--{placement}">`; nothing is printed if no callback outputs anything. |
| `industrypress_header_elements` | filter | `$elements` | Add header builder elements: `id => array( label, icon, description )`. |
| `industrypress_header_element_{id}` | action | `$item`, `$row` | Render a custom header element. `$item` holds `desktop`, `tablet` and `mobile` flags. |
| `industrypress_homepage_section_types` | filter | `$types` | Add homepage section types: `type => array( label, description, query, defaults )`. |
| `industrypress_homepage_section_{type}` | action | `$section` | Render a custom section type that has `query => false`. |
| `industrypress_homepage_query_args` | filter | `$args`, `$section` | Change the `WP_Query` arguments of a homepage section. |
| `industrypress_homepage_after_section` | action | `$index`, `$section` | Runs after each rendered homepage section. |
| `industrypress_related_query_args` | filter | `$args`, `$post_id` | Change the related-posts query. |
| `industrypress_before_entry_content`, `industrypress_after_entry_content` | action | (none) | Runs around the article text on single posts. |
| `industrypress_has_sidebar_content` | filter | `$has` | Return `true` to show the sidebar when its widget area is empty, for example when a plugin fills it. |
| `industrypress_dynamic_css` | filter | `$css`, `$settings` | Change the inline CSS built from the settings. |
| `industrypress_content_width` | filter | `$width` | The initial `$content_width`. |

### Ad placements

`industrypress_ad_placements()` returns the ids:

- `header`: where the Advertisement element sits in the Header Builder
- `homepage_top`
- `homepage_between`: `$context['index']` is the zero-based section index
- `homepage_section`: inside Advertisement sections of the Homepage Builder
- `sidebar`
- `before_content`
- `after_content`
- `in_content`
- `footer`

The theme fires every placement except `in_content`. That one belongs to whatever plugin inserts content between paragraphs.

## CSS custom properties

The inline stylesheet defines these on `:root`:

- Colours: `--industrypress-accent`, `--industrypress-secondary`, `--industrypress-ink` (text), `--industrypress-paper` (background), `--industrypress-soft`, `--industrypress-line`, `--industrypress-muted`, `--industrypress-link`, `--industrypress-link-hover`, `--industrypress-highlight`
- Area colours: `--industrypress-header-*`, `--industrypress-nav-*`, `--industrypress-topbar-*` and `--industrypress-footer-*`
- Sizes: `--industrypress-width`, `--industrypress-content-width`, `--industrypress-sidebar-width`, `--industrypress-gutter`, `--industrypress-spacing`, `--industrypress-radius`

Dark mode redefines the colour variables, either always or within `prefers-color-scheme: dark`. Use these variables in child-theme CSS so it follows the colour settings and presets.

Breakpoints:

| Device | Width |
| --- | --- |
| Desktop | 1025px and up |
| Tablet | 768–1024px |
| Mobile | 767px and below |

The classes `ip-hide-desktop`, `ip-hide-tablet` and `ip-hide-mobile` hide an element on that device.

## Security model

- Every dashboard request checks `edit_theme_options` and a nonce. Settings forms are saved by `options.php` (Settings API). Reset, preset, import and export go through `admin-post.php`, each with its own nonce action.
- Imports accept only a JSON document (a `.json` file of up to 1 MB, or pasted text). Only options registered through the schema are written, and every value runs through the same validator as a normal save. Unknown keys are dropped, and nothing in the file is executed or included.
- Only `code` fields can store scripts, and only when the saving user has `unfiltered_html`.
- The theme makes no requests to third-party services. Fonts are system font stacks, and the share links of the companion plugin are plain links.

## Design controls in 1.2

Open **Appearance → IndustryPress**. The controls below use the same option, validation, page reset and export process as existing fields.

- **Header Builder** → **Primary navigation** controls active, hover and keyboard focus colors, horizontal link padding and desktop dropdown colors and width. **Mobile menu appearance** controls the compact and centered mobile panels. Builder rows use their own navigation styles.
- **Footer Builder** → **Widget and link styles** controls the column gap, heading size and capitalization and keyboard focus and hover color.
- **Homepage Builder** → expand a section. Card appearance adds an outline or a tinted surface to the existing card style. Some layouts choose a specific card structure. Image size selects the initial WordPress image source. The browser can still choose a different resolution from the responsive set. Blank spacing keeps the layout default. Zero removes the gap above the section.
- **Single Post Settings** → **Reading progress and author details**. The bar tracks the distance until the end of the article enters the viewport. It stays hidden when the article already fits. Enable Author biography to show profile information. The optional author archive link can display the box even without a profile description.
- **Colors & Styling** → **Dark palette** controls device dark mode. Enable Follow device setting to use it. Explicit component color overrides apply in both modes. Leave these empty to inherit the palette where available.

The parent registers its own stylesheet as `industrypress-style`. Child themes should enqueue their own stylesheet with that dependency.

## Category post previews in 1.3

In **Header Builder → Category post previews**, enable previews, select two to five posts and choose whether to include images. Add categories through **Appearance → Menus → Categories**. Top-level category items with no existing submenu get a disclosure button. Custom URL links and existing submenus are unchanged.

Hover a category, press Down Arrow on the link, or activate the disclosure button. Tab through the preview links and use Escape to close it. The category name still opens its archive. Below 1025px the menu keeps direct category links. Previews load on demand and are reused until the page reloads.

## IndustryPress 2.0

Open Appearance → IndustryPress. Use **Preview changes** to render the current theme settings form in an unsaved desktop, tablet or mobile preview. The preview uses an authenticated POST valid for one page request. Following a link in the preview returns to the saved design. Use **Import / Export** for settings backups. Content, widgets, media and menus are stored separately in WordPress.

- **General Settings** controls typography presets, tablet and mobile gutters, button padding, card text inset and breadcrumbs. Select Custom to use individual typography roles.
- **Header Builder** includes presets and sticky logos, live search, wide category previews, reader dark mode, topic links and ticker speed. The topic strip uses tags or categories from recently discussed articles. Dark mode preferences are stored locally in the visitor's browser.
- **Homepage Builder** includes manual carousels, masonry, video and gallery post formats. Publish a post using the corresponding WordPress format for it to qualify. Unique posts already displayed by an earlier section may be skipped.
- **Single Post Settings** includes reader controls, a heading index, reading progress, adjacent thumbnails and an inline recommendation. The index requires at least two H2–H4 headings. The recommendation uses another post in the same category.
- **Archive Settings** includes category sorting and post format filters. Choose infinite scroll under archive or blog pagination for automatic loading with a manual fallback. Set a category image and accent in Posts → Categories.
- **IndustryPress Toolkit** adds Industry to the WordPress admin menu. It supplies the publication archives, newsletter and press release shortcodes, sponsored labels, ad placements and optional demo import. See the plugin readme for details.

The theme relies on WordPress titles and canonical behavior. It does not inject competing SEO metadata. Test caches, accessibility, representative ad scripts and field performance on the target hosting environment before deployment.
