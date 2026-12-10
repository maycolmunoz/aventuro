<script setup>
import { computed, onMounted, ref } from 'vue'
import { storeToRefs } from 'pinia'
import { RouterLink, useRouter } from 'vue-router'
import { Compass, MapPin, Search, ShieldCheck, Sparkles, Clock } from '@lucide/vue'
import client from '@/utils/client'
import { useFilterStore } from '@/stores/filter'
import { uniqueByName } from '@/lib/utils'
import FeaturedPackageCard from '@/components/items/FeaturedPackageCard.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Skeleton } from '@/components/ui/skeleton'

const router = useRouter()
const filters = useFilterStore()
const { categories } = storeToRefs(filters)

const packages = ref([])
const loading = ref(true)
const error = ref(false)
const query = ref('')

const popularCategories = computed(() => uniqueByName(categories.value).slice(0, 6))

async function fetchPackages() {
  loading.value = true
  error.value = false

  try {
    const response = await client.get('/api/v1/packages')
    packages.value = (response.data.list ?? []).slice(0, 4)
  } catch {
    error.value = true
    packages.value = []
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

onMounted(() => {
  fetchPackages()
  filters.getCategories().catch(() => {})
})
</script>

<template>
  <section class="relative overflow-hidden">
    <div
      class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-8 sm:px-6 lg:min-h-[calc(100dvh-4rem)] lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:gap-12 lg:px-8 lg:py-10"
    >
      <div class="relative z-10">
        <p
          class="mb-5 inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-primary"
        >
          <Sparkles class="size-3.5" />
          Curated travel
        </p>

        <h1
          class="max-w-xl text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-5xl xl:text-6xl"
        >
          Explore beyond
          <span class="text-primary">the horizon.</span>
        </h1>

        <p class="mt-4 max-w-md text-base leading-relaxed text-muted-foreground">
          Hand-picked trips to extraordinary places. Find yours, book in minutes.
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
            class="rounded-full border border-border/70 bg-white/[0.03] px-3 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:border-primary/40 hover:text-foreground"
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

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <template v-if="loading">
          <Skeleton
            v-for="index in 4"
            :key="`skeleton-${index}`"
            class="aspect-[4/3] rounded-2xl bg-primary/10"
          />
        </template>

        <div
          v-else-if="error"
          class="flex flex-col items-start justify-center gap-3 rounded-2xl border border-border/70 bg-card p-6 sm:col-span-2"
        >
          <p class="text-sm font-semibold">We couldn't load the featured escapes.</p>
          <p class="text-sm text-muted-foreground">
            Check your connection and try again, or browse the full catalogue.
          </p>
          <Button variant="outline" size="sm" @click="fetchPackages">Try again</Button>
        </div>

        <template v-else-if="packages.length">
          <FeaturedPackageCard
            v-for="pack in packages"
            :key="pack.id"
            :pack="pack"
          />
        </template>

        <p
          v-else
          class="rounded-2xl border border-border/70 bg-card p-6 text-sm text-muted-foreground sm:col-span-2"
        >
          New escapes are on the way. Browse the full catalogue to see what's available.
        </p>

        <div class="flex justify-end sm:col-span-2">
          <Button as-child variant="ghost" size="sm" class="text-sm font-medium text-foreground hover:text-primary">
            <RouterLink :to="{ name: 'packages' }">
              View all packages
              <ArrowRight class="size-4" />
            </RouterLink>
          </Button>
        </div>
      </div>
    </div>
  </section>
</template>
