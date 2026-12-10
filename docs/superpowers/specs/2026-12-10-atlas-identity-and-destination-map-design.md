# Aventuro — Identidad Atlas y mapa de destinos

## Intención

La app funciona y ya es dark-only, pero su identidad (teal, Manrope, glow) se
lee como SaaS genérico. Queremos que se sienta como una agencia de viajes
contemporánea: cálida, editorial y aventurera, sin perder la claridad ni la
compacidad de la landing. La pieza central será un mapa del mundo interactivo
que muestre los países con paquetes reales y lleve al catálogo filtrado.

## Objetivos

- Nueva identidad “atlas editorial”: tinta, papel, latón y coral; Fraunces
  para titulares y Manrope para UI.
- Mapa SVG interactivo en la landing con los países que tienen paquetes,
  recuento, precio desde y un paquete destacado.
- Clic en un país → `/packages?countryCode=XX`, con filtro de país visible y
  combinable con búsqueda, categoría y paginación.
- Mantener la landing sin scroll vertical en escritorio (1280×720 y superiores).
- Cambios mínimos de backend: un endpoint de agregación, sin migraciones.
- Conservar Vue 3, Vite, Pinia, Axios, Vue Router y la API actual.

## No objetivos

- i18n; la UI sigue en inglés y los nombres de país vienen de la API.
- Autenticación, pagos, favoritos ni cambios en el admin MoonShine.
- Globo 3D/WebGL ni mapas de proveedores externos.
- Rediseño de la arquitectura o migración a TypeScript/Nuxt.

## Enfoques considerados

**A. Atlas editorial + mapa SVG plano (elegido).** Identidad cálida y
cartográfica; mapa del mundo con países resaltados y pines. Ligero (~90 KB
gzip, cargado en diferido), accesible por teclado, sin WebGL y cabe en la
landing.

**B. Costa al atardecer + globo 3D.** Tres.js/globe.gl con rotación y arcos.
Más impacto, pero ~600 KB, depende de WebGL, complica teclado/móvil y rompe la
compacidad.

**C. Vuelo nocturno + globo de puntos.** Globo ligero + lista de países.
Moderno, pero menos cálido y menos “agencia de viajes”.

Descartadas B y C por peso, accesibilidad y por alejarse del tono editorial.

## Sistema visual

### Paleta (dark-only)

| Token | Valor | Uso |
|---|---|---|
| `--background` | `#0A120F` | Fondo tinta verdosa |
| `--foreground` | `#F4EDDF` | Papel cálido |
| `--card` | `#101B16` | Superficie |
| `--popover` | `#14211B` | Superficie elevada |
| `--primary` | `#D8A25A` | Latón; CTAs, enlaces activos |
| `--primary-foreground` | `#1B1205` | Texto sobre latón |
| `--secondary` | `#1A2A22` | Botones secundarios |
| `--muted` | `#14211B` | Fondos apagados |
| `--muted-foreground` | `#A9B5AA` | Texto secundario (sage) |
| `--accent` | `#1D3028` | Hover de menús |
| `--destructive` | `#E06A4E` | Errores y descuentos coral |
| `--border` | `#26362D` | Bordes |
| `--input` | `#2B3D33` | Inputs |
| `--ring` | `#D8A25A` | Foco |

Tokens extra: `--coral: #E87352`, `--sage: #8FAE8B`, `--paper: #EFE3CC`.
Se mantienen los radios 12–16 px.

### Tipografía

- Titulares: Fraunces Variable (`@fontsource-variable/fraunces`), pesos 500–700,
  `tracking-tight`, `line-height` 1.02–1.1. Token `--font-display`.
- UI y cuerpo: Manrope Variable (ya instalada).
- Coordenadas y cifras del mapa: `ui-monospace`, sin dependencia nueva.
- Los H1 de landing, auth, catálogo, detalle, reservas, perfil y 404 usan
  Fraunces; el resto de la jerarquía sigue en Manrope.

### Elementos visuales

- Fondo con curvas topográficas SVG muy sutiles (opacidad ≤ 0.05) y un glow
  cálido latón en la esquina superior derecha.
- Marca: `Compass` de Lucide dentro de un disco latón con anillo punteado.
- Eyebrows tipo sello: mayúsculas, tracking amplio, regla corta y punto coral.
- Tarjetas con borde cálido, brillo interior tenue y sombra latón al hover.
- Mapa con retícula de puntos, rutas punteadas y coordenadas decorativas.

## Endpoint de países

`GET /api/v1/countries` (público, sin migraciones):

```json
[
  {
    "code": "ID",
    "name": "Indonesia",
    "latitude": -2.5,
    "longitude": 118.0,
    "packages": 3,
    "from": 1512,
    "featured": {
      "title": "Bali Island Escape",
      "slug": "bali-island-escape",
      "image": "http://.../storage/packages/1.jpg",
      "price": 1890,
      "priced": 1512,
      "duration": 8
    }
  }
]
```

- `CountryController@index` agrupa los paquetes por `country_code`, resuelve
  nombre y coordenadas con `config('countries')` y ordena por `packages` desc y
  nombre.
