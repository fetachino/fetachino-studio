# FETACHINO®

### A studio for digital objects — editorial commerce, built in plain PHP.

A complete storefront and publishing platform for a fictional limited-edition print studio. No framework, no runtime dependencies, no build step: just PHP 8, SQLite, semantic HTML, one stylesheet, and one small JavaScript file.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![Dependencies](https://img.shields.io/badge/runtime_dependencies-0-D8FF3E?style=flat-square)](#)
[![License](https://img.shields.io/badge/license-MIT-2B3BFF?style=flat-square)](LICENSE)

![FETACHINO home page](docs/screenshots/home.png)

---

## The idea

Most portfolio e-commerce is a template with a logo dropped into it. FETACHINO is the opposite: a small, opinionated studio system where the **editorial voice, the objects, the checkout, and the back office** are one continuous piece of design.

The storefront sells six fictional editions. The journal publishes field notes. The studio console handles the catalogue, orders, stock, publishing, and the mailing list. Everything is real and operational — including the parts most demos fake.

> The edition is a promise. A number written in pencil still matters in a world that can duplicate anything.

---

## A look inside

| Storefront | Studio console |
| --- | --- |
| ![Shop](docs/screenshots/shop.png) | ![Studio console](docs/screenshots/studio.png) |

| Edition detail | Mobile |
| --- | --- |
| ![Edition detail](docs/screenshots/edition.png) | ![Mobile cart](docs/screenshots/mobile-cart.png) |

---

## What is included

### Storefront

- **Home** with a full-bleed photographic hero, editorial chapter system, featured editions, journal teasers, and a newsletter capture form.
- **Editions archive** with full-text search, medium filters, and curated / newest / price sorting — all shareable via query string.
- **Edition detail** with edition meter, signed-and-numbered assurances, quantity stepper, materials disclosure, and structured related works.
- **Cart** as both a slide-over drawer and a full page, with stock-aware quantities, a complimentary-shipping meter, and JSON updates.
- **Guest checkout** with server-side validation, stock reservation inside a transaction, sequential order numbers, and a private confirmation token.
- **Order confirmation** with an itemised summary, shipping address, payment note, and a status timeline.
- **Collection account** with profile editing, password changes, and order history matched by account or email.
- **Journal** with category filters, reading time, editorial article rendering, and related entries.
- **Studio page** with the practice's point of view, process, and contact details.
- **Auth** with registration, login, session regeneration, and rate limiting.

### Studio console

- **Dashboard** with lifetime revenue, order count, average order, subscriber count, a 14-day revenue chart, order pipeline, recent orders, and top sellers.
- **Editions** — create, edit, publish, archive, delete, and manage stock. Artwork is selected from a curated local library.
- **Orders** — filter by status, inspect line items and customer details, update fulfilment status, and export the full order book as CSV.
- **Journal** — create, edit, publish, and delete field notes with draft/published states.
- **The list** — subscriber list with CSV export and growth stats.
- **Audit log** for sensitive console actions.
- **Responsive console navigation** with an off-canvas sidebar under 900px.

### Platform

- **Custom PHP framework** — front controller, PSR-4 autoloader, route parameters, middleware pipeline, container, PDO repositories, and a PHP view layer.
- **Security by default** — prepared statements everywhere, CSRF on every state-changing request, password hashing, hardened session cookies, login throttling, output escaping, and a strict Content-Security-Policy.
- **SEO and distribution** — dynamic `sitemap.xml`, RSS `feed.xml`, `robots.txt`, and a small JSON API.
- **No JavaScript framework** — about 660 lines of dependency-free progressive enhancement: cart drawer, quantity controls, mobile navigation, scroll reveals, reduced-motion support, and canvas artwork.
- **Self-hosted typography** — Instrument Serif, Manrope, and IBM Plex Mono as `woff2`, with no third-party requests at runtime.
- **SQLite by default** — the PDO layer also understands MySQL and PostgreSQL DSNs; the shipped DDL targets SQLite.

---

## Quickstart

### Requirements

- PHP **8.2+** with `pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo`, and `openssl`
- A writable `storage/` directory
- Nothing else. No Composer install, no Node build, no database server.

### Run it

```bash
cp .env.example .env
php bin/setup.php --fresh
php -S localhost:8000 -t public public/router.php
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
php bin/setup.php --fresh
php -S localhost:8000 -t public public/router.php
```

Open <http://localhost:8000>. The setup command creates the SQLite database, seeds six editions, four journal entries, twelve orders, and the demo accounts.

### Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Studio admin | `studio@fetachino.com` | `atelier-2026` |
| Collector | `collector@fetachino.com` | `collector-2026` |

> **These are demo credentials.** Change both passwords in `.env` before putting this on a public host, then run `php bin/setup.php --fresh` again. See [Security](#security) for the full production checklist.

### Useful commands

```bash
php tests/run.php             # dependency-free test suite
php bin/setup.php --fresh     # reset and reseed the local database
php -l src/Core/Auth.php      # lint a file
```

The test suite covers helpers, validation, repositories, the cart pricing model, shipping thresholds, stock clamping, order line-item grouping, and audit entries:

```text
 16 passed, 0 failed, 54 assertions
```

---

## How a request flows

```text
public/index.php
    └── src/bootstrap.php          loads .env, config, database, session
        └── App\Core\Application   container + middleware + error handling
            └── App\Core\Router    matches method + path, runs middleware
                └── Controller      validates, calls a repository/service
                    ├── Repository  prepared SQL, no business logic in views
                    └── View        plain PHP template + layout
```

The application is deliberately small enough to read in an afternoon:

```text
bin/setup.php                 one-command install / reset
config/app.php                environment-driven configuration
database/schema.sql           SQLite schema and indexes
public/                       front controller, router, assets, artwork
resources/views/              layouts, pages, partials
routes/web.php                every public, account, API, and admin route
src/Core/                     Application, Router, Request, Response,
                              Session, Csrf, Auth, Database, Validator, View
src/Controllers/              thin HTTP layer
src/Repositories/             Product, Post, Order, Subscriber
src/Services/                 Cart and Audit
src/Support/                  Env, Config, DatabaseSeeder
tests/run.php                 no-framework test runner
```

---

## Routes at a glance

| Method | Path | Purpose |
| --- | --- | --- |
| `GET` | `/` | Home |
| `GET` | `/shop` | Editions archive with search, medium, sort |
| `GET` | `/shop/{slug}` | Edition detail |
| `GET` | `/cart` | Full cart |
| `POST` | `/cart/add` · `/cart/update` · `/cart/remove` | Cart mutations |
| `GET` | `/checkout` | Checkout form |
| `POST` | `/checkout` | Place order (transactional stock reservation) |
| `GET` | `/order/{token}` | Private order confirmation |
| `GET` | `/journal` · `/journal/{slug}` | Journal index and article |
| `GET` | `/studio` | Practice page |
| `POST` | `/newsletter` | Subscribe |
| `GET` | `/login` · `/register` | Auth forms |
| `GET` | `/account` | Collection account |
| `GET` | `/admin` | Studio dashboard |
| `GET` | `/admin/products` · `/admin/orders` · `/admin/journal` · `/admin/subscribers` | Console sections |
| `GET` | `/admin/orders.csv` · `/admin/subscribers.csv` | CSV exports |
| `GET` | `/api/products` · `/api/journal` · `/api/cart` · `/api/stats` | JSON API |
| `GET` | `/sitemap.xml` · `/feed.xml` · `/robots.txt` · `/health` | Distribution and health |

All POST routes require a CSRF token. `/admin/*` requires an authenticated administrator; `/account` requires any authenticated user.

---

## Data model

| Table | Holds |
| --- | --- |
| `users` | Collectors and studio administrators, hashed passwords, roles |
| `products` | Editions, stock, edition size, medium, dimensions, artwork, status |
| `posts` | Journal entries, category, accent, reading time, publication state |
| `orders` | Customer snapshot, totals, status, private public token |
| `order_items` | Immutable line-item title and price at purchase time |
| `subscribers` | Newsletter list |
| `login_attempts` | Login throttling windows |
| `audit_log` | Actor, action, entity, metadata, timestamp |

Orders store a **snapshot** of each line item, so later catalogue edits never rewrite history. Stock is decremented with a guarded `UPDATE ... WHERE stock >= ?` inside the order transaction; if any line fails, the entire order rolls back.

---

## Design system

The visual language is built to feel like a printed studio catalogue rather than a startup landing page.

- **Palette** — bone `#F2EFE9`, ink `#111111`, acid `#D8FF3E`, cobalt `#2B3BFF`, vermillion `#FF4B23`.
- **Type** — Instrument Serif for display, Manrope for text, IBM Plex Mono for labels and metadata.
- **Layout** — a 12-column editorial grid, hairline rules, oversized folios, generous negative space, and small-caps metadata. Left and right edges share one gutter at every width; nothing is staggered or tilted.
- **Artwork** — six original generative SVGs, each built from the edition's own colour logic. The home hero is a photograph; the edition art stays the product.
- **Hero** — a full-bleed photograph of curved paper rising out of the dark, seen whole on the first screen, with the headline set on its calm left side and the CTA running to the same right edge. It enters once on load.
- **Photography** — four licensed photographs of paper, books, and binding carry the hero and the material sections. They are context for the studio's thinking, never presented as edition artworks, and carry no captions.
- **Motion** — one entrance on load, a 2px card lift, a 1.02–1.03 image zoom, drawing underlines, and a cart drawer. No scroll-triggered reveals, parallax, carousels, or timed tabs. All motion stops under `prefers-reduced-motion`.
- **Responsive** — tested at 390, 768, 1024, and 1440 px, including the console's off-canvas navigation.

The layout follows the [taste-skill](https://github.com/Leonxlnx/taste-skill) house rules: type does the work, every visual is checked at four widths, a section holds one screen where it can, and interaction is limited to hover, press, and one load entrance.

The stylesheet is intentionally hand-written. There is no utility-class layer to decode: sections are named after the object they style.

### Photography credits

The photographs are used as material and context, not as FETACHINO products.

- **Brandi Redd**, *Scattered white paper*, [CC0](https://creativecommons.org/publicdomain/zero/1.0/) — [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Scattered_white_paper_(Unsplash).jpg).
- **Nenad Stojkovic**, *Close-up of stacked books*, [CC BY 2.0](https://creativecommons.org/licenses/by/2.0/) — [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Close-up_of_stacked_books._(51539890528).jpg).
- **Dietmar Rabich**, *Spiralbindung*, [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) — [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Spiralbinder%C3%BCcken_--_2022_--_9722.jpg).
- **Dietmar Rabich**, *Papierkanten*, [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/) — [Wikimedia Commons](https://commons.wikimedia.org/wiki/File:Papierkanten_--_2020_--_9535.jpg). Used for the home hero.

Images are resized, cropped, and colour-graded for the site. The same attribution appears in the footer and in `public/assets/photos/credits.json`.

---

## Security

This is a demonstration, but the mechanics are production-shaped:

- **SQL** — every value is bound through PDO prepared statements; sort keys are matched against a fixed list.
- **CSRF** — a per-session token is verified on every POST, including JSON cart requests.
- **Sessions** — strict mode, HTTP-only, SameSite=Lax, ID regeneration on login, idle expiry, and secure-cookie support.
- **Passwords** — `password_hash()` with the default modern algorithm and `password_verify()`; rehash on login when needed.
- **Login throttling** — attempts are recorded by email and IP and windowed before a session is issued.
- **Output** — every dynamic value passes through `e()`; article markup is rendered by a deliberately small, escaping-only formatter.
- **Headers** — CSP, `nosniff`, strict referrer policy, permissions policy, frame denial, and HSTS in production.
- **Orders** — confirmation URLs use a 48-character random token; no sequential order ID is exposed to customers.
- **Admin** — role checks run as route middleware, not inside individual views.

### Before deploying

1. Set `APP_ENV=production`, `APP_DEBUG=false`, and a fresh `APP_KEY`.
2. Set `SESSION_SECURE=true` and serve only over HTTPS.
3. Replace the demo passwords, or remove the demo accounts from the seeder.
4. Point the web server's document root at `public/` — never at the repository root.
5. Keep `storage/` outside the document root (the included `.htaccess` also denies it on Apache).
6. Back up `storage/database.sqlite` (and its `-wal` / `-shm` files), or move to MySQL/PostgreSQL with an equivalent schema.
7. Add a real mail transport if you want confirmation emails. The current build intentionally sends nothing; the private confirmation link is the source of truth.

---

## Limitations, stated plainly

- **Payment is simulated.** The checkout creates a real order and reserves stock, but no card is charged. The UI labels this as demo mode.
- **Email is not wired.** Confirmation, shipping, and newsletter messages are not sent. The subscriber list and order records are real.
- **SQLite is the shipped schema.** The PDO layer supports MySQL and PostgreSQL connections, but the DDL in `database/schema.sql` is SQLite-specific.
- **The artwork is fictional.** All six editions, the journal, and the studio history are invented for this demonstration. The three context photographs are licensed stock, credited above, and are not edition artworks.
- **Single-currency, single-locale.** Prices are USD; tax is treated as included. There is no multi-currency or tax engine.

These are deliberate boundaries, not hidden gaps: the interesting part is how much of a real studio system fits in a small, readable PHP codebase.

---

## License

Code is released under the [MIT License](LICENSE).

The typefaces are licensed under the SIL Open Font License 1.1. See [public/assets/fonts/LICENSE.md](public/assets/fonts/LICENSE.md) for copyright notices and the full license text.

All artwork, copy, and the FETACHINO identity are original to this project.

---

<p align="center"><strong>FETACHINO®</strong> · Studio for digital objects · Made slowly, in small numbers.</p>
