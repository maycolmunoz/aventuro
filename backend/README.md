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
php artisan jwt:secret
php artisan launch:install
php artisan storage:link
```

`launch:install` generates `APP_KEY`, runs migrations and seeders, creates
permissions, and prompts for a MoonShine super admin user.

Set `FRONTEND_URL=http://localhost:5173` in `.env` so CORS allows the Vite
dev server.

## Run

```bash
php artisan serve
```

- Admin panel: `/admin`
- API documentation: `/docs/v1`

## Tests and formatting

```bash
php artisan test
vendor/bin/pint --test
```

See [Architecture](../_docs/architecture.md) and [AGENTS.md](AGENTS.md) for
AI-assisted development guidelines. Laravel Boost is optional for running
the app.
