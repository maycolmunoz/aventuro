# Aventuro — Rediseño visual dark-only

## Intención

Rediseñar todas las pantallas del frontend Vue de Aventuro para que compartan
una identidad oscura consistente, una jerarquía clara y una landing compacta
que quepa en una pantalla de escritorio. El objetivo es que el producto se
sienta cuidado y fácil de recorrer, sin tocar el backend ni migrar la
arquitectura.

## Objetivos

- Dark mode exclusivo, con tokens de color y tipografía únicos.
- Landing funcional y compacta: sin scroll a 1366×768 y superiores.
- Navbar reorganizado, sticky, con estado activo, acceso a reservas y menú
  móvil.
- Paquetes, detalle, checkout, reservas, perfil, auth y 404 con el mismo
  sistema visual.
- shadcn-vue en versión JavaScript, integrado en `src/components/ui`, sin
  Nuxt y sin TypeScript.
- Mantener Vue Router, Pinia, Axios y vue-toastification.

## No objetivos

- Pagos, favoritos, mapas, i18n, toggle de tema claro, cambios de backend.
- Rediseño del admin MoonShine.
- Migración a Nuxt o a TypeScript.
- Animaciones complejas o librerías de movimiento.

## Restricciones

- Solo frontend (`frontend/`).
- UI en inglés, como la actual.
- La API se consume tal como está hoy.
- El trabajo se hace en la rama `dark-ui-redesign`.
- `npm run lint` y `npm run build` deben pasar.

## Enfoque elegido

**A. shadcn-vue.** Componentes copiados al repo, construidos sobre Reka UI y
Tailwind CSS 4. Se generan en JavaScript (`typescript: false`) para respetar
el proyecto actual. Se retira daisyUI para evitar dos sistemas de estilos.

Alternativas descartadas: Nuxt UI v4 (árbol de dependencias y auto-imports
demasiado grandes para 9 pantallas) y daisyUI con tema propio (menos pulido en
dropdowns/drawers y origen del look genérico actual).

## Sistema visual

- Fondo `#060B14`; superficies `#0C1524`; superficie elevada `#0F1A2B`.
- Texto `#E8EEF8`; muted `#93A4BD`; bordes blancos al 8 %.
- Primario teal `#2DD4BF`; ámbar `#F59E0B` solo para descuentos; rojo para
  errores; verde para estados pagados.
- Manrope variable para todo. Radios de 12–16 px.
- Fondo con glow radial sutil; sin glass blanco.
- Solo dark: `class="dark"` en `<html>`, `color-scheme: dark`.
- Toasts de vue-toastification reestilizados a superficie oscura.

## Estructura

- `AppLayout`: fondo, navbar sticky y `<main>`.
- `NavBar`: marca, links activos, auth o avatar con menú; Sheet en móvil.
- Auth fuera del layout, con panel de marca y tarjeta de formulario.
- 404 dentro del layout para conservar la navegación.

## Landing

Una sola pantalla en desktop:

- Columna izquierda: eyebrow, H1 "Explore beyond the horizon", una línea de
  apoyo, buscador y chips de categorías, más una fila de confianza.
- Columna derecha: 2×2 de paquetes destacados de la API, con imagen completa,
  categoría, país, duración y precio; enlace "View all packages".
- Buscador → `/packages?q=`; chips → `/packages?categoryId=`.
- Skeletons y estado de error con reintento.
- Móvil: apilado con scroll natural.
- Se eliminan el "Aventuro" duplicado, "Our Packages" y el párrafo largo.

## Pantallas

- **Packages**: header compacto, buscador, chips horizontales, grid de 3
  columnas, skeletons, empty state, paginación compacta.
- **Detalle**: imagen grande + panel sticky con precio, incluidos y Reserve.
- **Crear reserva**: formulario + resumen lateral con total; fecha mínima hoy;
  estado de carga; sin doble submit.
- **Bookings**: cards con estado, fecha, personas y total; empty state.
- **Perfil**: tarjeta centrada con iniciales y formulario en dos columnas.
- **Auth/404**: mismo sistema de tarjetas, tipografía y botones.

## Comportamiento

- Sincronizar filtros con la URL (`q`, `categoryId`, `page`).
- Comparar `categoryId` como string.
- Debounce de ~350 ms en el buscador; paginación con límites válidos.
- Listas inicializadas como `[]`; `try/catch/finally` en fetches.
- `formatPrice` compartido.
- Deduplicar categorías por nombre como defensa ante datos viejos del seed.

## Riesgos

- El CLI de shadcn-vue puede modificarse según la versión; si falla, se copian
  los componentes del registry y se convierten a JS.
- Al retirar daisyUI puede quedar alguna clase sin migrar; se audita al final.
- Sin suite de frontend; la verificación es lint, build, tests de helpers con
  `node --test` y recorrido manual con la API levantada.

## Criterios de aceptación

- Landing sin scroll vertical a 1440×900 y 1366×768.
- Navbar consistente y funcional en desktop y móvil.
- Todas las rutas usan los mismos tokens, tipografía y componentes.
- `npm run lint`, `npm run build` y `npm test` pasan.
- No quedan clases ni dependencias de daisyUI.
