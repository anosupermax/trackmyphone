# TRACK MY PHONE

A Laravel web application for reporting stolen phones and following a **simulated** location trail across Nigeria. Every "tracking" update is generated from a predefined list of simulated cities, so the project is safe for learning and portfolios — it does not connect to any phone, GPS, carrier or device API.

> **Simulation notice:** All locations, movement trails and timestamps are simulated. Do not use this application to track people or property in the real world.

## Features

- **Public site** — landing page with an illustrative coverage map, how-it-works steps and a clear simulation disclaimer.
- **User accounts** — registration, login, logout, password reset (email based) and profile management with password change.
- **Phone reports** — report a stolen or lost phone (brand, model, phone number, optional IMEI, last seen state/city, incident date, description), track its status (active / paused / completed) and mark it as recovered. Phone numbers are masked in list views.
- **Simulated tracking engine** — each active report advances to a new predefined city inside the report's state every 30 minutes. Updates are recorded server-side as immutable history rows and the current position is denormalised onto the report.
- **Live tracking page** — Leaflet + OpenStreetMap map with the current position, a dashed trail of previous updates, an update countdown, 20-second polling and automatic refresh when a new simulated update arrives.
- **Location history** — full chronological trail per report, shown to the owner and to administrators.
- **Admin console** (`/admin/login`, separate session guard) — dashboard statistics, user management, report management, active tracking sessions, global location history and CRUD for the predefined locations with per-state coverage checks.
- **Custom error pages** — 403, 404, 419, 429 and 500.
- **Responsive UI** — Tailwind CSS v4, Plus Jakarta Sans (self-hosted via Fontsource), mobile drawer navigation and accessible forms.

## Tech stack

- PHP 8.2+ / Laravel 12
- MySQL (MariaDB also works) for local development and production; SQLite in-memory for automated tests
- Tailwind CSS v4 + Vite 6
- Leaflet 1.9 with OpenStreetMap tiles
- PHPUnit feature tests

## Requirements

- PHP 8.2 or newer with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype` extensions
- Composer 2
- Node.js 18+ and npm
- MySQL 8 or MariaDB

## Local setup

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
```

Edit `.env` for local development:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Africa/Lagos

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=track_my_phone
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=false
CACHE_STORE=database
QUEUE_CONNECTION=database
MAIL_MAILER=log

ADMIN_NAME="Track My Phone Admin"
ADMIN_EMAIL=admin@trackmyphone.ng
ADMIN_PASSWORD=TrackAdmin@2026!

SEED_DEMO_DATA=true
DEMO_USER_NAME="Sample Reporter"
DEMO_USER_EMAIL=sample@trackmyphone.ng
DEMO_USER_PHONE=08030000000
DEMO_USER_PASSWORD=SampleUser@2026

PAYSTACK_PUBLIC_KEY=pk_test_490358dd29fb9371de1b69218e241fd0ec17394a
PAYSTACK_SECRET_KEY=sk_test_3f6291db932cd4192b4714900fa0c74212950e84
```

The tracking fee is ₦5,000. On the Start Tracking page, the user must first enter an existing tracking ID or purchase one by entering their email and paying through Paystack's hosted checkout. The payment is verified server-side with the secret key, the tracking ID is generated and emailed, and only then is the phone details form unlocked. Replace the Paystack test keys above with live keys for production and keep `APP_URL` set to a publicly reachable URL so Paystack can redirect back to `/tracking-id/purchase/{token}/callback`.

Create the database and seed it:

```bash
php artisan migrate --seed
```

Build the frontend assets and start the app:

```bash
npm run build
php artisan serve
```

Then open <http://localhost:8000>. Use `npm run dev` instead of `npm run build` while developing styles/JS.

### Seeded accounts

The credentials below are the local defaults configured through `.env`; change `ADMIN_PASSWORD`, `DEMO_USER_PASSWORD` and the matching emails before deploying anywhere shared.

| Role | Email | Password | Console |
| --- | --- | --- | --- |
| Administrator | `admin@trackmyphone.ng` | `TrackAdmin@2026!` | `/admin/login` |
| Sample reporter | `sample@trackmyphone.ng` | `SampleUser@2026` | `/login` |

Seeding also creates 150 predefined locations covering all 36 states and the Federal Capital Territory, plus four sample phone reports in different simulation states (when `SEED_DEMO_DATA=true`). The admin account is only created when `ADMIN_PASSWORD` is set; the sample user is only created when `DEMO_USER_PASSWORD` is set.

## How the simulation works

1. When a report is submitted, `DemoTrackingService::start()` picks a random **active** location in the selected state, writes history entry `#1` (`is_initial = true`) and sets `next_update_at` to now + the update interval.
2. The scheduled command `tracking:simulate` runs every minute (registered in `routes/console.php`). It finds active reports whose `next_update_at` is due, locks each row in a transaction, picks a different active city in the same state, appends the next history entry and advances `next_update_at`.
3. Owners and administrators can pause, resume or complete a report. Paused and completed reports never advance; their history is kept.
4. Every state must keep at least one active location — deactivating or deleting the last active location in a state is blocked.
5. Deleting a location keeps existing history rows (`demo_location_id` becomes `null`), so past trails remain intact.

