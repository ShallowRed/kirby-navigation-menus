# Changelog

All notable changes to this plugin are documented in this file. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [3.0.0](https://github.com/ShallowRed/kirby-navigation-menus/compare/v2.0.0...v3.0.0) - 2026-12-26

### Breaking changes

- With JavaScript, `.nav-toggler` is a `<button>`. Reset the browser's button styles in the site's CSS, as in "Mobile Menu Toggle" in `README.md`, and replace `label.nav-toggler` selectors with `.nav-toggler`.
- The toggler comes before the menu items in the HTML, so that Tab moves from the open toggler into the menu. Check its position when the menu is open, and set it with `order` if needed.
- The toggler script given as an example in the 2.0.0 `README.md` and `llm.txt` conflicts with `assets/menu-toggle.js`: the announced state is the opposite of the real one. Remove it from the site, and show the menu with `.nav-toggle-input:checked + nav .nav-items` in place of its `is-open` class.
- The accessible name of the toggler comes from the `shallowred.navigation-menus.nav-toggler.aria-label` translation, "Navigation menu" in English. Move a custom `shallowred.navigation-menus.mobile.toggle-label` translation to this key.

### Deprecated

- `navTogglerAttrs()`. A site that overrides the `navigation-menu-definer` snippet keeps its current markup; to get the button, remove the override together with any keyboard script written for the label.

### Removed

- The `shallowred.navigation-menus.mobile` options and `Config::getMobile()`. No code read them.

### Fixed

- On a multilingual site, the static menu page declares the current language.
- The items of a `nav-dropdown` block are written in the direction of their own text: the punctuation of a label such as "Who are we?" stays at its end. The list keeps the `dir="rtl"` attribute, with which Pico CSS aligns it to the right.
- The mobile toggler is the only focusable control, Enter and Space toggle the menu, and `aria-expanded` follows its state. Without JavaScript, the checkbox is exposed to assistive technologies.
- The accessible name of the toggler is translated.

## [2.0.0](https://github.com/ShallowRed/kirby-navigation-menus/compare/0.1.5...v2.0.0) - 2026-10-16

### Breaking changes

- Menus are declared with the `shallowred.navigation-menus.declared-navigation-menus` option and the `declared-navigation-menus` collection. The `shallowred.navigation-menus.menus` option and the `navigation-menus` collection are removed.
- A menu field is a `blocks` field. Menus stored in a `structure` field with `link` and `text` entries must be converted to blocks.
- The `navigation-menu` block, the `navigation-menus` section and the `navigation-menu` snippet are removed. Use the `navigation-menu-definer`, `navigation-menu-picker` and `nav-dropdown` blocks and the `declared-navigation-menus` section.
- Menu items use the `link` and `button` block types, which the site has to provide.
- The plugin requires PHP 8.1 and `lukaskleinschmidt/kirby-snippet-controller` ^2.2.

### Added

- `navigation-menu-definer` block with brand, optional brand link, items, ARIA label, id, layout, breadcrumb mode and a CSS-only mobile toggle.
- `navigation-menu-picker` block to render a menu declared elsewhere, and `nav-dropdown` block for nested items.
- `static-menu` page model and template, used as a fallback when JavaScript is disabled.
- `site()->getMenu()`, `site()->renderNavigation()` and `site()->getNavMenuPages()` methods.
- Configuration options for defaults, CSS classes, URL validation, mobile behaviour, accessibility and debugging, documented in `CONFIGURATION.md`.
- English and French Panel translations.

### Fixed

- Blocks saved without a `content` wrapper by Kirby 4 render under Kirby 5.
- `$page->isInMenu()`, `prevInMenu()` and `nextInMenu()` find the pages linked from the items of a `navigation-menu-definer` block, and `site()->navPages()` returns those items.
- The menu id is set on the `ul.nav-items` list only, the element that the toggler's `aria-controls` targets. The wrapping `<nav>` has no id.
- The id entered in the `id` field of a `navigation-menu-definer` block is used for the menu list. When the field is empty, the id is the menu key followed by `-nav`.

## [0.1.5](https://github.com/ShallowRed/kirby-navigation-menus/releases/tag/0.1.5)

Last release of the 0.x series.

