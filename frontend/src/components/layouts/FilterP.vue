<script setup>
import { computed, onMounted, onUnmounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { Search, MapPin, X } from '@lucide/vue'
import { useFilterStore } from '@/stores/filter'
import { uniqueByName } from '@/lib/utils'
import { Input } from '@/components/ui/input'

const props = defineProps({
  total: {
    type: Number,
    default: null,
  },
})

const route = useRoute()
const filters = useFilterStore()

let searchTimer

const categoryOptions = computed(() => uniqueByName(filters.categories))
const activeCountry = computed(() =>
  filters.countries.find((country) => country.code === filters.queries.countryCode),
)
const hasFilters = computed(
  () =>
    Boolean(filters.queries.q) ||
    Boolean(filters.queries.categoryId) ||
    Boolean(filters.queries.countryCode),
)

function isActive(category) {
  return String(filters.queries.categoryId) === String(category.id)
}

function syncFromRoute(query) {
  filters.queries.q = typeof query.q === 'string' ? query.q : ''
  filters.queries.categoryId = query.categoryId ? String(query.categoryId) : ''
  filters.queries.countryCode = query.countryCode ? String(query.countryCode) : ''
}

function clearTimer() {
  window.clearTimeout(searchTimer)
}

function search() {
  clearTimer()
  filters.navigate()
}

function scheduleSearch() {
  clearTimer()
  searchTimer = window.setTimeout(() => filters.navigate(), 350)
}

function selectCategory(categoryId) {
  clearTimer()
  filters.queries.categoryId = categoryId
  filters.navigate()
}

function clearAll() {
  clearTimer()
  filters.reset()
}

watch(() => route.query, syncFromRoute, { immediate: true })

onMounted(() => {
  filters.getCategories().catch(() => {})
  filters.getCountries().catch(() => {})
})

onUnmounted(() => {
  clearTimer()
})
</script>

<template>
  <section class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-6">
      <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
        <div>
          <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Explore</p>
          <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl">
            Travel packages
          </h1>
          <p class="mt-2 text-sm text-muted-foreground">
            <template v-if="props.total !== null">
              <span class="font-semibold text-foreground">{{ props.total }}</span>
              experiences across curated destinations.
            </template>
            <template v-else> Curated trips, ready to book. </template>
          </p>
        </div>

        <form class="relative w-full md:max-w-xs" @submit.prevent="search">
          <Search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
          <Input
            v-model="filters.queries.q"
            type="search"
            placeholder="Search destinations"
            aria-label="Search destinations"
            class="h-10 pl-9"
            @input="scheduleSearch"
            @keydown.enter.prevent="search"
          />
        </form>
      </div>

      <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
        <button
          type="button"
          class="shrink-0 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors"
          :class="
            !filters.queries.categoryId
              ? 'border-primary/40 bg-primary/15 text-primary'
              : 'border-border/70 bg-secondary/60 text-muted-foreground hover:border-primary/30 hover:text-foreground'
          "
          :aria-pressed="!filters.queries.categoryId"
          @click="selectCategory('')"
        >
          All
        </button>

        <button
          v-for="category in categoryOptions"
          :key="category.id"
          type="button"
          class="shrink-0 rounded-full border px-3 py-1.5 text-xs font-medium transition-colors"
          :class="
            isActive(category)
              ? 'border-primary/40 bg-primary/15 text-primary'
              : 'border-border/70 bg-secondary/60 text-muted-foreground hover:border-primary/30 hover:text-foreground'
          "
          :aria-pressed="isActive(category)"
          @click="selectCategory(category.id)"
        >
          {{ category.name }}
        </button>

        <button
          v-if="filters.queries.countryCode"
          type="button"
          class="flex shrink-0 items-center gap-1.5 rounded-full border border-primary/40 bg-primary/15 px-3 py-1.5 text-xs font-medium text-primary"
          :aria-label="`Remove ${activeCountry?.name || filters.queries.countryCode} filter`"
          @click="filters.clearCountry()"
        >
          <MapPin class="size-3" />
          {{ activeCountry?.name || filters.queries.countryCode }}
          <X class="size-3" />
        </button>

        <button
          v-if="hasFilters"
          type="button"
          class="ml-auto flex shrink-0 items-center gap-1 text-xs font-medium text-muted-foreground transition-colors hover:text-foreground"
          @click="clearAll"
        >
          <X class="size-3.5" />
          Clear
        </button>
      </div>

      <slot />
    </div>
  </section>
</template>
