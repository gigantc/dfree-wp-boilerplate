# Redirects

`lib/redirects.php` handles one common migration case: content that used to live at the site root (`/{slug}/`) and now lives under a post type (`/{type}/{slug}/`).

Instead of maintaining a redirect table, it catches the 404 on a single-segment root path, looks up a published post with that slug in each configured post type, and issues a 301 to its permalink. New posts are covered automatically.

## Configuration

`dfree_redirect_post_types()` returns the list of post types to check. It ships empty, which makes the handler a no-op:

```php
function dfree_redirect_post_types() {
  return array(
    'news',
  );
}
```

Post types are checked in order; the first published match wins.

## Behavior

- Runs on `template_redirect`, only on front-end 404s.
- Only single-segment paths (`/old-post/`) are considered; nested paths and the home URL are ignored.
- Only published posts redirect.
- Uses `wp_safe_redirect()` with a 301.
