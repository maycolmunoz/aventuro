# Aventuro Backend

Laravel API and MoonShine admin panel.

## Requirements

- PHP 8.4
- Composer 2
- MySQL 8

## Setup

```bash
cp .env.example .env
composer install
# Create the `aventuro` database or adjust DB_* in .env
php artisan launch:install
```

All commands also work through Sail (`vendor/bin/sail artisan ...`,
`vendor/bin/sail composer ...`). `docker-compose.yml` starts PHP 8.4 and
MySQL 8.

`launch:install` prepares the backend in a single step: generates `APP_KEY`
and the JWT secret, runs migrations and seeders, links storage, creates
permissions, and prompts for a MoonShine super admin user.

## Package images

Demo images are versioned in `database/seeders/images/packages` and published
to `storage/app/public/packages` when seeding. Images uploaded from the admin
panel live on the server only and are ignored by git.

Set `FRONTEND_URL=http://localhost:5173` in `.env` so CORS allows the Vite
dev server.

## Environment

| Variable | Purpose |
| --- | --- |
| `FRONTEND_URL` | Origin allowed by CORS (the Vite dev server in development). |
| `JWT_SECRET` | Signing key for API tokens; `launch:install` generates it. |
| `TRUSTED_PROXIES` | Comma-separated proxy IPs, or `*`. Set it when the app runs behind a reverse proxy or load balancer so throttling keys on the real client IP. Leave it empty when the app is exposed directly. |

## API behavior

- Requests are throttled per authenticated user or client IP: 60/min for
  `/api/v1`, 20/min for login and 10/min for registration.
- Errors are JSON even when the client does not send `Accept: application/json`.
- Package prices are integer amounts in whole currency units; fractional
  prices are rejected by validation.
- Packages are located by country (`country_code`, required); the specific
  place belongs in the title or description. Search covers title,
  description and country name.
- `GET /api/v1/countries` is public and returns only countries with packages,
  each with its count, lowest active price and a featured package for the
  landing atlas.
- Package offers discount the price through the end of their `end_date`
  (inclusive).
- Users are soft deleted: their bookings survive, they cannot authenticate,
  and their email stays reserved.

## Admin panel

- Only users with at least one role can open `/admin`; customers receive `403`.
- Each package has at most one offer.
- A package with bookings cannot be deleted, so booking history is preserved.

## Run

```bash
php artisan serve
```

- Admin panel: `/admin`
- API documentation: `/docs/v1`

## Tests and formatting

```bash
vendor/bin/sail artisan test
vendor/bin/sail bin pint --test
```

Without Sail, use `php artisan test` and `vendor/bin/pint --test`.

See [AGENTS.md](AGENTS.md) for AI-assisted development guidelines and
[`_docs/`](../_docs/README.md) for project documentation. Laravel Boost is
optional for running the app.
