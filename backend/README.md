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

`launch:install` prepares the backend in a single step: generates `APP_KEY`
and the JWT secret, runs migrations and seeders, links storage, creates
permissions, and prompts for a MoonShine super admin user.

## Package images

Demo images are versioned in `database/seeders/images/packages` and published
to `storage/app/public/packages` when seeding. Images uploaded from the admin
panel live on the server only and are ignored by git.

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
