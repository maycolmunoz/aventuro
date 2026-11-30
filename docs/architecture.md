# Architecture

Aventuro is a monorepo: a Laravel backend and a Vue frontend.

## Backend ownership

| Path | Responsibility |
| --- | --- |
| `app/Models`, `app/Enums` | Shared domain (Package, Booking, User, Category, Item, Offer) |
| `app/Http`, `app/Providers`, `app/MoonShine` | Global middleware, providers, MoonShine layout and pages |
| `app-modules/api-v1` | Public REST API v1 endpoints and filters |
| `app-modules/auth` | JWT authentication endpoints |
| `app-modules/admin` | MoonShine admin resources and services |
| `app-modules/moonlaunch` | Installer command, permissions and RBAC |
| `database/` | Migrations, factories and seeders |
| `tests/` and `app-modules/*/tests` | Global tests and module tests |

## Rule

Shared domain lives in `app/`; module-specific delivery code lives in
`app-modules/`. Do not duplicate models or move them into modules without a
concrete reason.

Module routes are auto-discovered by Internachi Modular. `routes/web.php`
only serves the API documentation with Scramble; `routes/api.php` is
intentionally empty.
