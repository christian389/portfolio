# My Portfolio (WordPress theme)

One-page classic theme: SASS → `assets/css/main.css`, modular PHP sections, jQuery + GSAP (ScrollTrigger) with OOP section classes.

## Setup

1. Activate **My Portfolio** under **Appearance → Themes**.
2. **Settings → Reading**: set **Your homepage displays** to **A static page** and choose your front page (or use “Home” as the posts page is optional). WordPress will use `front-page.php` for the homepage.
3. **Appearance → Menus**: create a menu with custom links to `#hero`, `#about`, `#projects`, `#contact` and assign it to **Primary (one-page anchors)**. If unset, the theme shows a fallback anchor menu.

## CSS build

Requires Node.js (LTS recommended).

```bash
npm install
npm run build
```

Watch during development:

```bash
npm run watch
```

Compiled `assets/css/main.css` is committed-friendly for simple deploys; re-run `npm run build` after SCSS changes.

## Stack

- PHP templates + `get_template_part()` sections in `template-parts/sections/`.
- `assets/scss/` compiled with the `sass` npm package only.
- GSAP + ScrollTrigger from CDN (see `functions.php`).
- `prefers-reduced-motion`: hero sets visible state; scroll reveals are skipped when reduced motion is requested.
