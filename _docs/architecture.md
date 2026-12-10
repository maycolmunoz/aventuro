# Architecture

Aventuro is a monorepo: a Laravel backend and a Vue frontend.

## Backend ownership

| Path | Responsibility |
| --- | --- |
| `app/Models`, `app/Enums` | Shared domain (Package, Booking, User, Category, Item, Offer, Role) |
| `app/Http/Controllers/Api/V1`, `app/Http/Requests/Api/V1`, `app/Http/Resources/Api/V1` | Public REST API v1 endpoints, validation and responses |
| `app/Http/Filters` | Query filters used by the API |
| `app/Http/Controllers/Auth`, `app/Http/Requests/Auth` | JWT authentication endpoints |
| `app/MoonShine` | MoonShine admin resources, layout, pages, menu services and traits |
| `app/Console/Commands` | Installer and permission commands |
| `app/Providers` | Global and MoonShine service providers |
| `database/` | Migrations, factories and seeders |
| `tests/` | Feature and unit tests |

## Rule

Use Laravel's standard structure. Shared domain lives in `app/Models` and
`app/Enums`; delivery code lives beside it under `app/`. API routes are
registered in `routes/api.php`; `routes/web.php` only serves the API
documentation with Scramble.

## Backend conventions

- Money is an integer end to end: validation, Eloquent casts, factories and
  API output use whole currency units. Package offers apply through the end
  of their last day.
- A package is located by `country_code`; the specific place belongs in the
  title or description. API responses expose the country name, code and map
  coordinates.
- Users are soft deleted so bookings and history survive account deletion.
- API errors are always JSON, regardless of the `Accept` header.
- API requests are throttled per user or client IP. Set `TRUSTED_PROXIES`
  when the app runs behind a proxy so every client does not share one limit.
