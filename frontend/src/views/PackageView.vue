<script setup>
import { ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { storeToRefs } from 'pinia'
import { ArrowLeft, CalendarDays, Check, Clock, MapPin, ShieldCheck } from '@lucide/vue'
import client from '@/utils/client'
import { useAuthStore } from '@/stores/auth'
import { formatPrice, unitPrice } from '@/lib/format'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Skeleton } from '@/components/ui/skeleton'

const route = useRoute()
const router = useRouter()
const { token } = storeToRefs(useAuthStore())

const pack = ref(null)
const loading = ref(true)
const error = ref(false)

async function fetchPackage() {
  loading.value = true
  error.value = false

  try {
    const response = await client.get(`/api/v1/packages/${route.params.slug}`)
    pack.value = response.data.package
  } catch (requestError) {
    if (requestError.response?.status === 404) {
      router.push('/404')
      return
    }

    error.value = true
    pack.value = null
  } finally {
    loading.value = false
  }
}

watch(() => route.params.slug, fetchPackage, { immediate: true })
</script>

<template>
  <section class="mx-auto max-w-7xl px-4 pb-16 pt-6 sm:px-6 lg:px-8">
    <RouterLink
      :to="{ name: 'packages' }"
      class="inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
    >
      <ArrowLeft class="size-4" />
      Back to packages
    </RouterLink>

    <div v-if="loading" class="mt-6 grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
      <div class="space-y-5">
        <Skeleton class="aspect-[16/10] w-full rounded-2xl bg-primary/10" />
        <Skeleton class="h-4 w-24 bg-primary/10" />
        <Skeleton class="h-9 w-3/4 bg-primary/10" />
        <Skeleton class="h-4 w-full bg-primary/10" />
        <Skeleton class="h-4 w-2/3 bg-primary/10" />
      </div>
      <Skeleton class="h-80 w-full rounded-2xl bg-primary/10" />
    </div>

    <div
      v-else-if="error"
      class="mt-10 flex flex-col items-center gap-3 rounded-2xl border border-border/70 bg-card px-6 py-16 text-center"
    >
      <p class="text-sm font-semibold">We couldn't load this package.</p>
      <p class="max-w-sm text-sm text-muted-foreground">
        Check your connection and try again, or head back to the catalogue.
      </p>
      <Button variant="outline" size="sm" @click="fetchPackage">Try again</Button>
    </div>

    <div
      v-else-if="pack"
      class="mt-6 grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-start"
    >
      <div>
        <div class="overflow-hidden rounded-2xl border border-border/70 bg-card">
          <img
            :src="pack.image"
            :alt="pack.title"
            class="aspect-[16/10] w-full object-cover"
          />
        </div>

        <div class="mt-6">
          <Badge variant="secondary">{{ pack.category }}</Badge>
          <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight sm:text-4xl">
            {{ pack.title }}
          </h1>
          <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground">
            {{ pack.description }}
          </p>

          <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-muted-foreground">
            <span class="flex items-center gap-1.5">
              <MapPin class="size-4 text-primary" />
              {{ pack.country || 'Worldwide' }}
            </span>
            <span class="flex items-center gap-1.5">
              <Clock class="size-4 text-primary" />
              {{ pack.duration }} days
            </span>
            <span class="flex items-center gap-1.5">
              <CalendarDays class="size-4 text-primary" />
              Flexible dates
            </span>
          </div>

          <div v-if="pack.items?.length" class="mt-8">
            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted-foreground">
              What's included
            </h2>
            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
              <li
                v-for="item in pack.items"
                :key="item.id"
                class="flex items-start gap-2 text-sm"
              >
                <Check class="mt-0.5 size-4 shrink-0 text-primary" />
                <span>{{ item.name }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <aside class="lg:sticky lg:top-24">
        <div class="rounded-2xl border border-border/70 bg-card p-6">
          <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted-foreground">
            From
          </p>
          <div class="mt-1 flex flex-wrap items-baseline gap-2">
            <span class="font-display text-3xl font-semibold tracking-tight">
              {{ formatPrice(unitPrice(pack)) }}
            </span>
            <span class="text-sm text-muted-foreground">/ traveler</span>
            <Badge v-if="pack.priced != null && pack.offer?.discount" variant="warning">
              -{{ pack.offer.discount }}%
            </Badge>
          </div>
          <p v-if="pack.priced != null" class="mt-1 text-sm text-muted-foreground">
            <span class="line-through">{{ formatPrice(pack.price) }}</span>
            before the offer
          </p>

          <div class="my-5 border-t border-dashed border-border" />

          <div class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4">
              <span class="text-muted-foreground">Destination</span>
              <span class="text-right font-medium">{{ pack.country || 'Worldwide' }}</span>
            </div>
            <div class="flex items-center justify-between gap-4">
              <span class="text-muted-foreground">Duration</span>
              <span class="font-medium">{{ pack.duration }} days</span>
            </div>
            <div class="flex items-center justify-between gap-4">
              <span class="text-muted-foreground">Category</span>
              <span class="text-right font-medium">{{ pack.category }}</span>
            </div>
          </div>

          <Button v-if="token" as-child size="lg" class="mt-6 w-full">
            <RouterLink
              :to="{ name: 'bookings.create', params: { slug: pack.slug } }"
            >
              Reserve now
            </RouterLink>
          </Button>
          <Button v-else as-child size="lg" class="mt-6 w-full">
            <RouterLink :to="{ name: 'login' }">Sign in to reserve</RouterLink>
          </Button>

          <p class="mt-3 flex items-center justify-center gap-1.5 text-[11px] text-muted-foreground">
            <ShieldCheck class="size-3.5 text-primary" />
            Secure booking · No hidden fees
          </p>
        </div>
      </aside>
    </div>
  </section>
</template>
