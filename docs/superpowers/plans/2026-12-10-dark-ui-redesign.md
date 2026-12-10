# Aventuro Dark UI Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Rediseñar todas las pantallas del frontend Vue con una identidad dark-only consistente, una landing compacta sin scroll en desktop y shadcn-vue en JavaScript.

**Architecture:** Se copian componentes de shadcn-vue (Reka UI + Tailwind 4) a `src/components/ui`, se definen tokens CSS en `src/assets/main.css` y se reescriben las vistas existentes sobre esos componentes. Se mantienen Vue Router, Pinia, Axios y la API actual. Se retira daisyUI.

**Tech Stack:** Vue 3.5, Vite 6, Pinia 2, Tailwind CSS 4, shadcn-vue (JS), Reka UI, lucide-vue-next, Manrope variable.

**Spec:** `docs/superpowers/specs/2026-12-10-dark-ui-redesign-design.md`

## Global Constraints

- Solo se modifica `frontend/`; no se toca `backend/`.
- Dark mode exclusivo; sin toggle claro/oscuro.
- Componentes shadcn en JavaScript; no se introduce TypeScript.
- UI en inglés.
- Se mantienen las rutas y la API actuales.
- `npm run lint`, `npm run build` y `npm test` deben pasar.
- No se añaden features nuevas (pagos, favoritos, mapas, i18n).

## Review Focus

- API caída o vacía: landing, packages y bookings muestran error/empty state, nunca un skeleton infinito.
- Títulos o países largos: las cards truncan o envuelven sin romper la rejilla.
- Entrada directa con `?q=`, `?categoryId=` o `?page=`: los inputs reflejan la URL y la página se limita a un rango válido.
- Móvil: el Sheet y el menú de usuario cierran al navegar y no bloquean el scroll.
- Categorías duplicadas por datos viejos: se deduplican y el chip activo se compara como string.

---

### Task 1: Fundación visual, dependencias y helpers

**Files:**
- Modify: `frontend/package.json`, `frontend/jsconfig.json`, `frontend/index.html`, `frontend/src/assets/main.css`, `frontend/src/main.js`
- Create: `frontend/components.json`, `frontend/src/lib/utils.js`, `frontend/src/lib/format.js`, `frontend/src/lib/utils.test.js`
- Generate: `frontend/src/components/ui/**`

**Interfaces:**
- Produces: `formatPrice(value: number) -> string`, `initials(name: string) -> string`, `uniqueByName(items: Array<{name: string}>) -> Array`, `clampPage(page, lastPage) -> number`, `cn(...classes) -> string`.
- Produces: exports `Button`, `Card`, `Badge`, `Input`, `Label`, `Skeleton`, `DropdownMenu*`, `Sheet*`, `Separator` desde `@/components/ui/*`.

- [ ] **Step 1: Instalar dependencias**

Run:
```bash
cd frontend
npm install reka-ui class-variance-authority clsx tailwind-merge lucide-vue-next @fontsource-variable/manrope
npm install -D tw-animate-css
```

- [ ] **Step 2: Escribir tests de helpers (RED)**

Crear `src/lib/utils.test.js` con tests para `formatPrice(12831) === '$12,831'`, `initials('Ada Lovelace') === 'AL'`, `uniqueByName` conservando el primer duplicado y `clampPage('9', 3) === 3`.

- [ ] **Step 3: Ejecutar tests y verlos fallar**

Run: `npm test`
Expected: FAIL porque `src/lib/utils.js` y `src/lib/format.js` no existen.

- [ ] **Step 4: Implementar helpers**

Crear `src/lib/utils.js` (`cn`, `initials`, `uniqueByName`, `clampPage`) y `src/lib/format.js` (`formatPrice`). Añadir `"test": "node --test src/lib/"` a `package.json`.

- [ ] **Step 5: Ejecutar tests y verlos pasar**

Run: `npm test`
Expected: PASS, 4 tests.

- [ ] **Step 6: Configurar shadcn-vue en JavaScript**