The update interval lives in `config/tracking.php` (`update_interval_minutes`, default `30`). The same file defines the supported phone brands and the Nigeria bounding box used to validate simulated coordinates; the 37 states/territories and 150 predefined locations are defined in `config/nigeria.php`.

### Running the scheduler

The simulation only advances while the scheduler is running.

Local development:

```bash
php artisan schedule:work
```

Production (cron):

```cron
* * * * * cd /path/to/track-my-phone && php artisan schedule:run >> /dev/null 2>&1
```

You can also advance due simulations manually:

```bash
php artisan tracking:simulate
```

Output example: `Processed 2 due demo tracking update(s).`

## Maps and attribution

Maps are rendered client-side with Leaflet and map tiles loaded from OpenStreetMap (`https://tile.openstreetmap.org/{z}/{x}/{y}.png`). No API key is required, but the browser needs internet access to load tiles and the OpenStreetMap attribution must remain visible. Usage is subject to the [OpenStreetMap tile usage policy](https://operations.osmfoundation.org/policies/tiles/).

## Testing

```bash
php artisan test
```

The suite (36 feature tests, 293 assertions) runs against an in-memory SQLite database configured in `phpunit.xml`, so it does not touch your MySQL data. It covers public pages, authentication, report creation and ownership rules, profile updates, the admin console and the simulation engine (due-time handling, state containment, coordinate bounds and update numbering).

## Project structure

```
app/
  Console/Commands/SimulateTrackingUpdates.php   tracking:simulate command
  Http/Controllers/                              public, user and Admin controllers
  Http/Middleware/                               admin.auth and active.user guards
  Models/                                        User, AdminUser, PhoneReport, DemoLocation, LocationHistory
  Policies/                                      PhoneReportPolicy
  Requests/                                      form requests incl. StorePhoneReportRequest, DemoLocationRequest
  Services/DemoTrackingService.php               simulation engine
config/
  tracking.php                                   interval, bounds, brands, seeded account settings
  nigeria.php                                    37 states and 150 predefined locations
database/
  migrations/ seeders/ factories/
resources/
  css/app.css                                    Tailwind v4 theme and component utilities
  js/app.js                                      Leaflet maps, drawers, countdown, polling
  views/                                         layouts, partials, components, auth, reports, profile, admin, errors
routes/
  web.php  console.php
tests/
  Feature/  Concerns/CreatesPhoneReports.php
```

## Security notes

- Passwords are hashed with bcrypt; login, registration and password-reset endpoints are rate limited.
- The admin console uses a separate `admin` guard and its own login page (`/admin/login`) with `noindex` headers.
- Phone numbers are masked in list views (dashboard, reports index and admin tables); full report details are shown only to the report owner and administrators. Viewing, pausing, resuming and completing a report are enforced server-side by `PhoneReportPolicy`.
- Reports store no real device identifiers from any external source — everything is user-entered simulated data.
- Before deploying: set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, real mail settings, strong unique `ADMIN_PASSWORD` / `DEMO_USER_PASSWORD` (or disable the sample user with `SEED_DEMO_DATA=false`) and serve over HTTPS.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
