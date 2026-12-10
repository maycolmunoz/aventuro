# Aventuro Atlas Identity + Destination Map Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the generic teal SaaS identity with a warm travel-atlas system and add an interactive world map on the landing that filters packages by country.

**Architecture:** Theme tokens and one display font restyle the whole app; a small Laravel aggregate endpoint feeds a lazy-loaded SVG map (`world-atlas` + `d3-geo`); the existing URL-driven filter store gains a `countryCode` dimension.

**Tech Stack:** Vue 3, Vite 6, Pinia, Tailwind CSS 4, shadcn-vue/Reka UI, Laravel 12, Pest, `world-atlas`, `topojson-client`, `d3-geo`, Fraunces.

**Spec:** `docs/superpowers/specs/2026-12-10-atlas-identity-and-destination-map-design.md`

## Global Constraints

- Dark mode only; UI copy stays in English.
- Landing has no vertical scroll at 1280×720 and larger.
- No migrations and no new backend packages.
- Keep Vue Router, Pinia, Axios, vue-toastification, and the current folder structure.
- Country names come from `config('countries')` (Spanish); do not translate them.
- `npm run lint`, `npm test`, `npm run build` must pass.
- Backend tests run in the Sail image against a temp copy, never against the user's main checkout.

## Review Focus

- A country with zero packages: must not appear; the map must still render and the page must not loop.
- A direct URL with `?countryCode=XX`: chip, results, and pagination must stay in sync.
- Long country names (`República Centroafricana`, `Estados Unidos`): chips and preview card must not break layout.
- Countries missing from the 110m geometry (`N. Cyprus`, `Somaliland`, `Kosovo`): must remain reachable through the chip/search list.
- Landing at 1280×720 with the map loaded: no vertical scrollbar introduced by the map or preview card.

---

### Task 1: Atlas design foundation

**Files:**
- Modify: `frontend/package.json`, `frontend/package-lock.json` (already installed: `@fontsource-variable/fraunces`, `world-atlas@2`, `topojson-client@3`, `d3-geo@3`)
- Modify: `frontend/src/main.js`
- Modify: `frontend/src/assets/main.css`
- Modify: `frontend/src/components/common/NavBar.vue`
- Modify: `frontend/src/components/layouts/FilterP.vue`
- Modify: `frontend/src/components/items/PackageItem.vue`
- Modify: `frontend/src/components/items/FeaturedPackageCard.vue`
- Modify: `frontend/src/components/forms/AuthForm.vue`

**Interfaces:**
- Produces: CSS tokens `--background`, `--foreground`, `--card`, `--primary`, `--coral`, `--sage`, `--paper`, `--muted-foreground`, `--border`, `--ring`; Tailwind utilities `font-display`, `text-paper`, `text-coral`, `text-sage`, `bg-coral`, `border-coral`.
- Produces: `--font-display: 'Fraunces Variable', ui-serif, Georgia, serif`.

- [ ] **Step 1: Replace the token block and base layer in `main.css`**

Use the palette in the spec. Keep `@custom-variant dark`, `@theme inline`, radii, scrollbar, focus, toast, and reduced-motion blocks. Add to `@theme inline`:

```css
--font-display: 'Fraunces Variable', ui-serif, Georgia, serif;
--color-paper: var(--paper);
--color-coral: var(--coral);
--color-sage: var(--sage);
```

Add `--paper: #EFE3CC; --coral: #E87352; --sage: #8FAE8B;` to `:root`. Replace the two body radial glows with one warm brass glow plus a fixed topographic SVG layer at opacity 0.05. Add `.font-display { letter-spacing: -0.02em; }` only if the generated utility needs it.

- [ ] **Step 2: Import the display font**

In `main.js`, add `import '@fontsource-variable/fraunces'` next to Manrope, before the CSS imports.

- [ ] **Step 3: Remove hardcoded teal/white in shared components**

Replace `bg-white/[0.03]` with `bg-secondary/60`, `hover:bg-white/5` with `hover:bg-accent`, `text-white` with `text-paper`, `border-white/10` with `border-paper/10`, and `rgba(45,212,191,0.35)` shadows with `color-mix(in oklab, var(--primary) 30%, transparent)`. In `AuthForm.vue`, replace the teal radial with a brass one and use the topographic background plus `font-display` on the large quote.