Crear `components.json` con `typescript: false`, CSS en `src/assets/main.css` y aliases `@/components`, `@/lib/utils`, `@/components/ui`. Añadir `baseUrl` a `jsconfig.json`. Ejecutar:
```bash
npx shadcn-vue@latest add button card badge input label skeleton dropdown-menu sheet separator -y
```
Verificar que los archivos generados sean `.js` y `<script setup>` sin `lang="ts"`. Si el CLI falla, copiar los JSON de `https://www.shadcn-vue.com/r/styles/new-york/<componente>.json` y convertir a JS.

- [ ] **Step 7: Tokens y base CSS**

Reemplazar `src/assets/main.css`: quitar el plugin daisyUI, importar Tailwind y `tw-animate-css`, definir variables dark (`--background`, `--foreground`, `--card`, `--primary`, `--border`, etc.), mapearlas con `@theme inline`, fijar `color-scheme: dark`, body con glow radial, foco visible, scrollbar y overrides de vue-toastification. Importar Manrope en `src/main.js`. En `index.html`: `<html lang="en" class="dark">`, sin `data-theme`, meta `theme-color`.

- [ ] **Step 8: Build**

Run: `npm run build`
Expected: PASS.

- [ ] **Step 9: Commit**

```bash
git add frontend docs
git commit -m "feat(frontend): add dark design foundation with shadcn-vue"
```

### Task 2: Componentes compartidos (alertas y paginación)

**Files:**
- Modify: `frontend/src/components/common/AlertD.vue`, `frontend/src/components/common/ErrorsF.vue`, `frontend/src/components/common/PaginationC.vue`

**Interfaces:**
- Consumes: `Button` de `@/components/ui/button`.
- Produces: `PaginationC` con prop `meta` (`{ current_page, last_page, total }`), sin depender de `useFilterStore`; navega con `router.push({ query: { ...route.query, page } })`.

- [ ] **Step 1: Rediseñar `AlertD` y `ErrorsF`**

`AlertD`: superficie `bg-destructive/10`, borde `border-destructive/30`, icono `CircleAlert` de lucide, texto legible. `ErrorsF`: computed que aplana arrays u objetos de errores y no renderiza nada si está vacío.

- [ ] **Step 2: Reescribir `PaginationC`**

Props `meta`. Botones Previous/Next con `Button variant="outline" size="sm"`, deshabilitados en los extremos, texto `Page X of Y`. `goTo(page)` usa `clampPage` y conserva el resto del query.

- [ ] **Step 3: Verificar**

Run: `npm run build`
Expected: PASS.

- [ ] **Step 4: Commit**

```bash
git add frontend/src/components
git commit -m "refactor(frontend): restyle shared alerts and pagination"
```

### Task 3: Layout, navbar y router

**Files:**
- Modify: `frontend/src/components/layouts/AppLayout.vue`, `frontend/src/components/common/NavBar.vue`, `frontend/src/components/common/DropDown.vue`, `frontend/src/router/index.js`

**Interfaces:**
- Consumes: `Button`, `Sheet*`, `DropdownMenu*`, `initials`.
- Produces: `NavBar` sin props; `DropDown` como menú de usuario autenticado; 404 dentro de `AppLayout`.

- [ ] **Step 1: Rehacer `NavBar`**

Header sticky de 64 px, fondo `bg-background/80` + blur + borde. Marca con icono `Compass` y wordmark. Links Packages y Bookings (si hay token) con estado activo y `aria-current`. Derecha: Sign in (ghost) + Create account (primary), o `DropDown`. Móvil: botón hamburguesa con `Sheet` lateral; cerrar al navegar. `main.js`/layout sin cambios de lógica de auth.

- [ ] **Step 2: Rehacer `DropDown`**

Trigger circular con iniciales, nombre oculto en pantallas pequeñas y `ChevronDown`. Menú con email, Profile, My bookings, separador y Sign out (`handleLogout`).

- [ ] **Step 3: Actualizar `AppLayout` y router**

`AppLayout`: `min-h-dvh flex flex-col` + `main flex-1`. Mover la ruta catch-all dentro de los children de `AppLayout` para que el 404 tenga navbar.

