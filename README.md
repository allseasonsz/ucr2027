# UCR 2027 – All Seasons

Laravel 12 booking portal. Serve only public/ over HTTPS. Use PHP 8.4 with Composer 2, Laravel extensions and PDO MySQL. Apache needs mod_rewrite and AllowOverride All for public/. Keep .env, storage and vendor outside the document root. Use an empty dedicated MySQL database and limited database account. Back up before updates.

## First install from repository root (Linux)

    mkdir -p bootstrap/cache storage/framework/{cache/data,sessions,views} storage/logs
    composer install --no-dev --optimize-autoloader
    cp .env.example .env

Set APP_URL, DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env. Give the PHP worker write access only to storage and bootstrap/cache. Then run once:

    php artisan key:generate
    php artisan migrate --force
    php artisan ucr:admin your-email@example.org

The last command prompts for a password and resets it for an existing staff address. All staff share full access. No default production login. Use one application server with persistent session/cache storage. Do not regenerate APP_KEY on updates.

## Booking desk

Open /login. Add locations, then routes with stops in travel order, vehicles (passenger seats, fleet quantity, optional trusted HTTPS photo link) and seasonal rates. Choose Published = Yes for each available item. Use separate rows per route, car and inclusive season. Dates must not overlap. Add a new route for a changed itinerary and retire the old one to avoid reusing prices. No real tariffs or customer records are bundled.

Customers select a predefined itinerary at /, choose dates and passengers, print a quote and submit a request. Both dates are billable, up to 366 days. Tours require two or more days. One vehicle per request. Fare is hire only. No online payments or automatic email/SMS. Keep the private receipt link to see status. Staff can print quotes from the booking desk, contact customers manually and confirm or cancel. Pending requests hold capacity until staff act. Check daily for abandoned or spam requests. Cancel to release inventory. Cancelled bookings cannot be reopened. Protect access logs containing receipt URLs. Review privacy, retention, anti-spam controls and current rates before accepting public traffic.

The earlier static Fare-Test.html and CLI JSON quote command are separate demos. The web app reads its own database. Historical imports are excluded.

## Tests

    php tests/check.php

For isolated local testing use a separate checkout and .env with APP_URL=http://127.0.0.1:8133, SESSION_SECURE_COOKIE=false, DB_CONNECTION=sqlite and DB_DATABASE pointing at an empty absolute SQLite file. Generate the key and migrate. Create test@example.org via ucr:admin with the test-only password from tests/portal.py. Run:

    php -S 127.0.0.1:8133 -t public public/index.php

In another terminal with Python requests installed run python tests/portal.py once. Discard that database afterwards. Never use these test credentials on a public server. Existing GitHub Actions covers the isolated fare checks only.
