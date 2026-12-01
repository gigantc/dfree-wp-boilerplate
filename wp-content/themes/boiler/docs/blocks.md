# Blocks

Blocks are ACF Gutenberg blocks registered automatically from the `/blocks` folder.

## Anatomy of a block

```
blocks/{category}/{Block Name}/
  {block-name}.php       Template (lowercase-hyphenated, matches the folder)
  _{block-name}.scss     Styles (underscore prefix required)
  {block-name}.js        Optional JavaScript
  block.config.json      Optional metadata and library requirements
  block.icon.svg         Optional custom icon for the block picker
  block.preview.jpg      Optional preview image
```

Folder names use spaces (`Hero Text Only`); the registry slugifies them with `sanitize_title()`, so the folder and PHP filename must agree.

## Adding a block

1. Create the folder in `/blocks/{category}/{Block Name}/` and add the files above.
2. The template checks `get_field('is_example')` to show the preview image in the block inserter.
3. Run `npm run build`. The block is registered, its styles imported and its JS bundled.
4. Configure the ACF fields in the WordPress admin (see [ACF Field Groups](/acf-field-groups)).
5. If the block can't render in the editor (JS carousel, map, data-driven list), add `"editor_static_preview": true` to `block.config.json` (see [Block Editor](/block-editor)).

## block.config.json

```json
{
  "title": "Hero Carousel",
  "description": "Animated hero carousel",
  "keywords": ["hero", "carousel"],
  "requires": ["swiper"],
  "editor_static_preview": true
}
```

## The block registry

`DFREE_Block_Registry` (`lib/block-registry.php`) caches block metadata in `blocks/manifest.json`:

- `get_blocks()`: cached block list
- `rebuild_manifest()`: rescan `/blocks` and rewrite the manifest
- `get_block_file($slug)`: path to a block's template
- `get_block($slug)`: full cached data for one block

The manifest rebuilds on every page load on `.local` or `localhost` hosts, and on theme activation. To force a rebuild elsewhere, delete `manifest.json`.

## Registration

`lib/blocks.php` registers every block with ACF as **version 3**, renders templates through the registry, and builds block categories from the top-level folders.

### Restricting blocks per post type

`acf_allowed_block_types()` returns every registered block by default. It has commented examples for:

- blocks restricted to specific post types (removed from the default list, added back only where they belong)
- a curated per-post-type block list

### CPT block templates

ACF Pro's CPT UI doesn't expose WordPress's `template` argument. `dfree_cpt_block_templates()` in `lib/blocks.php` adds it through `register_post_type_args`, with the example commented out:

```php
if ( $post_type === 'your-cpt' ) {
  $args['template'] = array(
    array( 'acf/hero' ),
    array( 'acf/text-block' ),
  );
}
```

## Markup rules

Keep markup flat and semantic.

- Only the root element gets a block-specific class (`<section class="hero">`).
- Children get short names (`.prev`, `.ctas`), not `.hero__prev`.
- Unique elements get no class; style them as `.hero h1`.
- No wrapper divs without a purpose.
- Use classes for third-party hooks (`swiper`), reusable components (`btn`, `container`), repeated elements and JS hooks.
- Check `/components/` before writing new markup, and verify PHP class names match the SCSS selectors and JS targets.

## ACF conventions

- Always `get_sub_field()` inside repeater loops, never `get_field()`.
- Use `sanitize_title()` consistently when building IDs or slugs from field values.
- Pass link fields through `dfree_link()`.