- [ ] **Step 4: Verify**

Run: `npm run lint && npm run build`
Expected: both exit 0; the build emits a CSS file and no unresolved import.

- [ ] **Step 5: Commit**

```bash
git add frontend/package.json frontend/package-lock.json frontend/src/main.js frontend/src/assets/main.css frontend/src/components/common/NavBar.vue frontend/src/components/layouts/FilterP.vue frontend/src/components/items/PackageItem.vue frontend/src/components/items/FeaturedPackageCard.vue frontend/src/components/forms/AuthForm.vue
git commit -m "feat(frontend): apply atlas identity tokens and typography"
```

---

### Task 2: Countries aggregate endpoint

**Files:**
- Create: `backend/app/Http/Controllers/Api/V1/CountryController.php`
- Modify: `backend/routes/api.php`
- Create: `backend/tests/Feature/CountryIndexTest.php`

**Interfaces:**
- Consumes: `App\Models\Package` (`price`, `priced()`, `offer`, `category`), `App\Http\Resources\Api\V1\PackageResource`.
- Produces: `GET /api/v1/countries` → JSON array of `{ code, name, latitude, longitude, packages, from, featured }`.

- [ ] **Step 1: Write the failing feature test**

```php
<?php

use App\Models\Offer;
use App\Models\Package;

it('returns only countries with packages, cheapest trip first', function () {
    $cheap = Package::factory()->create([
        'country_code' => 'JP',
        'price' => 2000,
        'title' => 'Tokyo',
        'slug' => 'tokyo',
    ]);
    Package::factory()->create([
        'country_code' => 'JP',
        'price' => 3000,
        'title' => 'Kyoto',
        'slug' => 'kyoto',
    ]);
    Package::factory()->create(['country_code' => 'ZZ', 'price' => 1000]);

    Offer::factory()->create([
        'package_id' => $cheap->id,
        'discount' => 10,
        'start_date' => now()->subDay(),
        'end_date' => now()->addWeek(),
    ]);

    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.code', 'JP')
        ->assertJsonPath('0.name', 'Japón')
        ->assertJsonPath('0.packages', 2)
        ->assertJsonPath('0.from', 1800)
        ->assertJsonPath('0.featured.slug', 'tokyo')
        ->assertJsonPath('0.featured.priced', 1800);
});
```

- [ ] **Step 2: Run it and confirm it fails**

```bash
rsync -a --delete --exclude vendor --exclude node_modules backend/ /tmp/opencode/aventuro-api/
docker run --rm --network backend_sail --env-file /home/mmunoz/Projects/aventuro/backend/.env \
  --entrypoint php -v /tmp/opencode/aventuro-api:/var/www/html \
  -v /home/mmunoz/Projects/aventuro/backend/vendor:/var/www/html/vendor \
  -w /var/www/html sail-8.4/app artisan test --filter=CountryIndexTest --compact
```
Expected: FAIL with a 404 or missing controller.

- [ ] **Step 3: Implement the controller and route**

`index()` loads `Package::with(['offer', 'category'])->get()`, groups by `country_code`, drops codes missing from `config('countries')`, maps to the contract, sorts `packages` desc then `name` asc, and returns `response()->json(...)`. Reuse `new PackageResource($cheapest)` for `featured`. Route in the existing `/v1` group:

```php
Route::apiResource('/countries', CountryController::class)->only('index');
```

- [ ] **Step 4: Run the test and formatter**

```bash
docker run --rm --network backend_sail --env-file /home/mmunoz/Projects/aventuro/backend/.env \
  --entrypoint php -v /tmp/opencode/aventuro-api:/var/www/html \
  -v /home/mmunoz/Projects/aventuro/backend/vendor:/var/www/html/vendor \
  -w /var/www/html sail-8.4/app artisan test --filter=CountryIndexTest --compact
docker run --rm -v /home/mmunoz/Projects/aventuro/backend/vendor:/var/www/html/vendor \
  -v /tmp/opencode/aventuro-api:/var/www/html -w /var/www/html sail-8.4/app \
  vendor/bin/pint --dirty --format agent
```
Expected: 1 passed; Pint reports no changes.

