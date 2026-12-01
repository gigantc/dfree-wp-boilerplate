# Block Editor (WP 7.x / ACF v3)

WordPress 7.0+ iframes the post editor, and all ACF blocks are registered as **version 3**.

## Editing model

Fields are edited in the **expanded editor**, not in the canvas. ACF removed in-canvas edit mode under the iframe. The canvas shows a styled, non-interactive preview, and the inspector fields are hidden via `hide_fields_in_sidebar`.

## Registration

In `lib/blocks.php`:

- `add_filter('acf/blocks/default_block_version', fn() => 3)`
- per block: `hide_fields_in_sidebar => true`, `expanded_editor_button_text => 'Edit ' . $title`, `supports => ['align' => false, 'html' => false]`

## Editor styling

- `main.css` and `admin.css` load into the iframe via `enqueue_block_assets` (`dfree_enqueue_editor_iframe_styles()` in `lib/setup.php`, handles `dfree-editor-iframe-main` and `dfree-editor-iframe-style`).
- Base styles are scoped to `.bdhwk, .editor-styles-wrapper` so previews match the front end.
- **`main.css` must not load in the admin chrome.** Only `admin.css` does; main.css's resets break WordPress's chrome animations.
- The iframe's rem base is set in `admin.scss`: `.block-editor-iframe__html{ font-size:62.5% }`.
- Fonts declared in `lib/fonts.php` are injected into the iframe through `wp_add_inline_style()` on `dfree-editor-iframe-main` (see [Fonts](/fonts)).

## Static editor preview

Blocks that can't render in the editor (carousels, maps, data-driven lists) opt in with `"editor_static_preview": true` in `block.config.json`. The render callback then shows the block's `block.preview.jpg` with a notice instead of the live template (`dfree_block_static_preview()`). It requires a `block.preview.jpg`.

## Admin styles

`src/scss/admin.scss` holds editor and admin-chrome overrides:

```scss
.editor-styles-wrapper { /* canvas styles */ }
.wp-admin { .hero { /* block-specific admin overrides */ } }
```

It also has a commented example for swapping the admin-bar WordPress logo for a site logo.

## Login page

`src/scss/login.scss` compiles to `dist/css/login.css` and loads only on `/wp-login.php`.
