# Singles (CPT Sections)

Singles build CPT single page templates from modular, reusable sections, keeping complex templates organized.

```
singles/
  manifest.json              Auto-generated cache
  {cpt}/
    {Section Name}/
      {section-name}.php     Template (no is_example check; sections aren't blocks)
      _{section-name}.scss   Styles
      {section-name}.js      Optional JavaScript
      section.config.json    Optional library dependencies
  shared/
    Related Items/
      related-items.php
      _related-items.scss
```

## Using sections

Sections are keyed by `{cpt}/{slug}`:

```php
// single-{cpt}.php
single('cpt-name/hero');
single('cpt-name/about');
single('shared/related-items', ['post_type' => 'cpt-name']);
```

## Creating a section

1. Create `/singles/{cpt}/{Section Name}/` (space-separated, like blocks).
2. Add the template, the `_` SCSS partial and optionally JS and `section.config.json`.
3. Run `npm run build`.
4. Call `single('{cpt}/{section-name}')` from the single template.

## Library dependencies

```json
{
  "requires": ["swiper"]
}
```

Scripts and styles for each required library are enqueued when the section is used.

## Auto-loading

SCSS imports into `_blocks.scss` automatically. JS bundles to `dist/js/singles/{name}.min.js` and loads only where the section is used. `DFREE_Section_Registry` (`lib/section-registry.php`) caches the manifest and auto-rebuilds on development hosts.
