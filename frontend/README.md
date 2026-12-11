# Aventuro Frontend

Vue 3 SPA with Vite, Pinia, Tailwind CSS 4, shadcn-vue and Reka UI. Dark-only “atlas editorial” interface with Fraunces display type and Manrope UI type. The landing renders a lazy-loaded SVG world map built from `world-atlas` + `d3-geo`.

## Requirements

- Node.js 20+
- npm

## Setup

```bash
cp .env.example .env
npm install
npm run dev
```

Vite runs on `http://localhost:5173` by default. Point `VITE_BACKEND_URL` to
the Laravel API at `http://localhost:8000` when using `php artisan serve`.

Set `FRONTEND_URL=http://localhost:5173` in `backend/.env` as well; otherwise
CORS rejects requests from the dev server.

## Scripts

| Command | Purpose |
| --- | --- |
| `npm run dev` | Start the development server |
| `npm run build` | Production build in `dist/` |
| `npm run preview` | Preview the production build |
| `npm test` | Unit tests for shared helpers |

## Session

The JWT is stored in `localStorage`. The router clears the session when the
token's `exp` claim has passed, and any API `401` clears it and returns to
`/login`.

## Structure

- `src/views/` — pages
- `src/components/` — layouts, forms, items, common UI
- `src/components/ui/` — shadcn-vue primitives (JavaScript)
- `src/lib/` — formatting, JWT expiry, UI helpers and world map geometry
- `src/components/map/` — interactive destination atlas
- `src/stores/` — Pinia stores
- `src/router/` — routes and auth guard
- `src/utils/client.js` — Axios client and JWT header
