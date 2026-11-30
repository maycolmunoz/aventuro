# Aventuro Frontend

Vue 3 SPA with Vite, Pinia, Tailwind CSS and DaisyUI.

## Requirements

- Node.js 20+
- npm

## Setup

```bash
cp .env.example .env
npm install
npm run dev
```

Vite runs on `http://localhost:5173` by default. `VITE_BACKEND_URL` must point
to the Laravel API:

- `http://localhost` when using Sail
- `http://localhost:8000` when using `php artisan serve`

Set `FRONTEND_URL=http://localhost:5173` in `backend/.env` as well; otherwise
CORS rejects requests from the dev server.

## Scripts

| Command | Purpose |
| --- | --- |
| `npm run dev` | Start the development server |
| `npm run build` | Production build in `dist/` |
| `npm run preview` | Preview the production build |

## Structure

- `src/views/` — pages
- `src/components/` — layouts, forms, items, common UI
- `src/stores/` — Pinia stores
- `src/router/` — routes and auth guard
- `src/utils/client.js` — Axios client and JWT header