- [ ] **Step 4: Verificar**

Run: `npm run build`
Expected: PASS.

- [ ] **Step 5: Commit**

```bash
git add frontend/src/components frontend/src/router
git commit -m "feat(frontend): redesign navbar and app shell"
```

### Task 4: Landing y cards de paquete

**Files:**
- Modify: `frontend/src/views/HomeView.vue`, `frontend/src/components/items/PackageItem.vue`
- Create: `frontend/src/components/items/FeaturedPackageCard.vue`

**Interfaces:**
- Consumes: API `/api/v1/packages`, `useFilterStore().getCategories`, `formatPrice`, `uniqueByName`.
- Produces: `PackageItem` prop `pack` para la rejilla de Packages; `FeaturedPackageCard` prop `pack` para la landing.

- [ ] **Step 1: Rediseñar `PackageItem`**

Card completa como `RouterLink`: imagen `aspect-[16/10]` con hover, badge de categoría, descuento ámbar, país con `MapPin`, título `line-clamp-2`, duración con `Clock`, precio con `formatPrice` y precio original tachado si aplica.

- [ ] **Step 2: Crear `FeaturedPackageCard`**

Card visual para la landing: imagen completa en `aspect-[4/3]`, degradado inferior, categoría arriba, descuento arriba a la derecha, país/duración/título/precio abajo. Todo el bloque enlaza al detalle.

- [ ] **Step 3: Rehacer `HomeView`**

Fetch de paquetes con `loading`/`error`; categorías con `getCategories` y `uniqueByName` (máximo 6). Layout `lg:grid-cols-[0.9fr_1.1fr]` con `min-h-[calc(100dvh-4rem)]`, H1 "Explore beyond the horizon", subtítulo de una línea, buscador (`q`) y chips (`categoryId`). Derecha: 2×2 de `FeaturedPackageCard` + "View all packages". Skeletons y error con reintento. Sin "Aventuro" duplicado ni "Our Packages".

- [ ] **Step 4: Verificar**

Run: `npm run build`
Expected: PASS. Si es posible, abrir `/` a 1366×768 y comprobar que no hay scroll vertical.

- [ ] **Step 5: Commit**

```bash
git add frontend/src/views/HomeView.vue frontend/src/components/items
git commit -m "feat(frontend): rebuild compact landing page"
```

### Task 5: Packages, filtros y paginación

**Files:**
- Modify: `frontend/src/components/layouts/FilterP.vue`, `frontend/src/views/PackagesView.vue`, `frontend/src/stores/filter.js`

**Interfaces:**
- Consumes: `Input`, `Button`, `Badge`, `PackageItem`, `PaginationC`, `clampPage`, `uniqueByName`.
- Produces: `FilterP` con `<slot />` para resultados; store `queries` con `{ q, categoryId }`; navegación a `packages` con query limpia.

- [ ] **Step 1: Simplificar el store de filtros**

`queries = { q: '', categoryId: '' }`. `navigate()` construye query solo con valores no vacíos. `getCategories()` mantiene cache y captura errores. Eliminar `page` del store.

- [ ] **Step 2: Rehacer `FilterP`**

Header "Explore packages" + contador, buscador con icono y debounce de 350 ms, chips horizontales con "All" y deduplicación por nombre, botón Clear cuando hay filtros. Sincronizar `q` y `categoryId` desde `route.query` con `watch(..., { immediate: true })`. Comparar IDs como string.

- [ ] **Step 3: Rehacer `PackagesView`**

Fetch con `page`, `q`, `categoryId` desde la URL; estados `loading`/`error`; lista inicial `[]`; guardar contra respuestas fuera de orden con un contador de petición. Grid `sm:grid-cols-2 xl:grid-cols-3`, skeletons, empty state y `PaginationC`.

- [ ] **Step 4: Verificar**

Run: `npm run build`
Expected: PASS. Probar `/packages?q=beach`, `/packages?categoryId=1`, `/packages?page=2` y Clear.

- [ ] **Step 5: Commit**