- [ ] **Step 5: Commit**

```bash
git add backend/app/Http/Controllers/Api/V1/CountryController.php backend/routes/api.php backend/tests/Feature/CountryIndexTest.php
git commit -m "feat(api): expose countries with package counts"
```

---

### Task 3: Map geometry helpers

**Files:**
- Create: `frontend/src/lib/isoNumericToAlpha2.js`
- Create: `frontend/src/lib/map.js`
- Create: `frontend/src/lib/map.test.js`

**Interfaces:**
- Produces: `export const MAP_WIDTH = 960`, `MAP_HEIGHT = 480`
- Produces: `buildWorld(topology, { width, height } = {}) -> { countries: [{ code, name, path }], project: ([lon, lat]) => [x, y] }`
- Produces: `ISO_NUMERIC_TO_ALPHA2` with 3-digit padded keys (`'360': 'ID'`).

- [ ] **Step 1: Write the failing tests**

```js
import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import test from 'node:test'
import { buildWorld, MAP_HEIGHT, MAP_WIDTH } from './map.js'
import ISO_NUMERIC_TO_ALPHA2 from './isoNumericToAlpha2.js'

const topology = JSON.parse(
  readFileSync(new URL('../../node_modules/world-atlas/countries-110m.json', import.meta.url)),
)

test('maps ISO numeric ids to alpha-2', () => {
  assert.equal(ISO_NUMERIC_TO_ALPHA2['360'], 'ID')
  assert.equal(ISO_NUMERIC_TO_ALPHA2['392'], 'JP')
  assert.equal(ISO_NUMERIC_TO_ALPHA2['152'], 'CL')
})

test('builds paths without Antarctica and with a usable projection', () => {
  const { countries, project } = buildWorld(topology)

  assert.ok(countries.length > 160)
  assert.ok(countries.some((country) => country.code === 'ID'))
  assert.ok(!countries.some((country) => country.code === 'AQ'))
  assert.ok(countries.every((country) => country.path.length > 0))

  const [x, y] = project([118, -2.5])
  assert.ok(x > 0 && x < MAP_WIDTH && y > 0 && y < MAP_HEIGHT)
})
```

- [ ] **Step 2: Run tests and confirm failure**

Run: `npm test`
Expected: FAIL cannot find `./map.js`.

- [ ] **Step 3: Generate `isoNumericToAlpha2.js`**

Write the object from ISO 3166-1 (`i18n-iso-countries@7.14.0/codes.json`, MIT), keys padded to 3 digits. Add a header comment naming the source and license. Include all 249 codes.

- [ ] **Step 4: Implement `map.js`**

```js
import { geoNaturalEarth1, geoPath } from 'd3-geo'
import { feature } from 'topojson-client'
import ISO_NUMERIC_TO_ALPHA2 from './isoNumericToAlpha2.js'

export const MAP_WIDTH = 960
export const MAP_HEIGHT = 480

export function buildWorld(topology, { width = MAP_WIDTH, height = MAP_HEIGHT } = {}) {
  const features = feature(topology, topology.objects.countries).features
    .filter((item) => item.id != null && String(item.id) !== '010')
  const projection = geoNaturalEarth1().fitExtent(
    [[8, 8], [width - 8, height - 8]],
    { type: 'FeatureCollection', features },
  )
  const path = geoPath(projection)
  const countries = features
    .map((item) => ({
      code: ISO_NUMERIC_TO_ALPHA2[String(item.id)] ?? null,
      name: item.properties.name,
      path: path(item),
    }))
    .filter((item) => item.code)

  return { countries, project: (coordinates) => projection(coordinates) }
}
```

- [ ] **Step 5: Run tests and commit**

Run: `npm test`
Expected: 7 tests pass (5 existing + 2 new).

```bash
git add frontend/src/lib/isoNumericToAlpha2.js frontend/src/lib/map.js frontend/src/lib/map.test.js
git commit -m "feat(frontend): add world map geometry helpers"
```

---

