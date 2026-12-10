<script setup>
import { ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Search } from '@lucide/vue'
import client from '@/utils/client'
import { useFilterStore } from '@/stores/filter'
import { clampPage } from '@/lib/utils'
import FilterP from '@/components/layouts/FilterP.vue'
import PackageItem from '@/components/items/PackageItem.vue'
import PaginationC from '@/components/common/PaginationC.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'

const route = useRoute()
const router = useRouter()
const filters = useFilterStore()

const packages = ref([])
const meta = ref({})
const loading = ref(true)
const error = ref(false)

let requestId = 0

async function fetchPackages() {
  const currentRequest = ++requestId
  loading.value = true
  error.value = false

  try {
    const response = await client.get('/api/v1/packages', {
      params: {
        page: route.query.page || 1,
        q: route.query.q,
        'categoryId[eq]': route.query.categoryId,
        'countryCode[eq]': route.query.countryCode,
      },
    })

    if (currentRequest !== requestId) return

    packages.value = response.data.list ?? []
    meta.value = response.data.meta ?? {}

    const currentPage = Number(meta.value.current_page)
    const lastPage = clampPage(currentPage, meta.value.last_page)

    if (currentPage > lastPage) {
      const query = { ...route.query }
      if (lastPage <= 1) delete query.page
      else query.page = String(lastPage)
      router.replace({ name: 'packages', query })
    }
  } catch {
    if (currentRequest !== requestId) return

    error.value = true
    packages.value = []
    meta.value = {}
  } finally {
    if (currentRequest === requestId) loading.value = false
  }
}

watch(() => route.query, fetchPackages, { immediate: true })
</script>

<template>
  <FilterP :total="meta.total ?? null">
    <div v-if="loading" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <div
        v-for="index in 6"
        :key="`package-skeleton-${index}`"
        class="overflow-hidden rounded-2xl border border-border/70 bg-card"
      >
        <Skeleton class="aspect-[16/10] w-full rounded-none bg-primary/10" />
        <div class="space-y-3 p-4">
          <Skeleton class="h-3 w-28 bg-primary/10" />
          <Skeleton class="h-4 w-full bg-primary/10" />
          <Skeleton class="h-4 w-2/3 bg-primary/10" />
          <Skeleton class="h-6 w-24 bg-primary/10" />
        </div>
      </div>
    </div>

    <div
      v-else-if="error"
      class="flex flex-col items-center justify-center gap-3 rounded-2xl border border-border/70 bg-card px-6 py-16 text-center"
    >
      <p class="text-sm font-semibold">We couldn't load the packages.</p>
      <p class="max-w-sm text-sm text-muted-foreground">
        Check your connection and try again, or clear the filters and start over.
      </p>
      <div class="mt-2 flex gap-2">
        <Button variant="outline" size="sm" @click="fetchPackages">Try again</Button>
        <Button variant="ghost" size="sm" @click="filters.reset()">Clear filters</Button>
      </div>
    </div>

    <div v-else-if="packages.length" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <PackageItem v-for="pack in packages" :key="pack.id" :pack="pack" />
    </div>

    <div
      v-else
      class="flex flex-col items-center justify-center gap-3 rounded-2xl border border-border/70 bg-card px-6 py-16 text-center"
    >
      <span class="flex size-11 items-center justify-center rounded-full bg-primary/10 text-primary">
        <Search class="size-5" />
      </span>
      <p class="text-sm font-semibold">No packages match your filters.</p>
      <p class="max-w-sm text-sm text-muted-foreground">
        Try a different destination or browse every available escape.
      </p>
      <Button variant="outline" size="sm" class="mt-2" @click="filters.reset()">
        Clear filters
      </Button>
    </div>

    <PaginationC :meta="meta" />
  </FilterP>
</template>
