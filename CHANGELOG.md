# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.1.0] - 2026-12-04

### Added
- **New site header** on every page, laid out like
  [Calendariums](https://calendariums.necessarythings.dev/)' header and styled for this site. It
  replaces the old bar (a tiny logo next to an all-caps name, with only `INITIALIZE_APP` on the right
  on the landing page and nothing on the calculator).
  - Brand: the logo as a full tile next to "Age **Calculator**".
  - Laptop and up: pill menu (Home, Calculator, How it works, Source code), with the current page
    highlighted, plus a "Calculate a date →" button. On the calculator that button puts the cursor in
    the date field instead of reloading.
  - Below 1024px: a menu button opens the same links. `nav.ts` (1.2 kB) closes the menu on Escape,
    an outside click, or a link.
  - The header stays at the top while scrolling.
- **New site footer** on every page, on its own charcoal background (the same `#161615` as
  Calendariums) so it isn't mistaken for the main navigation. It is built on the same structure as
  [Calendariums](https://calendariums.necessarythings.dev/)' footer and styled for this site:
  - About + "Ask AI about Age Calculator" (ChatGPT, Claude, Grok, Perplexity), next to a
    "Calculate any date" form (works without JavaScript) and four "Today" tiles (date, day of the
    year, ISO week, quarter), each linking to that calculation.
  - Link columns: Explore, Count down (New Year, next leap day, next decade), Look back
    (historic dates), and "Count from a decade" shortcuts.
  - Highlights row and a "Designed and developed by Abdur Rahman Emon" credit.
  - The server renders the date facts for its own date; `footer.ts` (1.5 kB) switches them to
    the visitor's local date. PHP and TypeScript give identical results for every day from 1900
    to 2200. It replaces the two separate per-page footers.
  - Inter's 500 weight is now declared (same font file), so medium text no longer renders as regular.

### Changed
- Version badges (landing page, footer, README) bumped to **v2.1**.
- **README rewritten for the public repository.** Real screenshots replace the stock photo. New
  sections: how to use the calculator and link to a result, the calculation rules with worked
  examples, an FAQ (leap-day birthdays, time zones, date range, offline use, browsers), privacy and
  cookies, the JSON API's fields and errors, production environment settings, contributing and
  security reporting. The site's "How it works" links point to its new
  `#how-the-calculation-works` section.
- Added the `LICENSE` file (MIT). `composer.json` and the README already declared MIT, but the
  repository had no licence text.
- **Stack upgrade.**
  - PHP `^8.2` → `^8.4.1` (tested on 8.4 and 8.6); Laravel 11 → 13.43; Symfony 7 → 8.1; PHPUnit 11 → 13.
  - Vite 6 → 8.3; `laravel-vite-plugin` 1 → 3.2; TypeScript 5.9 → 6.0; Tailwind CSS 3.4 → 4.3.
    Node.js 22.12+ is now required.
  - Versions follow a 14-day release cooldown on mature lines (stable releases only); security fixes
    are the exception. TypeScript stays on 6.0 because 7.0 is a full compiler rewrite with a single
    stable release so far. npm ranges allow patch updates only, and Composer resolves for PHP 8.4.1.
  - `public/index.php`, `artisan` and `phpunit.xml` were refreshed from the Laravel 13 skeleton.
  - CSRF exclusion now uses Laravel 13's `preventRequestForgery(except: [...])`.
- **Tailwind 4 migration.** The config moved into `resources/css/app.css` (`@theme`, `@source`);
  `tailwind.config.js` and `postcss.config.js` were deleted. Renamed utilities were
  updated, and v3 spacing/line-height behaviour pinned. The Tailwind 3 hex palette is kept for the
  colors in use, so the UI renders pixel-identical to before the upgrade.
- **Self-hosted fonts.** Inter and JetBrains Mono are downloaded at build time by
  `laravel-vite-plugin` and served from `/build` via the `@fonts` directive, so there are no
  requests to Google Fonts.
- **`deploy.sh`.** Checks PHP and Node versions, installs production dependencies only
  (`--no-dev`, `npm ci`), creates a production `.env` (`APP_DEBUG=false`) on the first run and
  never overwrites an existing one, then builds and caches.
- **Sessions use the `array` driver.** The app stores no session data; the `file` driver wrote one
  file per cookieless request to `storage/framework/sessions`, so a request loop could fill the disk.
- New `composer setup`, `composer dev`, `composer test` and `npm run typecheck` scripts.
- **Live domain: https://age-calculator.necessarythings.dev.** `deploy.sh` writes it as `APP_URL`
  (with `SESSION_SECURE_COOKIE=true`) when it creates `.env`, and warns if an existing `.env`
  differs. In production all URLs are built from `APP_URL`, so assets stay `https://` behind a
  TLS-terminating proxy and a spoofed `Host` header can't change them.
- **Leaner repo.**
  - `config/` holds only what differs from Laravel's defaults (`cache.php`, `filesystems.php`,
    `queue.php`, `session.php`, trimmed to those keys); `.env.example` lists only the settings the app reads.
  - The landing page now extends the shared layout instead of duplicating it, and no longer
    loads the calculator script. The result fade-in CSS moved from an inline `<style>` into `app.css`.
  - `@tailwindcss/forms` was replaced by the four date-field rules it still contributed
    (pixel-identical). Unused colour shades, font weights and no-op utility classes were removed.
  - `logo.png` (41.4 → 33.6 kB) and `favicon.ico` (3.4 → 1.5 kB) were re-encoded losslessly.
  - Built assets: CSS 44.8 → 37.9 kB, JS 10.0 → 8.7 kB, font CSS 4.0 → 2.9 kB.
- `composer.json` now carries the project's own name and description instead of the Laravel
  skeleton's.
- Test count grew from 11 to 51.

### Fixed
- **Saved inputs are restored.** Visiting `/app` without query parameters now restores the
  last target and origin dates from cookies and recalculates. Previously the cookies were
  written but never read. Cookie names changed from `howlong_*` to `age_calc_*`; legacy
  cookies are removed automatically.
- **Server and browser always agree.** The PHP service and the TypeScript util now share one
  explicit algorithm (strict calendar dates, whole months without overflow, then days),
  cross-checked during development over 5,700+ date pairs in seven timezones (a one-off
  harness, not part of the test suite). This fixes month-end and
  leap-day mismatches (e.g. 2000-02-29 → 2023-01-28 showed 22y 11m 0d in the browser instead
  of 22y 10m 30d), DST hour/second totals off by one, and wrong spans across days some zones
  skipped (Kiribati 1994-12-31, Samoa 2011-12-30).
- **Local "today".** The browser recalculates on load, so links without `from` reflect the
  visitor's local date instead of the server's UTC date.
- **Direction labels.** The browser no longer replaces `ARCHIVED_RECORD` / `PROJECTED_EVENT` /
  `CURRENT_STATE` with different text after recalculating; labels come from the markup.
  Number formatting now matches the server (e.g. `1.00` weeks).
- **Crash on array query parameters.** `/app?date[]=x` returned a 500; it is now ignored.
- **Strict date validation.** Relative phrases (`tomorrow`, `+5 years`) and impossible dates
  (`2025-02-30`, which used to become March 2) are rejected on the server and the client.
- **`POST /calculate` works.** It returned 419 (CSRF) to every caller. It is now a stateless
  JSON endpoint without CSRF, and always returns JSON `422` errors.
- **Form works without JavaScript.** The form submits `date`/`from` to `/app` as a GET, and the
  origin-date field is shown when JavaScript is off (its toggle needs JavaScript).
- **No database required.** Sessions use the `array` driver, the cache `file` and the queue
  `sync`; the unused migrations and the migrate step in `deploy.sh` were removed.
- **Error suppression removed from `public/index.php`.** The real cause, the deprecated
  `PDO::MYSQL_ATTR_SSL_CA` constant on PHP 8.5+, is gone (Laravel 13's defaults use `Pdo\Mysql`).
- **`php artisan test` runs again.** It aborted on the missing `tests/Unit` directory; the
  service tests now live there.
- **Assets.** `favicon.ico` was an empty file and `logo.png` was a JPEG; both are now real
  ICO/PNG files.
- The calculator page has its own `<title>` (the `$title` layout variable was never set).
- **Accessibility.**
  - Looping and flickering animations stop when the OS requests reduced motion.
  - Results, errors and copy/share feedback are announced through a polite live region.
  - The custom checkbox shows a focus ring, and clicking the middle of it now toggles it (the
    hidden checkmark used to swallow the click).
  - All text meets WCAG AA contrast: brighter small labels, subtitle and footers.
  - The required `*` is visible (it was pulsing at 10–20% opacity).
  - The page has a `<main>` landmark; the decorative logo has `alt=""`.
- **Date fields no longer block standard keys** (Escape, Home/End, PageUp/PageDown, F5, the `.`
  separator); only letters are filtered.
- **"Custom origin" edge cases.** Unticking it hides the result that was measured from the old
  origin, so it can't be shared with a link that no longer contains that origin. Ticking it but
  leaving it empty shows an error instead of silently using today.
- **Reset** no longer adds a duplicate browser-history entry.
- **Copy / Share** labels no longer get stuck on "Copied!" after quick repeat clicks; failures
  show "Copy failed". Copied text now includes total seconds.
- `CMD/CTRL+K` works with Caps Lock on; the footer hint now says `CMD/CTRL`.
- Date cookies are marked `Secure` on HTTPS.
- Unused signed `/storage/{path}` routes are no longer registered (`'serve' => false`).
- **Deploys on hosting panels no longer fail with "SQLite needs its database file created".**
  Panel deploy scripts run `php artisan migrate`, which needs `database/database.sqlite`, and a
  panel-generated `.env` with Laravel's stock `SESSION_DRIVER`/`CACHE_STORE`/`QUEUE_CONNECTION=database`
  made every page return 500. The `database/` folder is back (empty), `deploy.sh` creates the empty
  SQLite file, and sessions/cache/queue are fixed to `array`/`file`/`sync` in `config/`.
- **Glass card blur.** The card's `backdrop-filter` was lost in the build (only the `-webkit-`
  copy survived, which Chrome ignores); it now applies.
- Focusing or hovering anything in the calculator card no longer lights up the date fields'
  accent bars and the result's top glow (a stray `group` class on the card).
- The landing-page heading no longer contains `<div>` elements (invalid inside `<h1>`).
- The landing-page "INITIALIZE_APP" glitch effect works again (Tailwind's `hover:` prefix on a
  custom class never generated CSS).
- **Small phones (under 360px wide, e.g. 320px iPhone SE / Galaxy Fold).** The landing heading
  "CALCULATOR" was wider than the screen, which pushed the whole hero past the right edge and cut
  off text and the button. The heading now steps down to `text-4xl` there, and the nav shows only
  the logo icon (the name stays for screen readers) so it can't collide with `INITIALIZE_APP`.
  Checked on 30 screen sizes from 280px to 5120px (phones, landscape, tablets, 5:4, 16:9, 16:10,
  21:9, 32:9, 4K); everything at 360px and wider renders pixel-identical to before.
- The warning icon next to long error messages no longer gets squeezed (down to 4px wide on
  phones); it keeps its 16px size.
- **`/robots.txt` returned 404 on the live site** because the host's deploy didn't publish the
  static `public/robots.txt`. Laravel now serves it from a route (plain text, cached for a day,
  no session cookies), so it no longer depends on a file being present on the server.

### Removed
- Unused Laravel Breeze scaffolding (`ProfileUpdateRequest`, `AppLayout`, `GuestLayout`,
  `User` model, factory, seeder, migrations) and the `laravel/breeze` dev dependency.
- Unused `alpinejs`, `axios` and `date-fns` packages, plus `resources/js/app.js` and
  `resources/js/bootstrap.js`. The JS bundle shrank from 50.9 kB to 8.7 kB.
- Laravel Sail, Tinker, Faker, Mockery, `@tailwindcss/forms`, `autoprefixer`, `postcss` and
  `@types/node`, plus the unused `float-slow` animation.
- Empty or unused files: `AppServiceProvider`, the base `Controller`, `routes/console.php`
  (the `inspire` command), the old migrations, and the `app`, `auth`, `database`, `logging`,
  `mail` and `services` config files (Laravel's built-in defaults apply).

## [2.0.0] - 2026-05-31

### Changed
- **Rebrand to "Age Calculator".** Renamed the application from "DBD / Distance Between Dates"
  to **Age Calculator** across all visible surfaces — top-left nav mark, hero, calculator
  heading, page `<title>`s, meta descriptions, the Web Share title, and `APP_NAME`.
- **Code-level rename (no behavior change).**
  - `DateDistanceService` → `AgeCalculatorService`
  - `DateDistanceController` → `AgeCalculatorController`
  - view folder `resources/views/date-distance/` → `resources/views/age-calculator/`
  - `DateDistanceTest` → `AgeCalculatorTest`
  - `resources/js/utils/dateDistance.ts` → `resources/js/utils/ageCalculator.ts`
    (`calculateDateDistance` → `calculateAge`)
  - type `DateDistanceResult` → `AgeResult`; class `DateDistanceApp` → `AgeCalculatorApp`
- Landing-page version badge bumped to **v2.0**.
- The `/app` and `/calculate` URLs, route names, and the public domain are intentionally
  unchanged so existing links keep working.

### Fixed
- **Direction bug.** `getDirection` compared the target date to *now* instead of to the
  origin (`from`) date, so it mislabeled past/future whenever a custom origin was supplied.
  It is now computed relative to `from`, matching the client-side logic.
- **Human-readable phrasing.** Restored the documented `ago` / `from now` suffix in both the
  PHP service and the TypeScript util, so the server render and the client recalculation
  produce identical strings.
- **Landing-page crash.** `app.ts` (loaded on every page) no longer throws a `TypeError` when
  the calculator form is absent.
- **Fonts.** Inter + JetBrains Mono are now actually loaded from Google Fonts (they were
  declared in CSS but never fetched); `tailwind.config.js` was aligned with the CSS variables.
- **Tests.** Feature tests now target `/app` with assertions on real rendered content; added
  coverage for direction-relative-to-origin, the directional suffix, and a multi-component
  breakdown. `@vite` is stubbed via `withoutVite()` so HTTP tests don't require a built manifest.

### Removed
- Unused `resources/js/app.js` (Alpine) entry from the Vite input.

## [1.0.0] - 2026-02-25

### Added
- Initial release (as "Distance Between Dates"): a server-rendered Laravel 11 + Blade
  calculator with client-side `date-fns` recalculation — years/months/days breakdown plus
  cumulative totals (days, weeks, hours, seconds).
- Deep linking via `?date=&from=`, cookie + URL state persistence, copy & share actions,
  reset, and a `CMD+K` focus shortcut.
- Cyber-glassmorphism UI with the custom digital-hourglass logo.