- `from` es el menor precio efectivo (`priced() ?? price`) del país.
- `featured` es el paquete más barato del país, con `offer` cargado.
- Se reutiliza `PackageResource` para el paquete destacado.
- Ruta: `Route::apiResource('/countries', CountryController::class)->only('index')`.
- Test de feature: países con y sin paquetes, recuento, `from` y exclusión de
  códigos desconocidos.

## Mapa

- Componente `src/components/map/WorldMap.vue`, cargado con
  `defineAsyncComponent` para no engordar el bundle inicial.
- Datos: `world-atlas@2/countries-110m.json` + `topojson-client` + `d3-geo`
  (`geoNaturalEarth1`). Mapa numérico ISO→alpha-2 generado desde ISO 3166-1 y
  versionado en `src/lib/isoNumericToAlpha2.js` (con nota de licencia).
- Se elimina la Antártida. Proyección ajustada a un viewBox 960×480.
- Países sin paquetes: relleno apagado, no interactivos. Con paquetes: relleno
  latón translúcido, borde latón, pin en su latitud/longitud.
- Hover/focus: resalta el país y muestra una tarjeta con foto, nombre,
  “N journeys from $X” y flecha. La tarjeta también aparece para el primer país
  por defecto, para que siempre haya imagen.
- Clic/Enter/Espacio en país o pin → `router.push({ name: 'packages', query: { countryCode } })`.
- Teclado: países con paquetes son `role="button"`, `tabindex="0"` y
  `aria-label`; lista `sr-only` con enlaces equivalentes para lectores de
  pantalla. En móvil, fila de chips de países visible bajo el mapa.
- Estados: skeleton mientras carga; si el endpoint falla, mensaje con
  reintento y CTA a `/packages`.
- `prefers-reduced-motion`: sin pulsos ni animaciones de ruta.

## Landing

- Dos columnas en escritorio, sin scroll: hero a la izquierda, mapa a la
  derecha; la rejilla 2×2 de paquetes sale de la landing.
- Izquierda: eyebrow sello, H1 Fraunces (“The world, curated.”), una línea de
  apoyo, buscador, chips de categorías y fila de confianza.
- Derecha: panel “Live atlas” con contador de destinos, mapa, tarjeta de vista
  previa y enlace “All destinations”.
- En móvil se apila; el mapa mantiene una altura legible y la lista de países
  aparece como chips con scroll horizontal.
- Buscador → `/packages?q=`; categorías → `?categoryId=`; mapa → `?countryCode=`.

## Catálogo y filtro de país

- `PackagesView` envía `'countryCode[eq]': route.query.countryCode`.
- `filter` store añade `countryCode` y `countries` (caché de sesión), y
  `navigate()`/`reset()` lo conservan o limpian correctamente.
- `FilterP` sincroniza `countryCode` desde la URL y muestra un chip activo con
  el nombre del país y una “×” que lo quita sin borrar búsqueda ni categoría.
- Un país sin resultados usa el empty state existente y permite limpiar filtros.

## Resto de pantallas

- Los tokens nuevos recolorean toda la app automáticamente.
- Se sustituyen los 22 puntos con teal/blanco hardcodeados por tokens
  (`primary`, `paper`, `coral`) y sombras cálidas.
- Los H1 pasan a Fraunces; las tarjetas de paquete, detalle, reserva, bookings,
  perfil, auth y 404 conservan su estructura y reciben los motivos del atlas.
- El panel de marca de auth usa el patrón topográfico y una cita; sin imágenes
  dependientes del backend.

## Accesibilidad y rendimiento

- Contraste WCAG AA en texto, chips, botones y estados.
- Foco visible latón en todos los interactivos; el mapa no atrapa el foco.
- Mapa diferido; `world-atlas` + `d3-geo` + `topojson` ≈ 90 KB gzip.
- Sin WebGL, sin fuentes extra más allá de Fraunces.
- Respeto de `prefers-reduced-motion`.

## Verificación

- `npm run lint`, `npm test`, `npm run build`.
- Backend: test de feature del endpoint de países y `pint --dirty`.
- Playwright: landing sin scroll de 1280×720 a 1920×1080; sin overflow
  horizontal a 320/390; clic en país → URL y resultados correctos; chip de país;
  búsqueda/categoría/paginación combinadas.
- axe-core WCAG A/AA en todas las rutas, incluido el mapa con foco.
- Preview con API mock actualizada (`/api/v1/countries` y filtro por país).

## Riesgos

- El mapa depende de que el endpoint de países responda; hay fallback con
  reintento.
- Los IDs numéricos de `world-atlas` no cubren territorios disputados; esos
  países no se resaltan, pero siguen accesibles por la lista de chips.
- El seed usa ~200 países al azar para 50 paquetes; la densidad de pines en
  Europa puede requerir ajustar el tamaño del pin, no la lógica.
- El backend no está disponible en este entorno (MySQL); el endpoint se valida
  con el contenedor de Sail y tests, no solo con mocks.