### Task 4: Interactive map and compact landing

**Files:**
- Create: `frontend/src/components/map/WorldMap.vue`
- Modify: `frontend/src/views/HomeView.vue`

**Interfaces:**
- Consumes: `GET /api/v1/countries` shape from Task 2; `buildWorld`/`MAP_WIDTH`/`MAP_HEIGHT` from Task 3.
- Produces: `WorldMap` component with prop `countries: Array`, emit `select(code: string)`.

- [ ] **Step 1: Build `WorldMap.vue`**

Import `countries-110m.json` and compute `buildWorld(...)` once. Render one `<svg :viewBox="\`0 0 ${MAP_WIDTH} ${MAP_HEIGHT}\`">`. Features with `countryMap.has(code)` get brass fill/stroke and `role="button"`, `tabindex="0"`, `aria-label="\`${name}: ${packages} journeys\`"`, plus `@click`, `@mouseenter`, `@focus` selecting the country, and `@keydown.enter.space.prevent`. Non-package features are muted and non-interactive. Pins use `project([longitude, latitude])` and get an invisible 18px hit circle; pins are `aria-hidden="true"` because countries carry the semantics.

Add an absolutely positioned preview card (desktop) and a static strip (mobile) showing `featured.image`, name in `font-display`, `packages` count, `from`, and a coral arrow. `active` defaults to the first country with a `featured` package so the panel always shows a photo. Hover/focus updates `active`; mouseleave restores the default. Clicking the card or a country emits `select(code)`.

Add a visible horizontally scrollable country chip row for mobile (`lg:hidden`) and an `sr-only` list of country links for keyboard/screen-reader parity. Respect reduced motion for the pin pulse.

- [ ] **Step 2: Rewrite `HomeView.vue`**

Remove the packages fetch and the 2×2 grid. Fetch `/api/v1/countries` and categories. Left column: stamp eyebrow “Atlas of journeys”, `h1.font-display` “The world, curated.”, subline, search form, category chips, trust row. Right column: bordered map panel with “Live atlas”, destination count, lazy map, and “All destinations” link. Use `const WorldMap = defineAsyncComponent(() => import('@/components/map/WorldMap.vue'))` inside `<Suspense>` with a skeleton fallback. On `select`, `router.push({ name: 'packages', query: { countryCode } })`. Countries error shows a retry button. Keep `lg:min-h-[calc(100dvh-4rem)]` and test at 1280×720.

- [ ] **Step 3: Update the preview mock**

Add `countryCode`, `latitude`, `longitude` to the seed; add `GET /api/v1/countries` aggregating like the API; honor `countryCode[eq]` in `GET /api/v1/packages`. Restart the mock.

- [ ] **Step 4: Verify visually and with Playwright**

Check: no scroll at 1280×720/1366×768/1440×900/1600×900/1920×1080; no horizontal overflow at 320/390; map renders; hover card; click → `/packages?countryCode=ID`; skeleton resolves. Use a country with a long name (`República Centroafricana`) in the preview and confirm the card wraps without resizing the panel. Use a code absent from the 110m geometry (e.g., `XK`) and confirm its chip still navigates.

- [ ] **Step 5: Commit**

```bash
git add frontend/src/components/map/WorldMap.vue frontend/src/views/HomeView.vue
git commit -m "feat(frontend): add interactive destination atlas to landing"
```

---

### Task 5: Country filter across the catalog

**Files:**
- Modify: `frontend/src/stores/filter.js`
- Modify: `frontend/src/views/PackagesView.vue`
- Modify: `frontend/src/components/layouts/FilterP.vue`

**Interfaces:**
- Consumes: `GET /api/v1/countries`; `WorldMap` query shape.
- Produces: `filters.queries.countryCode`, `filters.countries`, `filters.getCountries()`, `filters.clearCountry()`.

- [ ] **Step 1: Extend the store**

Add `countryCode: ''` to `queries`, `countries = ref([])`, and `getCountries()` with `sessionStorage` cache under `countries`. `navigate()` includes `countryCode` when set. `reset()` clears all three. `clearCountry()` sets `countryCode = ''` and calls `navigate()`.

