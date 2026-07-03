# Capital City Computer — WordPress Theme

A custom, hand-built WordPress theme for **[capitalcitycomputer.com](https://capitalcitycomputer.com)**, a residential computer-repair business I started in Nashville, TN in 2020, right out of college.

The idea was simple: help people who didn't grow up with computers. I built this site, put up signs around the neighborhood, and went out on house calls — fixing viruses, recovering files from failing hard drives, speeding up slow machines, setting up printers, and repairing laptops and desktops. This repository is the theme that powered the website.

> **Note:** This is a from-scratch theme (no page builder, no starter theme). Every template, style, and the SVG artwork were written by hand.

---

## Highlights

- **Hand-coded WordPress theme** — custom `front-page.php`, page templates, reusable template parts, and a `functions.php` that wires it all together. No Elementor, no Divi, no purchased theme.
- **Custom template router** — a `page_template` filter maps child pages to templates grouped by their top-level parent (e.g. any child of *Services* resolves to `services/page-{slug}.php`), keeping related sub-pages organized on disk.
- **SCSS + Laravel Mix build pipeline** — component-based styles in `src/*.scss` compiled to a single `dist/app.css`, plus a small jQuery bundle for the mobile menu.
- **Reusable template parts** — shared `subheader`, `testimonials`, and `reviewus` partials passed arguments via `get_template_part()`.
- **Hand-drawn SVG artwork** — the logo (full + compact), icons, and decorative shapes are inline SVG for crisp rendering at any size.
- **Responsive mobile navigation** — a slide-out hamburger menu with an "Explore" panel of popular services and promotions.

## Tech stack

| Area        | Tooling                                             |
| ----------- | --------------------------------------------------- |
| CMS         | WordPress (classic PHP templates)                   |
| Language    | PHP, HTML5, SCSS, JavaScript (jQuery)               |
| Build       | [Laravel Mix](https://laravel-mix.com/) 5 (Webpack) |
| Styles      | SCSS with Bootstrap 4 as a base                     |
| Fonts       | Google Fonts (Roboto)                               |

## Pages & features

- **Home** (`front-page.php`) — hero, feature callouts, certification/award section, and a "request a quote" call to action.
- **Services** (`page-services.php`) — overview with icon links to individual service pages.
- **Service detail pages** (`services/`) — Computer Repair, Computer Speedup & Cleanup, Printer Installation & Repair, and Phone Help.
- **Locations** (`page-locations.php`) — service-area info and how a house call works.
- **Testimonials** (`page-testimonials.php`) — customer reviews plus a "review us" panel.
- **Careers** (`page-careers.php`) — open positions listing.
- **Free Quote** (`page-quotes.php`) — an express quote request form.

## Project structure

```
ccc-theme/
├── functions.php          # Theme setup, asset enqueue, child-template router
├── header.php             # <head>, site header, and slide-out mobile menu
├── footer.php             # Footer columns, social links, copyright
├── front-page.php         # Home page template
├── page-services.php      # Services overview
├── page-locations.php     # Service area
├── page-testimonials.php  # Reviews
├── page-careers.php       # Careers
├── page-quotes.php        # Quote request form
├── services/              # Child templates for individual services
│   ├── page-computer-repair.php
│   ├── page-computer-speedup.php
│   ├── page-printers.php
│   └── page-phones.php
├── template-parts/        # Reusable partials (subheader, testimonials, reviewus)
├── src/                   # SCSS + JS source
│   ├── app.scss           # Imports every component partial
│   ├── *.scss             # Per-component styles (_hero, _footer, _services, ...)
│   └── header.js          # Mobile menu behavior
├── dist/                  # Compiled app.css / app.js (built by Laravel Mix)
├── images/                # Theme SVG assets
├── style.css              # WordPress theme header
├── webpack.mix.js         # Build configuration
└── package.json
```

## Getting started

This is a WordPress theme, so it runs inside a WordPress installation.

1. Copy the `ccc-theme` folder into your site's `wp-content/themes/` directory.
2. In **wp-admin → Appearance → Themes**, activate **Capital City Computer**.
3. To rebuild the CSS/JS after editing anything in `src/`:

   ```bash
   npm install
   npm run dev     # one-off development build
   npm run watch   # rebuild on change
   npm run prod    # minified production build
   ```

   The compiled `dist/app.css` and `dist/app.js` are committed so the theme works without a build step.

> **Heads-up on images:** the templates reference images by their WordPress media-library attachment IDs (e.g. `wp_get_attachment_image(29, 'full')`). Those media files live in the site's database/uploads, not in this repo, so image slots will be empty on a fresh install until equivalent media is uploaded.

## Notes on this cleanup

This theme was originally built in 2020. Before archiving it here I made a few small, non-cosmetic improvements while leaving the original design and structure intact:

- Fixed a `functions.php` call that passed a function result into `reset()` by reference (a notice in PHP 7 and an error under PHP 8) by using `end()` on a stored array instead.
- Added cache-busting asset versions based on file modification time, plus standard theme supports (`title-tag`, `post-thumbnails`, `html5`).
- Modernized `header.php` to use `language_attributes()`, `bloginfo('charset')`, the `title-tag` feature, and `body_class()`.
- Rewrote the mobile-menu JavaScript, removing a stray `console.log` and dead no-op branches, and rebuilt the `dist/` bundle to match.
- Fixed a mismatched HTML tag on the Computer Repair page and filled in the theme/package metadata.

## License

Released under the [MIT License](LICENSE).
