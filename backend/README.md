# Aventuro Backend

Laravel API and MoonShine admin panel.

## Requirements

- PHP 8.4
- Composer 2
- MySQL 8 (or Docker/Sail)

## Setup (local)

```bash
cp .env.example .env
composer install
# Create the `aventuro` database or adjust DB_* in .env
php artisan jwt:secret
php artisan launch:install
php artisan storage:link
```

`launch:install` generates `APP_KEY`, runs migrations and seeders, creates
permissions, and prompts for a MoonShine super admin user.

Set `FRONTEND_URL=http://localhost:5173` in `.env` so CORS allows the Vite
dev server.

## Setup with Sail

```bash
composer install
cp .env.example .env
vendor/bin/sail up -d
vendor/bin/sail artisan jwt:secret
vendor/bin/sail artisan launch:install
vendor/bin/sail artisan storage:link
```

`FRONTEND_URL` must be set to `http://localhost:5173` here too.

## Run

```bash
php artisan serve
```

With Sail, the app is already served at `http://localhost` after
`sail up -d`; do not start a second server.

- Admin panel: `/admin`
- API documentation: `/docs/v1`

## Tests and formatting

```bash
php artisan test
vendor/bin/pint --test
```

See [Architecture](../docs/architecture.md) and [AGENTS.md](AGENTS.md) for
AI-assisted development guidelines. Laravel Boost is optional for running
the app.
