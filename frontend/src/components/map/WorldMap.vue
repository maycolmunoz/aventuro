<script setup>
import { computed, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowUpRight, MapPin } from '@lucide/vue'
import topology from 'world-atlas/countries-110m.json'
import { buildWorld, MAP_HEIGHT, MAP_WIDTH } from '@/lib/map'
import { formatPrice } from '@/lib/format'

const props = defineProps({
  countries: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['select'])

const world = buildWorld(topology)

const countryMap = computed(() => new Map(props.countries.map((country) => [country.code, country])))
const pins = computed(() =>
  props.countries
    .map((country) => {
      const point = world.project([country.longitude, country.latitude])
      return point ? { ...country, x: point[0], y: point[1] } : null
    })
    .filter((country) => country && Number.isFinite(country.x) && Number.isFinite(country.y)),
)
const fallback = computed(() => props.countries.find((country) => country.featured) ?? null)
const active = ref(null)
const current = computed(() => active.value ?? fallback.value)

function isAvailable(code) {
  return Boolean(code) && countryMap.value.has(code)
}

function activate(country) {
  active.value = country
}

function select(country) {
  if (country?.code) emit('select', country.code)
}

function shapeClass(code) {
  if (!isAvailable(code)) {
    return 'fill-secondary/70 stroke-border/60'
  }

  if (active.value?.code === code) {
    return 'fill-coral/50 stroke-coral'
  }

  return 'fill-primary/35 stroke-primary/80 hover:fill-primary/55'
}

function label(country) {
  return `${country.name}: ${country.packages} journey${country.packages === 1 ? '' : 's'}`
}
</script>

<template>
  <div
    class="relative overflow-hidden rounded-3xl border border-border/70 bg-card/50 shadow-[0_30px_80px_-40px_rgba(0,0,0,0.85)]"
  >
    <div class="flex items-center justify-between border-b border-border/60 px-5 py-4">
      <div>
        <p class="flex items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.22em] text-primary">
          <span class="h-px w-5 bg-primary/60" />
          Live atlas
          <span class="size-1 rounded-full bg-coral" />
        </p>
        <p class="mt-1 font-display text-xl leading-none">Where we go</p>
      </div>
      <p class="rounded-full border border-border/70 bg-background/50 px-3 py-1 text-[11px] font-medium text-muted-foreground">
        {{ countries.length }} destinations
      </p>
    </div>

    <div class="relative bg-[radial-gradient(circle,rgba(216,162,90,0.14)_1px,transparent_1px)] bg-[length:18px_18px] p-3 sm:p-4">
      <svg
        :viewBox="`0 0 ${MAP_WIDTH} ${MAP_HEIGHT}`"
        class="h-auto w-full"
        role="group"
        aria-label="World map of destinations with available trips"
        preserveAspectRatio="xMidYMid meet"
      >
        <path
          v-for="shape in world.countries"
          :key="shape.code || shape.name"
          :d="shape.path"
          vector-effect="non-scaling-stroke"
          class="stroke-[0.8] transition-colors duration-200"
          :class="shapeClass(shape.code)"
          :tabindex="isAvailable(shape.code) ? 0 : undefined"
          :role="isAvailable(shape.code) ? 'button' : undefined"
          :aria-label="isAvailable(shape.code) ? label(countryMap.get(shape.code)) : undefined"
          @mouseenter="isAvailable(shape.code) && activate(countryMap.get(shape.code))"
          @focus="isAvailable(shape.code) && activate(countryMap.get(shape.code))"
          @click="isAvailable(shape.code) && select(countryMap.get(shape.code))"
          @keydown.enter.space.prevent="isAvailable(shape.code) && select(countryMap.get(shape.code))"
        />

        <g
          v-for="pin in pins"
          :key="`pin-${pin.code}`"
          aria-hidden="true"
          class="cursor-pointer"
          @mouseenter="activate(pin)"
          @click="select(pin)"
        >
          <circle :cx="pin.x" :cy="pin.y" r="10" class="fill-transparent" />
          <circle :cx="pin.x" :cy="pin.y" r="6" class="fill-primary/20" />
          <circle :cx="pin.x" :cy="pin.y" r="2.6" class="fill-coral" />
        </g>
      </svg>

      <button
        v-if="current?.featured"
        type="button"
        class="absolute bottom-6 left-6 hidden w-60 overflow-hidden rounded-2xl border border-primary/30 bg-background/90 text-left shadow-2xl backdrop-blur transition-colors hover:border-primary/60 sm:block"
        @click="select(current)"
      >
        <span class="relative block h-24 overflow-hidden">
          <img
            :src="current.featured.image"
            :alt="current.featured.title"
            class="h-full w-full object-cover"
            loading="lazy"
          />
          <span class="absolute inset-0 bg-gradient-to-t from-background/90 via-background/20 to-transparent" />
        </span>
        <span class="block p-3">
          <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-primary">
            {{ current.packages }} {{ current.packages === 1 ? 'journey' : 'journeys' }} from
            {{ formatPrice(current.from) }}
          </span>
          <span class="mt-1 flex items-center justify-between gap-2">
            <span class="font-display text-lg leading-tight">{{ current.name }}</span>
            <ArrowUpRight class="size-4 shrink-0 text-coral" />
          </span>
          <span class="mt-0.5 line-clamp-1 block text-xs text-muted-foreground">
            {{ current.featured.title }}
          </span>
        </span>
      </button>
    </div>

    <button
      v-if="current?.featured"
      type="button"
      class="mx-4 mb-4 flex items-center gap-3 rounded-2xl border border-border/70 bg-background/50 p-3 text-left sm:hidden"
      @click="select(current)"
    >
      <img
        :src="current.featured.image"
        :alt="current.featured.title"
        class="h-16 w-20 shrink-0 rounded-xl object-cover"
        loading="lazy"
      />
      <span class="min-w-0">
        <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-primary">
          {{ current.packages }} {{ current.packages === 1 ? 'journey' : 'journeys' }} ·
          {{ formatPrice(current.from) }}
        </span>
        <span class="mt-0.5 block truncate font-display text-lg">{{ current.name }}</span>
        <span class="block truncate text-xs text-muted-foreground">{{ current.featured.title }}</span>
      </span>
    </button>

    <div class="flex gap-2 overflow-x-auto px-4 pb-4 scrollbar-none sm:hidden">
      <button
        v-for="country in countries"
        :key="`chip-${country.code}`"
        type="button"
        class="flex shrink-0 items-center gap-1.5 rounded-full border border-border/70 bg-background/50 px-3 py-1.5 text-xs font-medium text-muted-foreground"
        @click="select(country)"
      >
        <MapPin class="size-3 text-primary" />
        {{ country.name }}
      </button>
    </div>

    <div class="flex items-center justify-between border-t border-border/60 px-5 py-3">
      <p class="flex items-center gap-2 text-xs text-muted-foreground">
        <span class="size-1.5 rounded-full bg-primary" />
        Countries with trips
      </p>
      <RouterLink
        :to="{ name: 'packages' }"
        class="text-xs font-medium text-primary underline-offset-4 hover:underline"
      >
        All destinations
      </RouterLink>
    </div>
  </div>
</template>
