# Getting Started

## Prerequisites

- Node.js
- WordPress 7.0+ (the theme currently targets 7.1.x)
- ACF Pro

## Setup

```bash
npm install
```

Update the BrowserSync proxy in the `sync` script of `package.json` to match your local domain (it ships as `https://dfreeboilerplate.local`). Local serves sites over https, so keep the `https://` prefix and the `--https` flag, then open `https://localhost:3000` and accept the self-signed certificate once.

## Commands

| Command | What it does |
|---|---|
| `npm run dev` | Watch mode: Sass, esbuild, `_blocks.scss` generation and BrowserSync live reload |
| `npm run build` | Production build: compiled, minified and prefixed CSS and JS into `/dist` |
| `npm run clean` | Remove compiled CSS and JS from `/dist` |
| `npm run blocks:generate` | Regenerate `src/scss/_blocks.scss` manually |
| `npm run docs:dev` | Run this documentation site locally |
| `npm run docs:build` | Build the documentation site |
| `npm run docs:preview` | Preview the built documentation site |

Each stage also has its own script (`css:build`, `css:admin:build`, `css:login:build`, `js:main`, `blocks:js`, `components:js`, `singles:js`). See `package.json`.

## Sass import paths

The build passes `--load-path=.`, so the theme root is the base for imports:

```scss
@use 'src/scss/variables' as v;
```

Never count `../` levels.

## Build pipeline

```
SCSS → Sass (compile) → PostCSS (autoprefix) → CSS
JS   → esbuild (bundle + minify) → JS
```

Source maps are generated in dev mode only. `/dist` is committed so deploys don't need a build step.

## Launch checklist

- Set the real GTM ID in `lib/analytics.php` and list the live hostnames in `dfree_is_production()` (see [Analytics](/analytics)).
- Add fonts in `lib/fonts.php` if the site uses self-hosted fonts (see [Fonts](/fonts)).
- Run `npm run build` and deploy `/dist`.
- Delete `blocks/manifest.json`, `components/manifest.json` and `singles/manifest.json` on the server, or reactivate the theme, so the registries rebuild.
