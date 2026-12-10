<script setup>
import { computed, defineAsyncComponent, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { RouterLink, useRouter } from 'vue-router'
import { ArrowRight, Clock, Compass, MapPin, Search, ShieldCheck } from '@lucide/vue'
import client from '@/utils/client'
import { useFilterStore } from '@/stores/filter'
import { uniqueByName } from '@/lib/utils'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Skeleton } from '@/components/ui/skeleton'

const WorldMap = defineAsyncComponent(() => import('@/components/map/WorldMap.vue'))

const router = useRouter()
const filters = useFilterStore()
const { categories } = storeToRefs(filters)

const countries = ref([])
const loading = ref(true)
const error = ref(false)
const query = ref('')

const popularCategories = computed(() => uniqueByName(categories.value).slice(0, 6))

async function fetchCountries() {
  loading.value = true
  error.value = false

  try {
    const response = await client.get('/api/v1/countries')
    countries.value = response.data ?? []
  } catch {
    error.value = true
    countries.value = []
  } finally {
    loading.value = false
  }
}

function search() {
  const term = query.value.trim()
  router.push({ name: 'packages', query: term ? { q: term } : {} })
}

function browseCategory(categoryId) {
  router.push({ name: 'packages', query: { categoryId } })
}

function selectCountry(code) {
  router.push({ name: 'packages', query: { countryCode: code } })
}

onMounted(() => {
  fetchCountries()
  filters.getCategories().catch(() => {})
})
</script>

<template>
  <section class="relative overflow-hidden">
    <div
      class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-8 sm:px-6 lg:min-h-[calc(100dvh-4rem)] lg:grid-cols-[minmax(0,0.82fr)_minmax(0,1.18fr)] lg:gap-12 lg:px-8 lg:py-10"
    >
      <div class="relative z-10 min-w-0">
        <p
          class="mb-5 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.22em] text-primary"
        >
          <span class="h-px w-6 bg-primary/60" />
          Atlas of journeys
          <span class="size-1 rounded-full bg-coral" />
        </p>

        <h1
          class="max-w-xl font-display text-4xl font-semibold leading-[1.02] tracking-tight sm:text-5xl xl:text-6xl"
        >
          The world,
          <span class="italic text-primary">curated.</span>
        </h1>

        <p class="mt-4 max-w-md text-base leading-relaxed text-muted-foreground">
          Hand-picked journeys, local guides and stays worth the detour. Pick a country on the
          atlas and start there.
        </p>

        <form class="mt-7 flex max-w-md gap-2" @submit.prevent="search">
          <div class="relative flex-1">
            <MapPin class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
            <Input
              v-model="query"
              placeholder="Where do you want to go?"
              aria-label="Search destinations"
              class="h-11 pl-9"
            />
          </div>
          <Button type="submit" class="h-11 px-5">
            <Search class="size-4" />
            Search
          </Button>
        </form>

        <div v-if="popularCategories.length" class="mt-5 flex flex-wrap items-center gap-2">
          <span class="mr-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-muted-foreground">
            Popular
          </span>
          <button
            v-for="category in popularCategories"
            :key="category.id"
            type="button"
            class="rounded-full border border-border/70 bg-secondary/60 px-3 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:border-primary/40 hover:text-foreground"
            @click="browseCategory(category.id)"
          >
            {{ category.name }}
          </button>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-muted-foreground">
          <span class="flex items-center gap-1.5">
            <ShieldCheck class="size-3.5 text-primary" />
            Secure booking
          </span>
          <span class="flex items-center gap-1.5">
            <Compass class="size-3.5 text-primary" />
            Local guides
          </span>
          <span class="flex items-center gap-1.5">
            <Clock class="size-3.5 text-primary" />
            Flexible dates
          </span>
        </div>
      </div>

      <div class="relative min-w-0">
        <div
          v-if="loading"
          class="rounded-3xl border border-border/70 bg-card/50 p-5"
          aria-hidden="true"
        >
          <div class="flex items-center justify-between">
            <Skeleton class="h-8 w-36 bg-primary/10" />
            <Skeleton class="h-7 w-28 rounded-full bg-primary/10" />
          </div>
          <Skeleton class="mt-5 aspect-[2/1] w-full rounded-2xl bg-primary/10" />
          <Skeleton class="mt-4 h-4 w-40 bg-primary/10" />
        </div>

        <div
          v-else-if="error"
          class="flex flex-col items-start justify-center gap-3 rounded-3xl border border-border/70 bg-card p-6"
        >
          <p class="font-display text-xl">The atlas is unavailable.</p>
          <p class="text-sm text-muted-foreground">
            Check your connection and try again, or browse the full catalogue.
          </p>
          <div class="mt-2 flex gap-2">
            <Button variant="outline" size="sm" @click="fetchCountries">Try again</Button>
            <Button as-child variant="ghost" size="sm">
              <RouterLink :to="{ name: 'packages' }">
                Browse packages
                <ArrowRight class="size-4" />
              </RouterLink>
            </Button>
          </div>
        </div>

        <div
          v-else-if="!countries.length"
          class="flex flex-col items-start justify-center gap-3 rounded-3xl border border-border/70 bg-card p-6"
        >
          <p class="font-display text-xl">New destinations are being charted.</p>
          <p class="text-sm text-muted-foreground">
            The atlas is empty for now. Browse the catalogue to see every available escape.
          </p>
          <Button as-child variant="outline" size="sm" class="mt-2">
            <RouterLink :to="{ name: 'packages' }">Browse packages</RouterLink>
          </Button>
        </div>

        <Suspense v-else>
          <WorldMap :countries="countries" @select="selectCountry" />
          <template #fallback>
            <div class="rounded-3xl border border-border/70 bg-card/50 p-5" aria-hidden="true">
              <div class="flex items-center justify-between">
                <Skeleton class="h-8 w-36 bg-primary/10" />
                <Skeleton class="h-7 w-28 rounded-full bg-primary/10" />
              </div>
              <Skeleton class="mt-5 aspect-[2/1] w-full rounded-2xl bg-primary/10" />
              <Skeleton class="mt-4 h-4 w-40 bg-primary/10" />
            </div>
          </template>
        </Suspense>
      </div>
    </div>
  </section>
</template>
