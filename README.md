<div align="center">

<a href="https://age-calculator.necessarythings.dev">
  <img src="public/images/logo.png" alt="Age Calculator logo" width="96" height="96">
</a>

# Age Calculator

**The exact time between any two dates: in years, months and days, plus total days, weeks, hours and seconds.**

Free, no sign-up, and the math runs in your browser.

[![Version](https://img.shields.io/badge/version-2.1.0-38bdf8?style=for-the-badge)](CHANGELOG.md)
[![License: MIT](https://img.shields.io/badge/license-MIT-38bdf8?style=for-the-badge)](LICENSE)
[![Live site](https://img.shields.io/badge/live-age--calculator.necessarythings.dev-0f172a?style=for-the-badge&logo=googlechrome&logoColor=38bdf8)](https://age-calculator.necessarythings.dev)

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4.1+-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![TypeScript 6](https://img.shields.io/badge/TypeScript-6-3178C6?style=flat-square&logo=typescript&logoColor=white)](https://www.typescriptlang.org)
[![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-38B2AC?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Vite 8](https://img.shields.io/badge/Vite-8-646CFF?style=flat-square&logo=vite&logoColor=white)](https://vite.dev)

[**Open the calculator**](https://age-calculator.necessarythings.dev/app) ·
[Report a bug](https://github.com/abdur-emon/age-calculator/issues/new?labels=bug) ·
[Request a feature](https://github.com/abdur-emon/age-calculator/issues/new?labels=enhancement) ·
[Changelog](CHANGELOG.md)

<br>

<img src=".github/screenshots/landing.webp" alt="The Age Calculator landing page: a dark, glowing 'Age Calculator' title with a Launch button" width="100%">

</div>

---

## Contents

- [What it does](#what-it-does)
- [Screenshots](#screenshots)
- [How to use it](#how-to-use-it)
- [How the calculation works](#how-the-calculation-works)
- [FAQ](#faq)
- [Privacy](#privacy)
- [JSON API](#json-api)
- [Run it yourself](#run-it-yourself)
- [Deploy to production](#deploy-to-production)
- [Under the hood](#under-the-hood)
- [Contributing](#contributing)
- [Security](#security)
- [License and credits](#license-and-credits)

---

## What it does

Pick a date and Age Calculator tells you exactly how long ago, or how far away, it is. You can count from today or from any other date.

| | |
|---|---|
| **Precise breakdown** | Years, months and days, e.g. *"26 years, 11 months, 3 days ago"*. |
| **Running totals** | Total days, weeks, hours and seconds for the same span. |
| **Past and future** | Birthdays, anniversaries, deadlines, countdowns: past dates read *"ago"*, future dates *"from now"*, and the same day reads *"Today"*. |
| **Any origin date** | Count from today, or tick *Use custom origin date* to measure between two dates of your choice. |
| **Shareable links** | Every result has its own URL (`/app?date=2000-01-01&from=2026-12-04`), so you can bookmark or send it. |
| **Copy and share** | Copy the full result as text, or share the link with your device's share sheet. |
| **Remembers you** | Your last dates are restored when you come back (stored only in your browser for 30 days). |
| **Leap-year aware** | 29 February, month ends and leap years follow clear, documented rules ([see below](#how-the-calculation-works)). |
| **Today, at a glance** | The footer shows today's date, day of the year, ISO week and quarter, plus one-click countdowns to New Year, the next leap day and the next decade. |
| **Works everywhere** | Phones to 5K screens, keyboard and screen readers, reduced-motion settings, and even with JavaScript turned off. |

## Screenshots

<table>
  <tr>
    <td width="50%" valign="top">
      <img src=".github/screenshots/calculator.webp" alt="The calculator showing 26 years, 11 months, 3 days ago, with totals of 9,834 days, 1,404.86 weeks, 236,016 hours and 849,657,600 seconds">
      <p align="center"><sub><b>The calculator.</b> 1 January 2000, counted from 4 December 2026.</sub></p>
    </td>
    <td width="50%" valign="top">
      <img src=".github/screenshots/mobile.webp" alt="Three phone screens: the landing page, a result, and the open navigation menu">
      <p align="center"><sub><b>On a phone.</b> Landing page, a result, and the menu.</sub></p>
      <br>
      <img src=".github/screenshots/footer.webp" alt="The site footer with Ask AI links, a quick date form, today's facts and link columns">
      <p align="center"><sub><b>The footer.</b> Today's facts, quick countdowns and historic dates.</sub></p>
    </td>
  </tr>
</table>

## How to use it

1. Open the **[calculator](https://age-calculator.necessarythings.dev/app)**.
2. Enter a **Target date**: a birthday, an event, a deadline.
3. Optional: tick **Use custom origin date** and enter a **From date**. Without it, the calculator counts from today.
4. Press **Process**. The result appears below with the breakdown and the totals.

Then:

- **Copy_Data** copies the result as plain text. **Share** opens your device's share sheet, or copies the link where sharing isn't available.
- **Reset** clears both dates and forgets them.
- Press <kbd>Ctrl</kbd> + <kbd>K</kbd> (<kbd>⌘</kbd> + <kbd>K</kbd> on a Mac) anywhere on the calculator to jump to the date field.

### Link straight to a result

The calculator reads its dates from the address bar, so any result can be linked, bookmarked or opened from another app:

| Parameter | Required | Format | Meaning |
|---|:---:|---|---|
| `date` | yes | `YYYY-MM-DD` | The target date. |
| `from` | no | `YYYY-MM-DD` | The date to count from. Defaults to today. |

```text
https://age-calculator.necessarythings.dev/app?date=1969-07-20
https://age-calculator.necessarythings.dev/app?date=2030-01-01&from=2025-01-01
```

Values that aren't real dates (`2025-02-30`, `tomorrow`) are ignored and the form starts empty. A link always wins over the dates saved from your last visit.

## How the calculation works

Dates are plain calendar dates (`YYYY-MM-DD`) with no time of day. The span is always measured from the earlier date to the later one, so swapping the two dates only changes *"ago"* to *"from now"*.

1. **Months.** Count the whole calendar months that fit without passing the later date. If the start date is the 29th, 30th or 31st and a month is shorter, it lands on that month's last day. So 31 January plus one month is 28 February, and 29 February plus a year is 28 February.
2. **Days.** Whatever is left after those months.
3. **Totals.** Calendar days between the two dates. Hours are days × 24 and seconds are days × 86,400. Daylight-saving changes never create 23- or 25-hour days.

The parts always add back up: *earlier date + months + days = later date*. The test suite checks this rule, in both directions, on every pairing of a dozen tricky dates (month ends, leap days, year ends). The browser and the server use the same steps, so they always give the same answer.

| From | To | Result | Total days |
|---|---|---|---:|
| 31 Jan 2025 | 28 Feb 2025 | 1 month | 28 |
| 31 Jan 2025 | 1 Mar 2025 | 1 month, 1 day | 29 |
| 29 Feb 2024 | 28 Feb 2025 | 1 year | 365 |
| 29 Feb 2024 | 29 Feb 2028 | 4 years | 1,461 |
| 29 Mar 2025 | 31 Mar 2025 *(across a DST change)* | 2 days = 48 hours | 2 |
| 1 Jan 2030 | 1 Jan 2025 | 5 years **ago** | 1,826 |

## FAQ

<details>
<summary><b>How exactly is my age calculated?</b></summary>
<br>

The calculator counts the whole calendar months from your birth date up to today, then the days left over. Years are 12 of those months. It's the same way you would count on a calendar: if you were born on 10 March, you turn a year older every 10 March. The full rules and examples are in [How the calculation works](#how-the-calculation-works).
</details>

<details>
<summary><b>I was born on 29 February. When do I turn a year older?</b></summary>
<br>

In common years, on **28 February**, the last day of February. In leap years, on 29 February. For example, from 29 Feb 2024 to 28 Feb 2025 is exactly *1 year*.
</details>

<details>
<summary><b>Does the time of day or my time zone matter?</b></summary>
<br>

No. Only calendar dates are compared, so a span never depends on the hour, your time zone or daylight saving. "Today" means **your** local date, read from your device. Without JavaScript, the server's date (UTC) is used instead.
</details>

<details>
<summary><b>Why are hours always days × 24?</b></summary>
<br>

The calculator counts whole calendar days. A day that loses or gains an hour for daylight saving still counts as one day, so the totals are the same wherever you are.
</details>

<details>
<summary><b>Which dates can I use?</b></summary>
<br>

Any real calendar date with a four-digit year, from `0000-01-01` to `9999-12-31`. Impossible dates such as 30 February are rejected. Dates before 1582 use today's Gregorian calendar rules (the *proleptic* Gregorian calendar), not the Julian calendar people actually used at the time.
</details>

<details>
<summary><b>Do I need an account? Is it free?</b></summary>
<br>

No account, no sign-up, no ads, free. The code is open source under the [MIT License](LICENSE).
</details>

<details>
<summary><b>Does it work offline or without JavaScript?</b></summary>
<br>

Once the page has loaded, every calculation runs in your browser, so a dropped connection doesn't matter. With JavaScript turned off, the form still works: it sends the dates to the server, which returns the page with the result already filled in.
</details>

<details>
<summary><b>How do I clear the dates it remembers?</b></summary>
<br>

Press **Reset** on the calculator. That deletes the two date cookies and removes the dates from the address bar. Clearing the site's cookies in your browser does the same.
</details>

<details>
<summary><b>Which browsers are supported?</b></summary>
<br>

Current versions of Chrome, Edge, Firefox and Safari on desktop and mobile. The styles need Safari 16.4+, Chrome 111+ or Firefox 128+. The layout is tested at widths from 280 px to 5120 px.
</details>

<details>
<summary><b>Is it accessible?</b></summary>
<br>

Yes. Text meets WCAG AA contrast, every control has a visible keyboard focus, results, errors and copy/share feedback are announced to screen readers, and looping animations stop when your system asks for reduced motion.
</details>

<details>
<summary><b>Can I use it from my own code?</b></summary>
<br>

Yes. Use the [JSON API](#json-api), or link to the calculator with [URL parameters](#link-straight-to-a-result).
</details>

<details>
<summary><b>I found a bug or have an idea.</b></summary>
<br>

Please [open an issue](https://github.com/abdur-emon/age-calculator/issues/new). For a wrong result, include the two dates and what you expected. Security problems are different: see [Security](#security).
</details>

## Privacy

- **The math happens on your device, and nothing is stored on the server.** There's no database and no accounts. Your dates live only in the page address and in two cookies in your browser. Like any cookie, those travel with requests to this site, but the app never reads or keeps them. With JavaScript off, the form sends the dates to the server once, to show the result. As on any website, the web server may keep standard access logs, which include page addresses.
- **No accounts, analytics, trackers or ads.** Fonts are self-hosted, so pages make no requests to other sites. The footer's *Ask AI* links open ChatGPT, Claude, Grok or Perplexity only if you click them, and they send just a question about this site.
- **Cookies.** The site uses these cookies:

  | Cookie | Set by | Contains | Lifetime |
  |---|---|---|---|
  | `age_calc_target_date`, `age_calc_from_date` | Your browser | The dates you last calculated, so they're restored next time | 30 days, or until you press **Reset** |
  | `age_calculator_session`, `XSRF-TOKEN` | Laravel | A random session ID and anti-forgery token. Session data is never written to disk or a database | 2 hours |

## JSON API

`POST /calculate` returns the same result the page shows. It's stateless, so it needs no token or cookie.

| Field | Required | Format | Meaning |
|---|:---:|---|---|
| `date` | yes | `YYYY-MM-DD` | The target date. |
| `from` | no | `YYYY-MM-DD` | The date to count from. Defaults to today (UTC). |

```bash
curl -X POST https://age-calculator.necessarythings.dev/calculate -d date=2030-01-01 -d from=2025-01-01
```

```json
{
  "years": 5,
  "months": 0,
  "days": 0,
  "totalDays": 1826,
  "totalWeeks": 260.86,
  "totalHours": 43824,
  "totalSeconds": 157766400,
  "direction": "future",
  "humanReadable": "5 years from now"
}
```

- `direction` is `past`, `future` or `same`.
- `totalWeeks` is rounded to two decimals.
- Invalid input returns **`422`** with the reason:

```json
{
  "message": "The date field must be a real date in YYYY-MM-DD format.",
  "errors": { "date": ["The date field must be a real date in YYYY-MM-DD format."] }
}
```

The site also serves `GET /up`, a health check for uptime monitors (returns `200`), and `GET /robots.txt`.

## Run it yourself

### Requirements

| Tool | Version |
|---|---|
| PHP | **8.4.1 or newer** (tested on 8.4 and 8.6). For production, prefer the mature 8.4 or 8.5 lines. |
| Composer | 2 |
| Node.js | **22.12 or newer**, with npm (required by Vite 8) |
| Database | **None.** The app stores nothing on the server. |

### Quick start

```bash
git clone https://github.com/abdur-emon/age-calculator.git
cd age-calculator
composer setup   # installs dependencies, creates .env, generates the app key, builds the assets
php artisan serve
```

Open <http://localhost:8000>.

<details>
<summary>Prefer to run each step yourself?</summary>
<br>

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run build
php artisan serve
```
</details>

### Develop

```bash
composer dev
```

This runs the PHP server, a live log tail and Vite with hot reload, all in one terminal.

### Test and check

| Command | What it does |
|---|---|
| `composer test` | PHPUnit: date math, edge cases, pages, the JSON API and footer facts |
| `npm run typecheck` | TypeScript type check |
| `vendor/bin/pint` | Formats the PHP code (Laravel style) |
| `npm run build` | Production build of CSS, JS and fonts |

## Deploy to production

The live site runs at **<https://age-calculator.necessarythings.dev>**. To deploy your own copy:

```bash
./deploy.sh                                   # for age-calculator.necessarythings.dev
APP_URL=https://example.com ./deploy.sh       # for your own domain
```

The script is safe to re-run. It:

1. Checks for PHP 8.4.1+ and Node.js 22.12+.
2. Installs production dependencies only (`composer install --no-dev`, `npm ci`).
3. Creates `.env` on the first run, with `APP_ENV=production`, `APP_DEBUG=false`, your `APP_URL`, `SESSION_SECURE_COOKIE=true` and a fresh app key. It never overwrites an existing `.env`, and warns if `APP_DEBUG=true` or `APP_URL` doesn't match.
4. Creates the empty `database/database.sqlite` (see the note below), builds the assets, and caches the config, routes and views.

Point your web server's document root at the **`public/`** folder.

**Environment settings that matter in production:**

| Variable | Value | Why |
|---|---|---|
| `APP_KEY` | generated | Encrypts cookies. `php artisan key:generate` fills it, but only if the line `APP_KEY=` already exists in `.env`. |
| `APP_ENV` | `production` | Turns on production behaviour. |
| `APP_DEBUG` | `false` | Never show error details to visitors. |
| `APP_URL` | `https://your-domain` | Every link and asset URL is built from it, so HTTPS works behind a proxy and a forged `Host` header can't change links. |
| `SESSION_SECURE_COOKIE` | `true` | Cookies only travel over HTTPS. |

<details>
<summary><b>Using a hosting panel with its own deploy script</b> (Forge, xCloud, Ploi and others)</summary>
<br>

Either call `./deploy.sh` from the panel's script, or make sure your script:

- runs `composer install --no-dev` and `npm ci && npm run build`;
- runs `touch database/database.sqlite` **before** any `php artisan migrate`.

The app has no database, but Laravel's default connection is SQLite, and `migrate` fails with *"SQLite needs its database file created on the server"* if the file is missing. There is nothing to migrate, so running it is harmless.

Sessions, cache and queue are fixed to non-database drivers in `config/`. A panel-generated `.env` with `SESSION_DRIVER=database` and similar settings is ignored.
</details>

## Under the hood

### Tech stack

| Layer | Technology |
|---|---|
| Server | **Laravel 13** on PHP 8.4+, Carbon 3 for dates |
| Browser | **TypeScript 6**, no framework. A small, dependency-free port of the PHP date math |
| Styling | **Tailwind CSS 4** with CSS-first config in `resources/css/app.css` |
| Build | **Vite 8** with `laravel-vite-plugin` 3. Inter and JetBrains Mono are downloaded at build time and self-hosted |
| Tests | PHPUnit 13, Laravel Pint |

### Design decisions

- **Server-rendered pages, enhanced with TypeScript.** No single-page app. Every page arrives as complete HTML (good for search engines and first paint), and the form works without JavaScript. The script then adds instant results, copy/share and saved dates.
- **One algorithm, two languages.** `app/Services/AgeCalculatorService.php` and `resources/js/utils/ageCalculator.ts` implement the same steps line for line. The browser gives instant answers for the visitor's local "today", the server renders shared links and no-JS requests, and tests keep the two identical.
- **Nothing stored on the server.** No database, sessions in memory, file cache, synchronous queue. The app can't leak or lose user data because it never keeps any.
- **State in the URL first.** A result's address is its state, so links are shareable. Cookies only fill the form when the link has no dates.
- **Locked, mature dependencies.** Every dependency is a stable release that has been out for at least 14 days (security fixes excepted). Both lock files pin exact versions, npm ranges allow patch updates only, and Composer resolves for PHP 8.4.1, so an update can't pull in something that needs a newer PHP. When updating, prefer `npm install --before=<date two weeks ago>` and run `composer audit` / `npm audit`.

### Design system

- **Colours:** Sky (`#38bdf8`) and indigo (`#4f46e5`) accents on a slate-950 base, with soft glowing gradients. The footer uses a separate charcoal (`#161615`) so it's never mistaken for the main menu.
- **Glass panels:** `background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(16px)` for a terminal-like feel.
- **Type:** Inter for text, JetBrains Mono for labels and numbers.
- **Palette:** Tailwind 4 uses OKLCH colours by default. `app.css` pins the Tailwind 3 hex values for slate, sky, indigo and rose, so the look didn't shift during the upgrade.

### Project structure

```text
app/
├── Http/Controllers/AgeCalculatorController.php   # Pages and the JSON endpoint
├── Services/AgeCalculatorService.php              # The date math
└── View/Components/SiteFooter.php                 # Footer: "Today" facts and Ask-AI links

config/                     # Only settings that differ from Laravel's defaults
├── cache.php               # file store (no database)
├── filesystems.php         # no /storage routes
├── queue.php               # sync (no database)
└── session.php             # in-memory sessions (nothing written per request)

resources/
├── css/app.css             # Tailwind config, theme and custom styles
├── js/
│   ├── app.ts              # Calculator page: form, results, copy/share, shortcuts
│   ├── nav.ts              # Header's mobile menu
│   ├── footer.ts           # Footer "Today" facts for the visitor's local date
│   ├── types/index.ts      # TypeScript interfaces
│   └── utils/
│       ├── ageCalculator.ts    # The date math (mirrors the PHP service)
│       ├── state.ts            # URL parameters and cookies
│       └── todayFacts.ts       # Footer facts (mirrors SiteFooter::todayFacts)
└── views/
    ├── layouts/main.blade.php          # Shared layout: head, background, header, footer
    ├── welcome.blade.php               # Landing page
    ├── age-calculator/index.blade.php  # Calculator page
    └── components/                     # site-header, site-footer, date-input, result-display

routes/web.php              # /, /app, POST /calculate, /robots.txt
tests/
├── Unit/AgeCalculatorServiceTest.php   # Date math, edge cases, validation
├── Unit/SiteFooterTest.php             # Footer facts: leap days, ISO weeks, decades
└── Feature/AgeCalculatorTest.php       # Pages, header, footer, URL parameters, JSON API
deploy.sh                   # Production deployment
```

## Contributing

Contributions are welcome, from a typo fix to a new feature.

1. **Open an issue first** for anything bigger than a small fix, so we can agree on the approach.
2. Fork the repository and create a branch from `main`.
3. Make your change, and add or update tests for anything that affects results.
4. Before opening the pull request, run:
   ```bash
   composer test && npm run typecheck && vendor/bin/pint --test && npm run build
   ```
5. Add a line under `## [Unreleased]` in [CHANGELOG.md](CHANGELOG.md) describing the change for users.

**Changing the date math?** Update both `AgeCalculatorService.php` and `ageCalculator.ts` in the same way. The two must always give identical results.

## Security

Please **don't open a public issue** for a security problem. Report it privately to the maintainer through the contact details on [abduremon.com](https://abduremon.com/), with steps to reproduce, and please allow reasonable time for a fix before disclosing it publicly.

Built-in protections:
- Strict server-side validation of every date, in both the URL and the API.
- Laravel's CSRF, XSS and cookie-encryption protections.
- In production, URLs are built only from `APP_URL`.
- No database, so there's nothing to inject into.

## License and credits

Released under the [MIT License](LICENSE). You're free to use, modify and share it.

Designed and developed by **[Abdur Rahman Emon](https://abduremon.com/)**. See [CHANGELOG.md](CHANGELOG.md) for the full history. The current release is **v2.1.0**.

<div align="center">
<br>

If Age Calculator saved you some counting, a ⭐ on GitHub is appreciated.

<sub>Built with Laravel, TypeScript and Tailwind CSS.</sub>

</div>
