# Disable Menu Self Links - WordPress Plugin

A simple, focused WordPress plugin that adds an option to disable self-referencing links in navigation menus.

## The Problem

By default, WordPress menu items link to themselves even when you're already on that page. For example, if you're on the "Home" page and click the "Home" menu item, it reloads the same page. This is standard behavior but isn't always desirable.

## The Solution

This plugin adds a checkbox option to each menu item: **"Disable Link to Self"**

- **Unchecked (default)**: Normal WordPress behavior - link works everywhere
- **Checked**: When viewing that specific page, the link becomes non-clickable using self-referencing anchors with triple protection (HTML + CSS + JavaScript)

## Features

✅ **Simple checkbox interface** - Integrates seamlessly with WordPress menu editor  
✅ **Default unchecked** - Maintains WordPress default behavior unless you opt-in  
✅ **Triple protection** - Self-referencing anchors + CSS pointer-events + JavaScript preventDefault  
✅ **Preserves all styling** - Still an `<a>` tag, so all your theme's CSS works automatically  
✅ **Smart ID handling** - Preserves existing IDs or generates unique ones  
✅ **No settings page needed** - Configure per menu item  
✅ **Lightweight** - Minimal code, maximum compatibility  
✅ **Translation ready** - Text domain for internationalization

## Installation

