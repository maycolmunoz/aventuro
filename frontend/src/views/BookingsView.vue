<script setup>
import { ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { Compass } from '@lucide/vue'
import client from '@/utils/client'
import { clampPage } from '@/lib/utils'
import BookingItem from '@/components/items/BookingItem.vue'
import PaginationC from '@/components/common/PaginationC.vue'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'

const route = useRoute()
const router = useRouter()

const bookings = ref([])
const meta = ref({})
const loading = ref(true)
const error = ref(false)

let requestId = 0

async function fetchBookings() {
  const currentRequest = ++requestId
  loading.value = true
  error.value = false

  try {
    const response = await client.get('/api/v1/bookings', {
      params: { page: route.query.page || 1 },
    })

    if (currentRequest !== requestId) return

    bookings.value = response.data.list ?? []
    meta.value = response.data.meta ?? {}

    const currentPage = Number(meta.value.current_page)
    const lastPage = clampPage(currentPage, meta.value.last_page)

    if (currentPage > lastPage) {
      const query = { ...route.query }
      if (lastPage <= 1) delete query.page
      else query.page = String(lastPage)
      router.replace({ name: 'bookings', query })
    }
  } catch {
    if (currentRequest !== requestId) return

    error.value = true
    bookings.value = []
    meta.value = {}
  } finally {
    if (currentRequest === requestId) loading.value = false
  }
}

watch(() => route.query.page, fetchBookings, { immediate: true })
</script>

<template>
  <section class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
      <div>
        <p class="eyebrow">Your trips</p>
        <h1 class="mt-1 font-display text-3xl font-semibold tracking-tight sm:text-4xl">My bookings</h1>
        <p class="mt-2 text-sm text-muted-foreground">
          <template v-if="meta.total !== undefined">
            <span class="font-semibold text-foreground">{{ meta.total }}</span>
            {{ meta.total === 1 ? 'booking' : 'bookings' }} on your account.
          </template>
          <template v-else> Every escape you've reserved, in one place. </template>
        </p>
      </div>

      <Button as-child variant="outline" size="sm">
        <RouterLink :to="{ name: 'packages' }">Browse packages</RouterLink>
      </Button>
    </div>

    <div v-if="loading" class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <div
        v-for="index in 3"
        :key="`booking-skeleton-${index}`"
        class="rounded-2xl border border-border/70 bg-card p-5"
      >
        <Skeleton class="h-3 w-24 bg-primary/10" />
        <Skeleton class="mt-3 h-5 w-3/4 bg-primary/10" />
        <Skeleton class="mt-4 h-4 w-full bg-primary/10" />
        <Skeleton class="mt-2 h-4 w-2/3 bg-primary/10" />
        <Skeleton class="mt-6 h-7 w-24 bg-primary/10" />
      </div>
    </div>

    <div
      v-else-if="error"
      class="mt-8 flex flex-col items-center gap-3 rounded-2xl border border-border/70 bg-card px-6 py-16 text-center"
    >
      <p class="text-sm font-semibold">We couldn't load your bookings.</p>
      <p class="max-w-sm text-sm text-muted-foreground">
        Check your connection and try again in a moment.
      </p>
      <Button variant="outline" size="sm" @click="fetchBookings">Try again</Button>
    </div>

    <div v-else-if="bookings.length" class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      <BookingItem v-for="booking in bookings" :key="booking.id" :booking="booking" />
    </div>

    <div
      v-else
      class="mt-8 flex flex-col items-center justify-center gap-3 rounded-2xl border border-border/70 bg-card px-6 py-16 text-center"
    >
      <span class="flex size-11 items-center justify-center rounded-full bg-primary/10 text-primary">
        <Compass class="size-5" />
      </span>
      <p class="text-sm font-semibold">No bookings yet.</p>
      <p class="max-w-sm text-sm text-muted-foreground">
        Your next adventure is one click away. Explore the catalogue and reserve your escape.
      </p>
      <Button as-child size="sm" class="mt-2">
        <RouterLink :to="{ name: 'packages' }">Browse packages</RouterLink>
      </Button>
    </div>

    <PaginationC :meta="meta" />
  </section>
</template>