- [ ] **Step 2: Send the API filter**

In `PackagesView.vue`, add `'countryCode[eq]': route.query.countryCode` to the params.

- [ ] **Step 3: Sync and display the chip**

In `FilterP.vue`, sync `countryCode` from the route; include it in `hasFilters`; fetch countries on mount; render an active country chip after the category chips with `MapPin`, the country name (fallback: code), and a “×” that calls `filters.clearCountry()`. Do not clear `q` or `categoryId`.

- [ ] **Step 4: Verify with Playwright**

Check: direct `?countryCode=JP&q=kyoto&categoryId=3&page=2` reflects every control; chip shows the name; “×” removes only the country; empty country result shows the empty state and “Clear filters” still works; pagination keeps `countryCode`.

- [ ] **Step 5: Commit**

```bash
git add frontend/src/stores/filter.js frontend/src/views/PackagesView.vue frontend/src/components/layouts/FilterP.vue
git commit -m "feat(frontend): filter catalog by country from the atlas"
```

---

### Task 6: Atlas styling across remaining screens

**Files:**
- Modify: `frontend/src/views/PackageView.vue`
- Modify: `frontend/src/views/CreateBookingView.vue`
- Modify: `frontend/src/views/BookingsView.vue`
- Modify: `frontend/src/views/ProfileView.vue`
- Modify: `frontend/src/views/LoginView.vue`
- Modify: `frontend/src/views/RegisterView.vue`
- Modify: `frontend/src/views/E404View.vue`
- Modify: `frontend/src/components/items/BookingItem.vue`
- Modify: `frontend/src/components/common/PaginationC.vue`
- Modify: `frontend/src/components/common/ErrorsF.vue`
- Modify: `frontend/src/components/common/AlertD.vue`
- Modify: `frontend/src/components/common/DropDown.vue`

**Interfaces:**
- Consumes: Task 1 tokens and `font-display`.

- [ ] **Step 1: Apply the display face and stamp eyebrows**

Change every page `h1` to `font-display` with `tracking-tight`; keep sizes. Convert section eyebrows to the shared stamp pattern (uppercase, `tracking-[0.18em]`, brass, short rule + coral dot). Do not change layout structure.

- [ ] **Step 2: Replace remaining hardcoded colors**

Audit: `rg -n "2dd4bf|45,212,191|38bdf8|text-white|bg-white|border-white|f59e0b" frontend/src`. Replace with tokens. Discounts use `bg-coral text-primary-foreground`; paid states use `text-sage`.

- [ ] **Step 3: Add editorial detail**

Detail price panel and booking summary get `font-display` prices, a dashed “ticket” separator, and coordinate-style microcopy. 404 gets a compass rose. Profile card gets a brass ring. Keep all labels and flows unchanged.

- [ ] **Step 4: Verify**

Run: `npm run lint && npm test && npm run build`; Playwright all routes; axe WCAG A/AA 0 violations.

- [ ] **Step 5: Commit**

```bash
git add frontend/src
git commit -m "feat(frontend): carry atlas identity through every screen"
```

---

### Task 7: Final verification and screenshots

**Files:**
- Modify: `_docs/front/home.webp`, `_docs/front/packages.webp`, `_docs/front/package.webp`, `_docs/front/booking.webp`, `_docs/front/bookings.webp`
- Modify: `.superpowers/sdd/2026-12-10-dark-ui-redesign/progress.md`

- [ ] **Step 1: Run all gates**

Run: `npm run lint && npm test && npm run build`; backend `CountryIndexTest`; `git diff --check`.

- [ ] **Step 2: Run browser checks**

Playwright: landing heights, map hover/click/focus, country chip, combined filters, login → packages, booking creation, profile, logout; axe on all routes; screenshots at 1440×900.

- [ ] **Step 3: Refresh docs screenshots and progress ledger**

Replace the five `_docs/front/*.webp` with the new screenshots; record commands and results in the progress ledger.

- [ ] **Step 4: Commit**

```bash
git add _docs/front .superpowers/sdd/2026-12-10-dark-ui-redesign/progress.md
git commit -m "docs: refresh screenshots for atlas redesign"
```
