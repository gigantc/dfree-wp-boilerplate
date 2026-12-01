# Components

Reusable UI elements shared across blocks: buttons, cards, accordions and so on.

```
components/
  manifest.json           Auto-generated cache
  Button/
    button.php            Template, with doc comments listing parameters
    _button.scss          Styles (underscore prefix required)
    button.js             Optional JavaScript
```

## Using a component

```php
component('button', [
  'url'     => '#',
  'title'   => 'Click Me',
  'variant' => 'primary',
]);
```

In a repeater:

```php
<?php if (have_rows('ctas')) : ?>
  <div class="ctas">
    <?php while (have_rows('ctas')) : the_row();
      $cta = dfree_link(get_sub_field('cta'));
      component('button', [
        'url'     => $cta['url'],
        'title'   => $cta['title'],
        'target'  => $cta['target'],
        'variant' => 'primary',
      ]);
    endwhile; ?>
  </div>
<?php endif; ?>
```

## Creating a component

1. Create `/components/{Component Name}/`. Folder names use spaces, like blocks (`Card List`).
2. Add `{component-name}.php`, `_{component-name}.scss` and optionally `{component-name}.js`. The PHP filename must match the slugified folder name (`Card List/card-list.php`).
3. Run `npm run build`.
4. Call it with `component('component-name', $args)`.

Variants come through props, never copies.

## Included components

- `Button`: primary, secondary, dark/light and text variants
- `Accordion`: expand/collapse with optional GSAP animation
- `Breadcrumbs`: trail from CPT and page hierarchy (configure CPT parents at the top of `breadcrumbs.php`)
- `Card`: generic content card
- `Card List`: list of card-like items
- `LinkArrow`: arrow link styling
- `ToggleSwitch`: UI toggle

## Auto-loading

- **SCSS** is imported into `_blocks.scss` automatically.
- **JS** bundles to `dist/js/components/{name}.min.js` and is enqueued at `wp_footer` priority 5, only when the component is rendered (tracked in the `$dfree_used_components` global).
- **Libraries** are declared in `component.config.json` `requires`.

## The component registry

`DFREE_Component_Registry` (`lib/component-registry.php`) caches components in `components/manifest.json`. `get_instance()`, `get_components()` and `get_component_file($slug)` are available. It auto-rebuilds on `.local` and `localhost` hosts.
