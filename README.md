# Age Calculator - Calculate the Time Between Any Two Dates

![Age Calculator Hero](https://images.unsplash.com/photo-1501139083538-0139583c060f?auto=format&fit=crop&q=80&w=1200&h=400)

A modern, production-grade Laravel application that calculates the precise time between any two dates with beautiful visualizations and high-fidelity cyber-aesthetics.

**Live:** https://age-calculator.necessarythings.dev

[![Version](https://img.shields.io/badge/version-2.0.0-38bdf8?style=for-the-badge)](CHANGELOG.md)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP 8.4+](https://img.shields.io/badge/PHP-8.4.1+-777BB4?style=for-the-badge&logo=php)](https://www.php.net)
[![TypeScript](https://img.shields.io/badge/TypeScript-6-3178C6?style=for-the-badge&logo=typescript)](https://www.typescriptlang.org)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-4-38B2AC?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)
[![Vite 8](https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite)](https://vitejs.dev)

## 🎯 Features

- **Precise Calculations**: Calculate exactly how many years, months, days, weeks, hours, and seconds exist between two temporal coordinates.
- **Bidirectional**: Intelligently handles both `ARCHIVED_RECORD` (past) and `PROJECTED_EVENT` (future) dates, plus `CURRENT_STATE` for the same day.
- **Deep Linking**: Seamlessly share exact calculations via URL parameters on the calculator route (`/app?date=...&from=...`).
- **State Persistence**: Remembers your last inputs in cookies (30 days) and restores them when you come back to `/app`.
- **Accessible**: Text meets WCAG AA contrast, every control has a visible keyboard focus, results and errors are announced to screen readers, looping animations stop when the OS asks for reduced motion, and `CMD/CTRL+K` jumps to the date field. The form also works without JavaScript.
- **SEO Friendly**: Pre-rendered Blade layouts for maximum visibility and indexing by search engines.
- **Responsive Design**: A high-fidelity "glassmorphism" UI built with a mobile-first philosophy that scales into a premium desktop experience.

## 🏗️ Architecture

### Technology Stack

**Backend:**
- **Laravel 13**: (PHP 8.4.1+, tested on 8.4 and 8.6) powering the core engine.
- **Carbon 3.x**: For high-precision server-side date manipulation.
- **Service-Oriented Architecture**: Decoupled business logic for maximum testability.

**Frontend:**
- **TypeScript 6**: Type-safe logic for client-side interactions (`npm run typecheck`).
- **Vite 8** + `laravel-vite-plugin` 3: Fast HMR and production builds.
- **Tailwind CSS 4**: CSS-first configuration in `resources/css/app.css` (no `tailwind.config.js` / PostCSS config).
- **Dependency-free date math**: A small TypeScript port of the PHP service, so the browser and server always agree.

**Design:**
- **Cyber-Glassmorphism**: A sleek, dark-mode aesthetic.
- **Typography**: Inter & JetBrains Mono, downloaded at build time and self-hosted from `/build` (visitors never contact Google).
- **Branding**: Custom "Digital Hourglass" visuals with animated highlights.

### Architectural Decisions

#### 1. Server-Rendered Blade + TypeScript (Not SPA)
**Why?**
- ✅ **SEO**: Full HTML delivered on first paint.
- ✅ **Performance**: Near-zero JS bundle required for initial content display.
- ✅ **Progressive Enhancement**: Basic functionality works even with minimal client-side engagement.
- ✅ **Simplicity**: No complex state management frameworks like Redux or Pinia for a utility app.

#### 2. Service Layer Pattern
Business logic is isolated in `app/Services/AgeCalculatorService.php`.
**Why?**
- **Testability**: Pure functions that are easy to isolate in unit tests.
- **Reusability**: The same logic can be exposed via API controllers, Artisan commands, or scheduled jobs.
- **Maintainability**: A single source of truth for all temporal math.

#### 3. Client-Side Calculations
TypeScript handles real-time calculations in the browser for immediate feedback, using the same algorithm as the PHP service (see *Date semantics* below).
**Why?**
- **Instant Response**: No network latency for basic calculations.
- **Reduced Load**: Minimizes hits to the Laravel engine for repeated user tweaks.
- **Offline Capable**: Once loaded, calculations function without a steady internet connection.
- **Local "today"**: The browser recalculates on load, so "today" is the visitor's local date rather than the server's timezone.

#### 4. Dual State Persistence
State is synchronized across cookies and URL parameters.
**Why?**
- **Session Continuity**: Remembers user inputs across browser restarts.
- **Deep Linking**: Allows users to share specific calculation "states" with a single URL.
- **Priority System**: URL parameters take precedence, followed by saved cookies, then defaults.

#### 5. Date Semantics
Dates are strict `YYYY-MM-DD` calendar dates (relative phrases like `tomorrow` and impossible dates like `2025-02-30` are rejected). The span is measured from the earlier date to the later one:

- **Months** are whole calendar months that fit without passing the later date. A month-end start clamps to the last day of shorter months, so Jan 31 → Feb 28 is 1 month and Feb 29 → the next Feb 28 is 1 year.
- **Days** are what remains after those months.
- **Totals** are counted in calendar days (hours = days × 24), so DST changes never produce 23- or 25-hour days.

The breakdown always adds back up: `earlier + months + days = later`. `tests/Unit/AgeCalculatorServiceTest.php` enforces this.

## 📁 Project Structure

```bash
app/
├── Http/
│   └── Controllers/
│       └── AgeCalculatorController.php    # HTTP orchestration
└── Services/
    └── AgeCalculatorService.php           # Business logic (Temporal math)

config/                                    # Only the settings that differ from Laravel's defaults
├── cache.php                              # file store (no database), fixed
├── filesystems.php                        # no /storage/{path} routes
├── queue.php                              # sync (no database), fixed
└── session.php                            # array driver (nothing written per request), fixed
database/                                  # Empty; deploy.sh creates database.sqlite for `migrate`

resources/
├── js/
│   ├── app.ts                             # Application entry & UI logic
│   ├── types/
│   │   └── index.ts                       # TypeScript interfaces
│   └── utils/
│       ├── ageCalculator.ts               # Date calculation library (mirrors the PHP service)
│       └── state.ts                       # URL parameter & cookie management
└── views/
    ├── welcome.blade.php                  # Landing page
    ├── layouts/
    │   └── main.blade.php                 # Shared layout (head, background, nav)
    ├── components/
    │   ├── date-input.blade.php           # Reusable terminal-style input
    │   └── result-display.blade.php       # Results grid UI
    └── age-calculator/
        └── index.blade.php                # Main application view

tests/
├── Unit/AgeCalculatorServiceTest.php      # Date math, edge cases, validation
└── Feature/AgeCalculatorTest.php          # Pages, query params, JSON endpoint
```

## 🚀 Getting Started

### Prerequisites
- PHP 8.4.1 or newer (tested on 8.4 and 8.6; for production, prefer the mature 8.4 or 8.5 lines)
- Composer 2
- Node.js 22.12+ & NPM (required by Vite 8)

### Dependency versions
Every dependency is a stable release from a mature line, chosen with a **14-day release cooldown**:
nothing published in the last two weeks is used, unless it fixes a security advisory (Symfony's
8.1 patch releases are the one such exception). Both lock files (`composer.lock`, `package-lock.json`)
pin exact versions, npm ranges allow patch updates only (`~`), and Composer resolves for PHP 8.4.1
(`config.platform`) so an update on a newer PHP can never pull in packages that need it.
When updating, prefer `npm install --before=<date two weeks ago>` and check `composer audit` / `npm audit`.

### Installation
One command (installs dependencies, creates `.env`, generates the key and builds assets):
```bash
composer setup
```

Or step by step:
1. **Clone & Dependencies**:
   ```bash
   composer install
   npm install
   ```
2. **Setup Environment**:
   ```bash
   cp .env.example .env && php artisan key:generate
   ```
3. **Build Assets**:
   ```bash
   npm run build
   ```

No database is required. The app stores nothing server-side: sessions use the `array` driver (nothing is written per request), cache uses `file`, and the queue is `sync`. These are fixed in `config/`, so they cannot be switched to a database by `.env`.

### Tests
```bash
composer test          # PHPUnit: unit + feature tests
npm run typecheck      # TypeScript
```

### Development
For active development with HMR (server, log tail and Vite in one terminal):
```bash
composer dev
```

### Production deployment
Live site: **https://age-calculator.necessarythings.dev**

```bash
./deploy.sh
```
The script:
- checks PHP 8.4.1+ / Node 22.12+ and installs production dependencies only (`composer install --no-dev`, `npm ci`);
- on the first run creates `.env` with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://age-calculator.necessarythings.dev`, `SESSION_SECURE_COOKIE=true` and a fresh key (another domain: `APP_URL=https://example.com ./deploy.sh`). It never overwrites an existing `.env`, and warns if `APP_DEBUG=true` or `APP_URL` differs;
- creates the empty `database/database.sqlite` (see below), builds assets and caches config, routes and views.

In production every URL (links, assets) is built from `APP_URL`, so the HTTPS-only `.dev` domain works behind a TLS-terminating proxy and a spoofed `Host` header can't change the links.

**Hosting panels with their own deploy script.** Either run `./deploy.sh` from it, or make sure the script contains `touch database/database.sqlite` before any `php artisan migrate`. The app has no database, but Laravel's default connection is SQLite and `migrate` needs that file to exist ("SQLite needs its database file created on the server"). Running `migrate` is harmless: there is nothing to migrate. Sessions, cache and queue are fixed to non-database drivers in `config/`, so a panel-generated `.env` with `SESSION_DRIVER=database` etc. is ignored.

## 🔌 JSON Endpoint
`POST /calculate` accepts `date` and an optional `from` (both `YYYY-MM-DD`) and returns the same result the page shows. It is stateless, so it needs no CSRF token:

```bash
curl -X POST http://localhost:8000/calculate -d date=2030-01-01 -d from=2025-01-01
# {"years":5,"months":0,"days":0,"totalDays":1826,...,"direction":"future","humanReadable":"5 years from now"}
```

Invalid input returns `422` with JSON validation errors.

## 🎨 Design System

- **Primary Colors**: Sky Blue (`#38bdf8`) & Indigo (`#4f46e5`) accents.
- **Background**: Slate-950 base with dynamic radial gradient blurs.
- **Glassmorphism**: `background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(16px);` borders for a futuristic terminal feel.
- **Palette**: Tailwind 4 defaults to OKLCH colors; `app.css` pins the Tailwind 3 hex values for slate, sky, indigo and rose so the look did not shift in the upgrade.

## 🔒 Security & Performance
- **Validation**: Strict `YYYY-MM-DD` calendar-date validation on the server (query parameters and the JSON endpoint), mirrored by client-side checks for instant feedback.
- **Exploit Prevention**: Native protection against CSRF, XSS, and SQL Injection.
- **Asset Optimization**: Vite optimizes chunks, tree-shakes dependencies, and compresses assets for instant loading.

## 📜 Changelog
See [CHANGELOG.md](CHANGELOG.md) for the full version history. The latest release is **v2.0.0** (rebrand to Age Calculator).

## 📄 License
Open source under the MIT License.

---
**Built with ❤️ using Laravel 13, TypeScript, and Tailwind CSS**
*Engineered by Abdur Rahman Emon*
