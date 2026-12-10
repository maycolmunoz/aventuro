# Aventuro Documentation

## Getting started

- [Backend setup](../backend/README.md)
- [Frontend setup](../frontend/README.md)

## Stack

| Category | Technology |
| --- | --- |
| Backend | Laravel 12, MoonShine 4, php-open-source-saver/jwt-auth 2, Dedoc Scramble 0.13 |
| Frontend | Vue 3, Pinia 2, Vue Router 4 |
| UI | Tailwind CSS 4, shadcn-vue primitives, Reka UI, Fraunces + Manrope |
| Map | SVG world atlas (`world-atlas`, `topojson-client`, `d3-geo`) |
| Tools | PHP 8.4, MySQL 8, Node.js 20+ |

## Database

See [Database schema](back/database.md).

## Routes

- Admin panel: `/admin`
- API documentation: `/docs/v1`

## Catalog filters

`GET /api/v1/packages` accepts `q`, `categoryId[eq]`, `countryCode[eq]`, `price[lt|gt]`,
`duration[lt|gt]` and `page`. `GET /api/v1/countries` returns the countries that
currently have packages, with their package count, lowest active price and a
featured package for the landing atlas.
