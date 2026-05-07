# Modern WP Starter Theme

A lightweight, opinionated WordPress starter theme for developers who want a clean foundation without the bloat of `_s` or full page builders. Designed around modern tooling: **Vite** for assets, **SCSS** with module imports, **ACF Blocks** auto-discovery, and a strict separation between concerns.

> Built and used in production by [Andrey Dovbysh](https://www.linkedin.com/in/andreydovbysh-wordpress) — Senior WordPress / PHP developer with 19+ years of web development experience.

## Features

- **Vite-based asset pipeline** with HMR in dev and hashed builds + manifest in production.
- **SCSS architecture** with design tokens, BEM-style component files, and modular `@use` imports (no global pollution).
- **ACF Blocks auto-loader** — drop a folder under `/blocks/{name}/` with a `block.json` and it's registered automatically.
- **Security hardening out of the box**: removes WP version fingerprints, kills XML-RPC, blocks REST user enumeration for guests, anonymises login errors, strips emoji bloat.
- **Clean module separation**: `functions.php` only loads `inc/*.php` modules; nothing fat-clientside.
- **Production-ready defaults**: lazy-loaded images, async/decoding hints, skip-link, sticky header, responsive grid, accessible nav.
- **No jQuery, no Bootstrap, no bloat**.

## Requirements

- WordPress 6.0+
- PHP 8.0+
- Node.js 18+ (only for development; production sites only need the compiled `assets/dist/`)
- Optional: ACF Pro 6.0+ (for blocks)

## Installation

```bash
# 1. Clone into wp-content/themes
cd wp-content/themes
git clone https://github.com/andreydovbysh/modern-wp-starter-theme.git modern-wp-starter
cd modern-wp-starter

# 2. Install dev dependencies
npm install

# 3. Build assets for production
npm run build
```

Then activate **Modern WP Starter** in WordPress admin → Appearance → Themes.

## Development

For live reload during development, add this to `wp-config.php`:

```php
define( 'MWS_VITE_DEV', true );
```

Then run:

```bash
npm run dev
```

The theme will load assets from `http://localhost:5173` with HMR. When you're done, remove the constant (or set it to `false`) and run `npm run build`.

## Project structure

```
modern-wp-starter/
├── assets/
│   ├── dist/           # Compiled (gitignored)
│   ├── js/main.js      # JS entry
│   └── scss/           # SCSS source
│       ├── main.scss
│       ├── _variables.scss
│       ├── _base.scss
│       ├── _layout.scss
│       ├── components/
│       └── blocks/
├── blocks/             # ACF blocks (auto-discovered)
│   └── hero/
│       ├── block.json
│       └── render.php
├── inc/                # Theme modules
│   ├── setup.php       # Theme supports, menus, image sizes
│   ├── enqueue.php     # Vite-aware asset loading
│   ├── security.php    # Hardening
│   ├── acf-blocks.php  # Block auto-loader
│   └── template-helpers.php
├── template-parts/     # Reusable partials
├── functions.php
├── header.php / footer.php
├── index.php / page.php / single.php / 404.php
├── style.css
├── vite.config.js
├── package.json
└── README.md
```

## Adding a new ACF block

Create a new folder under `/blocks/{name}/` with at least:

- `block.json` — block metadata, ACF mode, render template
- `render.php` — markup output

The `inc/acf-blocks.php` loader picks it up on `init`.

## Security choices

The `inc/security.php` module enforces a baseline that's appropriate for most production sites. If you don't want a particular hardening (e.g. you do use XML-RPC for the Jetpack app), comment out the relevant `add_filter` line.

## License

[MIT](LICENSE) — use freely in client projects, agency work, or your own products.

## Author

**Andrey Dovbysh** — Senior WordPress / WooCommerce developer, available for remote contracts.
[LinkedIn](https://www.linkedin.com/in/andreydovbysh-wordpress) · [Portfolio](https://jbstudio.pro/) · andrew.dowbysh@gmail.com
