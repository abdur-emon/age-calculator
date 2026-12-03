#!/usr/bin/env bash
#
# Production deployment for Age Calculator.
# Safe to re-run: it never overwrites an existing .env.

set -euo pipefail
cd "$(dirname "$0")"

# Public URL of the live site (override with: APP_URL=https://example.com ./deploy.sh)
APP_URL="${APP_URL:-https://age-calculator.necessarythings.dev}"

echo "🚀 Starting deployment..."

# 0. Toolchain versions (must match composer.json / package.json)
php -r 'exit(PHP_VERSION_ID >= 80401 ? 0 : 1);' \
    || { echo "❌ PHP 8.4.1 or newer is required (found $(php -r 'echo PHP_VERSION;'))."; exit 1; }
node -e 'const [a, b] = process.versions.node.split(".").map(Number); process.exit(a > 22 || (a === 22 && b >= 12) ? 0 : 1)' \
    || { echo "❌ Node.js 22.12 or newer is required (found $(node -v))."; exit 1; }

# 1. PHP dependencies (production only: no PHPUnit, Pint, Pail, ...)
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# 2. JavaScript dependencies (exact versions from package-lock.json; needed to build assets)
echo "📦 Installing JavaScript dependencies..."
npm ci

# 3. Environment file
if [ ! -f ".env" ]; then
    echo "⚙️ Creating .env for production..."
    sed -e 's/^APP_ENV=.*/APP_ENV=production/' \
        -e 's/^APP_DEBUG=.*/APP_DEBUG=false/' \
        -e 's/^LOG_LEVEL=.*/LOG_LEVEL=warning/' \
        -e "s|^APP_URL=.*|APP_URL=${APP_URL}|" \
        .env.example > .env
    echo "SESSION_SECURE_COOKIE=true" >> .env
    php artisan key:generate --force
else
    echo "✅ .env file already exists."
fi

if grep -q '^APP_DEBUG=true' .env; then
    echo "⚠️  APP_DEBUG=true in .env: error pages will expose stack traces and configuration."
fi
if ! grep -q "^APP_URL=${APP_URL}\$" .env; then
    echo "⚠️  APP_URL in .env is not ${APP_URL}: links and assets are built from APP_URL in production."
fi

# 3b. Laravel's default database connection is SQLite. The app stores nothing in it, but
#     host deploy scripts often run `php artisan migrate`, which needs the file to exist.
mkdir -p database
touch database/database.sqlite

# 4. Build assets (no database step: the app stores nothing server-side)
echo "🏗️ Building assets..."
npm run build

# 5. Optimize for production (caches config, events, routes and views)
echo "🚀 Optimizing for production..."
php artisan optimize:clear
php artisan optimize

echo "✅ Deployment finished successfully!"
