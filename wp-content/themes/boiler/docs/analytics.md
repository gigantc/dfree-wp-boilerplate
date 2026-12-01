# Analytics

`lib/analytics.php` is the one place analytics lives. Nothing is hardcoded in `header.php`.

## Google Tag Manager

- `DFREE_GTM_ID` holds the container ID. It ships as the placeholder `GTM-XXXXXXX`.
- `dfree_gtm_enabled()` returns `false` when the ID is empty or the placeholder; otherwise it returns `dfree_is_production()`.
- `dfree_gtm_head()` prints the GTM script on `wp_head` at an early priority.
- `dfree_gtm_body()` prints the noscript iframe on `wp_body_open`. `header.php` calls `wp_body_open()` right after `<body>`.

## Production hosts

`dfree_is_production()` in `lib/helpers.php` checks the request host against an explicit `$production_hosts` array. It ships empty, so analytics never fires until launch:

```php
$production_hosts = array(
  'example.com',
  'www.example.com',
);
```

It's an allowlist on purpose: staging, preview and local hosts never count as production, so they can't pollute the data.

## Launch steps

1. Replace the placeholder `DFREE_GTM_ID` with the real container ID.
2. Add the live hostnames to `$production_hosts`.
3. Load the live site and confirm the script is in the head and the noscript iframe follows `<body>`.