```bash
git add frontend/src/components/layouts/FilterP.vue frontend/src/views/PackagesView.vue frontend/src/stores/filter.js
git commit -m "feat(frontend): redesign package browsing and filters"
```

### Task 6: Detalle, checkout, reservas, perfil, auth y 404

**Files:**
- Modify: `frontend/src/views/PackageView.vue`, `frontend/src/views/CreateBookingView.vue`, `frontend/src/views/BookingsView.vue`, `frontend/src/views/E404View.vue`, `frontend/src/components/items/BookingItem.vue`, `frontend/src/components/forms/ProfileForm.vue`, `frontend/src/components/forms/AuthForm.vue`
- Delete: `frontend/src/components/common/LoadingC.vue`, `frontend/src/components/icons/CategoryIcon.vue`

**Interfaces:**
- Consumes: UI kit, `formatPrice`, `PaginationC`, `ErrorsF`, `Skeleton`.
- Produces: todas las rutas restantes con el sistema visual.

- [ ] **Step 1: Detalle de paquete**

Breadcrumb/volver, imagen grande a la izquierda, panel sticky a la derecha: categoría, título, descripción, incluidos con `Check`, país, duración, precio/descuento y CTA Reserve. Skeleton y 404.

- [ ] **Step 2: Crear reserva**

Grid formulario + resumen lateral. Campos Phone, Address, Travel date (`min` hoy), People (1–20). Total calculado con `formatPrice`. `submitting` para evitar doble submit; errores con `ErrorsF`; toast al crear; redirección a `/bookings`.

- [ ] **Step 3: Reservas**

Header con contador, grid de `BookingItem` con estado (Pending/Payed/Cancelled), fecha, personas, total y enlace al paquete. Empty state con CTA y `PaginationC`.

- [ ] **Step 4: Perfil, auth y 404**

Perfil: tarjeta centrada, iniciales, dos secciones (personal/contacto) y guardado con estado. Auth: pantalla partida con panel de marca y tarjeta; títulos y links según Login/Register; estado de submit. 404: centrado, número grande, botones Home/Packages.

- [ ] **Step 5: Eliminar componentes muertos**

Borrar `LoadingC.vue` y `CategoryIcon.vue`; quitar imports y usos.

- [ ] **Step 6: Verificar**

Run: `npm run build`
Expected: PASS.

- [ ] **Step 7: Commit**

```bash
git add frontend/src/views frontend/src/components
git commit -m "feat(frontend): redesign detail, booking, profile and auth screens"
```

### Task 7: Limpieza y verificación final

**Files:**
- Modify: `frontend/package.json`, `frontend/README.md`, `README.MD`
- Audit: todo `frontend/src`

- [ ] **Step 1: Retirar daisyUI**

Run: `cd frontend && npm uninstall daisyui`
Buscar restos: `rg -n "daisy|btn |btn-|badge |card |input |fieldset|menu dropdown|loading loading|skeleton" src`. Reemplazar lo que quede.

- [ ] **Step 2: Actualizar documentación**

Cambiar el stack del README a shadcn-vue/Reka UI/Manrope. Mantener instrucciones de setup.

- [ ] **Step 3: Verificación completa**

Run:
```bash
cd frontend
npm test
npm run lint
npm run build
```
Expected: los tres pasan. Revisar a 1440×900, 1366×768 y 390×844: landing sin scroll, navbar, menús, filtros, detalle, reserva, bookings, perfil, login/register y 404.

- [ ] **Step 4: Commit**

```bash
git add frontend README.MD
git commit -m "chore(frontend): remove daisyui and verify dark redesign"
```

## Self-Review

- Cobertura del spec: landing, navbar, packages, detalle, checkout, bookings, perfil, auth, 404, tokens, shadcn JS y retirada de daisyUI tienen tarea.
- Interfaces: `formatPrice`, `uniqueByName`, `clampPage` e `initials` se definen en Task 1 y se consumen en Tasks 2–6; `PaginationC` deja de depender del store.
- Sin tests de componentes: la verificación es build/lint + tests de helpers + recorrido manual, documentado en el spec.