Download the `disable-menu-self-links-<version>.zip` asset from the
[latest release](https://github.com/melamers/disable-menu-self-links/releases/latest),
then in WordPress go to **Plugins > Add New Plugin > Upload Plugin > Install Now**
and activate it.

To update an existing install, upload the newer zip the same way and choose
**Replace current with uploaded**. Settings stored in the database survive it.

> Do not use the green **Code > Download ZIP** button. That archive nests the
> plugin folder one level too deep, so the WordPress uploader will not find a
> valid plugin in it. The release asset has the correct layout.

Installing by hand works too: unzip the release asset and upload the
`disable-menu-self-links` folder to `/wp-content/plugins/`, then activate it
through the Plugins menu.

## Usage

### Step 1: Go to Menu Editor

Navigate to **Appearance > Menus** in your WordPress admin

### Step 2: Edit Menu Item

1. Click on any menu item to expand its settings
2. Find the new checkbox: **"Disable Link to Self"**
3. **Unchecked** = Link works normally (default)
4. **Checked** = Link becomes non-clickable when on that page

### Step 3: Save Menu

Click **Save Menu** to apply your changes

## Example

### Before (Default Behavior)

When on the Home page, the menu HTML looks like:
```html
<li class="menu-item current-menu-item">
    <a href="https://example.com/" class="nav-link">Home</a>
</li>
```

### After (With Option Enabled)

When on the Home page with "Disable Link to Self" checked, the menu HTML becomes:
```html
<li class="menu-item current-menu-item">
    <a href="#dmsl-home" id="dmsl-home" data-dmsl-self-link="1" class="nav-link">Home</a>
</li>
```

The link now references itself via anchor (`#dmsl-home`), making it non-clickable. Additional CSS and JavaScript protections ensure it can't be activated. All CSS classes are preserved, so your styling remains intact!

## Technical Details

### How It Works

1. **Menu Item Meta**: Stores setting as post meta (`_dmsl_enable_self_link`)
2. **Current Page Detection**: Uses WordPress's built-in `current-menu-item` class
3. **HTML Modification**: Changes `href` to self-referencing anchor (e.g., `href="#dmsl-home" id="dmsl-home"`)
4. **Triple Protection**: 
   - Self-referencing anchor (links to itself, browser does nothing)
   - CSS `pointer-events: none` (blocks mouse interaction)
   - JavaScript `preventDefault()` (catches any remaining clicks)
5. **Smart ID Handling**: Preserves existing IDs or generates unique ones with `dmsl-` prefix

### Hooks Used

- `wp_setup_nav_menu_item` - Load custom field data
- `wp_nav_menu_item_custom_fields` - Display checkbox in menu editor
- `wp_update_nav_menu_item` - Save checkbox value
- `wp_nav_menu_objects` - Prepare items for modification
- `walker_nav_menu_start_el` - Modify HTML output

### Database Storage

Stores one meta value per menu item:
- **Meta Key**: `_dmsl_enable_self_link`
- **Meta Value**: `1` (link enabled/normal) or `0` (link disabled)
- **Default**: `1` (enabled/normal) - WordPress default behavior maintained

## Use Cases

### 1. Accessibility Improvement
Non-clickable current items can improve screen reader navigation

### 2. User Experience
Prevents accidental page reloads when clicking current page link

### 3. Custom Styling
Style current page differently when it's not a clickable link

### 4. Single Page Sites
Useful for one-page sites where menu items are anchor links

## CSS Styling Example

You can style non-clickable current page items differently. Since 1.2.5 the plugin leaves their colour and opacity to the theme, so a rule like this is the way to dim them; check that the result still meets the 4.5:1 contrast minimum:

```css
/* Normal menu link */
.menu-item a {
    color: blue;
    text-decoration: underline;
    cursor: pointer;
}

/* Current page (non-clickable link) */
.current-menu-item a[data-dmsl-self-link] {
    color: gray;
    cursor: default;
    opacity: 0.8;
}
```

## Compatibility

- **WordPress**: 5.4 or higher
- **PHP**: 7.4 or higher
- **Themes**: Compatible with all themes using `wp_nav_menu()`
- **Plugins**: No known conflicts

## Security

✅ Escapes all output (`esc_html`, `esc_attr`)  
✅ Sanitizes input (WordPress handles menu item saves)  
✅ Checks user capabilities (WordPress menu permissions)  
✅ Direct file access prevention  
✅ Prepared statements for database (uses WordPress meta API)

## Frequently Asked Questions

### Q: Does this affect SEO?
**A:** No. The links remain as `<a>` tags with self-referencing anchors, so search engines see them as normal links.

### Q: Will my menu styling break?
**A:** No. The element remains an `<a>` tag, so all your theme's CSS automatically works.

### Q: Does this work with custom walkers?
**A:** Yes, as long as your walker uses the standard `walker_nav_menu_start_el` filter.

### Q: Can I enable it for some pages but not others?
**A:** Yes! The setting is per menu item, so you can configure each one individually.

### Q: What happens to dropdown menus?
**A:** Parent items work the same way - if disabled and you're on that page, the parent link becomes non-clickable.

### Q: Does it work with mega menus?
**A:** Yes, as long as the mega menu plugin uses standard WordPress menu filters.

## Troubleshooting

### Checkbox doesn't appear

Make sure you're using the default WordPress menu editor at **Appearance > Menus**. Some page builders use custom menu systems.

### Changes don't apply

1. Clear your cache (browser + WordPress caching plugins)
2. Make sure you clicked "Save Menu"
3. Check if another plugin might be overriding menu HTML

### Link still clickable

1. Check the HTML (F12 > Inspect) - should see `<a href="#dmsl-slug" id="dmsl-slug">`
2. Verify CSS is loading (look for `frontend.css` in Network tab)
3. Check JavaScript console for errors
4. Clear all caches (browser, WordPress, server)

## Uninstallation

When you delete the plugin (not just deactivate):

1. All `_dmsl_enable_self_link` meta data is removed
2. Menu items return to default WordPress behavior
3. No database tables are left behind

## Translations

The plugin loads translations from its own `languages/` folder, using the text domain `disable-menu-self-links`.

- Template: `languages/disable-menu-self-links.pot`
- Dutch: `languages/disable-menu-self-links-nl_NL.po` and `languages/disable-menu-self-links-nl_NL.mo`

To add a locale, copy the POT to `disable-menu-self-links-<locale>.po`, translate the strings, then compile it:

```bash
msgfmt -o disable-menu-self-links-<locale>.mo disable-menu-self-links-<locale>.po
```

Translations appear once the site language matches the locale (Settings > General > Site Language).

## Changelog

### Version 1.2.6
- Editing a menu item through the Customizer, the REST API or WP-CLI no longer switches a disabled self-link back on
- Real in-page links (such as `#contact`) in a submenu under the current page stay clickable; the plugin marks the links it changes with `data-dmsl-self-link`. If your own CSS uses `a[href^="#"]` to style the current page's link, use `a[data-dmsl-self-link]` instead
- The anchor ID comes from the link itself, no longer from an icon or a `data-id` attribute
- The script no longer writes to the browser console or blocks the space bar
- No more PHP notices for a home link without a trailing slash or for menu items added by other code
- Requires WordPress 5.4, the first version that can show the checkbox
- Added `Update URI: false`, so WordPress.org cannot offer another plugin with the same name as an update
- The release zip no longer contains the tests

### Version 1.2.5
- The current page's menu link no longer gets `opacity: 0.85` from the plugin, so it keeps the theme's link colour and contrast; dimming is now opt-in through your own CSS (see CSS Styling Example)

### Version 1.2.4
- Plugin URI now points at the GitHub repository and Author URI at kikkergroep.nl, replacing the example.com placeholders from the initial scaffold

### Version 1.2.3
- Added a POT template and a Dutch (nl_NL) translation for the menu editor strings
- Plugin name and description on the plugins screen now run through the same text domain

### Version 1.2.2
- A menu item rendered in more than one nav menu on the same page no longer emits duplicate `id` attributes; the first render keeps the bare ID and later renders get a numeric suffix

### Version 1.2.1
- Parent menu items with a disabled self-link now keep working hover-triggered submenus (previously `pointer-events: none` blocked hover on the whole item, including its dropdown)
- Has-children detection is now computed by the plugin itself from menu item relationships, instead of depending on the theme's walker to emit a `menu-item-has-children` class

### Version 1.2.0
- Changed to self-referencing anchor approach
- Added triple protection (HTML + CSS + JavaScript)
- Smart ID handling (preserves existing IDs)
- Reversed checkbox logic ("Disable Link to Self")
- Updated all documentation

### Version 1.0.0
- Initial release
- Basic menu link disabling functionality

## Credits

**Author:** Marcel  
**License:** GPL v2 or later

## Support

For issues or questions, check:
1. This README for common solutions
2. WordPress.org support forums
3. GitHub issues (if repository available)

---

**Pro Tip:** Combine this with custom CSS to create sophisticated "current page" indicators in your navigation!
