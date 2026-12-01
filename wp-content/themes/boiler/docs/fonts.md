# Fonts

Fonts are declared once, in PHP, in `lib/fonts.php`. That single array drives:

1. `<link rel="preload" as="font">` tags for faces flagged `preload` (`wp_head` priority 1)
2. An inline `<style id="dfree-fonts">` with generated `@font-face` rules, `font-display:swap` (`wp_head` priority 2)
3. The same `@font-face` CSS injected into the block editor iframe through `wp_add_inline_style()` on `dfree-editor-iframe-main`, because `wp_head` never runs there

With the array empty (the default) nothing is output and the system font stack from `$font-stack` stays in effect.

## Adding a font

1. Drop the woff2 file into `/src/fonts/`.
2. Add a face to `dfree_font_faces()` in `lib/fonts.php`:

```php
array(
  'family'  => 'Your Font',
  'weight'  => 400,
  'style'   => 'normal',
  'file'    => 'yourfont-regular.woff2',
  'preload' => true,
),
```

3. Update `$font-stack` in `src/scss/_variables.scss` to use the family.
4. Run `npm run build`.

Preload only the critical face or two, typically the regular body weight. Every preloaded file is downloaded on every page.

`src/scss/_fonts.scss` is kept for the banner and a pointer to `lib/fonts.php`; don't declare `@font-face` there.
