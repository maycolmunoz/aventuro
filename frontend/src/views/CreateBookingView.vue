<script setup>
import { computed, reactive, ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { LoaderCircle, ShieldCheck } from '@lucide/vue'
import client from '@/utils/client'
import { useToast } from 'vue-toastification'
import { formatPrice } from '@/lib/format'
import ErrorsF from '@/components/common/ErrorsF.vue'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import { Skeleton } from '@/components/ui/skeleton'

const toast = useToast()
const route = useRoute()
const router = useRouter()

const pack = ref(null)
const loading = ref(true)
const submitting = ref(false)
const today = new Date().toISOString().slice(0, 10)

const booking = reactive({
  phone: '',
  address: '',
  travel_date: '',
  quantity: 1,
  errors: [],
})

const travelers = computed(() => {
  const quantity = Number(booking.quantity)
  if (!Number.isFinite(quantity)) return 1
  return Math.min(20, Math.max(1, Math.round(quantity)))
})

const total = computed(() => (pack.value?.priced || pack.value?.price || 0) * travelers.value)

async function fetchPackage() {
  loading.value = true

  try {
    const response = await client.get(`/api/v1/packages/${route.params.slug}`)
    pack.value = response.data.package
  } catch (requestError) {
    if (requestError.response?.status === 404) {
      router.push({ name: 'NotFound' })
      return
    }

    toast.error('We could not load this package.')
    pack.value = null
  } finally {
    loading.value = false
  }
}

async function handleSubmit() {
  if (!pack.value || submitting.value) return

  booking.errors = []
  submitting.value = true

  try {
    await client.post('/api/v1/bookings', {
      package_id: pack.value.id,
      phone: booking.phone,
      address: booking.address,
      travel_date: booking.travel_date,
      quantity: travelers.value,
    })

    toast.success('Booking created')
    router.push('/bookings')
  } catch (requestError) {
    if (requestError.response?.status === 422) {
      booking.errors = requestError.response.data.errors
    } else {
      toast.error('We could not create your booking. Try again.')
    }
  } finally {
    submitting.value = false
  }
}

watch(() => route.params.slug, fetchPackage, { immediate: true })
</script>

<template>
  <section class="mx-auto max-w-6xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <div>
      <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Booking</p>
      <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl">
        Complete your trip
      </h1>
      <p class="mt-2 max-w-xl text-sm text-muted-foreground">
        Add your contact details and travel date. You can review the total before confirming.
      </p>
    </div>

    <div v-if="loading" class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
      <Skeleton class="h-96 rounded-2xl bg-primary/10" />
      <Skeleton class="h-80 rounded-2xl bg-primary/10" />
    </div>

    <div
      v-else-if="!pack"
      class="mt-8 rounded-2xl border border-border/70 bg-card px-6 py-16 text-center"
    >
      <p class="text-sm font-semibold">This package is not available.</p>
      <p class="mt-1 text-sm text-muted-foreground">Go back to the catalogue and pick another escape.</p>
      <Button as-child variant="outline" size="sm" class="mt-4">
        <RouterLink :to="{ name: 'packages' }">Browse packages</RouterLink>
      </Button>
    </div>

    <div v-else class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px] lg:items-start">
      <div class="rounded-2xl border border-border/70 bg-card p-6">
        <ErrorsF :errors="booking.errors" />

        <form class="space-y-5" @submit.prevent="handleSubmit">
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-2">
              <Label for="booking-phone">Phone</Label>
              <Input
                id="booking-phone"
                v-model="booking.phone"
                type="tel"
                autocomplete="tel"
                placeholder="Your phone number"
                required
              />
            </div>

            <div class="space-y-2">
              <Label for="booking-address">Address</Label>
              <Input
                id="booking-address"
                v-model="booking.address"
                autocomplete="street-address"
                placeholder="Your address"
                required
              />
            </div>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-2">
              <Label for="booking-date">Travel date</Label>
              <Input
                id="booking-date"
                v-model="booking.travel_date"
                type="date"
                :min="today"
                required
              />
            </div>

            <div class="space-y-2">
              <Label for="booking-travelers">Travelers</Label>
              <Input
                id="booking-travelers"
                v-model="booking.quantity"
                type="number"
                min="1"
                max="20"
                required
              />
              <p class="text-xs text-muted-foreground">Up to 20 travelers per booking.</p>
            </div>
          </div>

          <div class="rounded-xl border border-border/70 bg-background/40 p-4">
            <div class="flex items-center justify-between text-sm text-muted-foreground">
              <span>Travelers</span>
              <span>{{ travelers }}</span>
            </div>
            <div class="mt-2 flex items-center justify-between text-sm font-semibold">
              <span>Total</span>
              <span class="text-lg font-extrabold text-primary">{{ formatPrice(total) }}</span>
            </div>
          </div>

          <Button type="submit" size="lg" class="w-full" :disabled="submitting">
            <LoaderCircle v-if="submitting" class="animate-spin" />
            {{ submitting ? 'Creating booking...' : 'Confirm booking' }}
          </Button>
        </form>
      </div>

      <aside class="lg:sticky lg:top-24">
        <div class="overflow-hidden rounded-2xl border border-border/70 bg-card">
          <img
            :src="pack.image"
            :alt="pack.title"
            class="aspect-[16/9] w-full object-cover"
          />
          <div class="p-5">
            <Badge variant="secondary">{{ pack.category }}</Badge>
            <h2 class="mt-2 text-lg font-semibold leading-snug">{{ pack.title }}</h2>
            <p class="mt-1 text-sm text-muted-foreground">
              {{ pack.country || 'Worldwide' }} · {{ pack.duration }} days
            </p>

            <div class="my-4 h-px bg-border" />

            <div class="space-y-2 text-sm">
              <div class="flex items-center justify-between gap-4">
                <span class="text-muted-foreground">Price / traveler</span>
                <span class="font-medium">{{ formatPrice(pack.priced || pack.price) }}</span>
              </div>
              <div class="flex items-center justify-between gap-4">
                <span class="text-muted-foreground">Travelers</span>
                <span class="font-medium">{{ travelers }}</span>
              </div>
              <div class="flex items-center justify-between gap-4 border-t border-border/70 pt-3">
                <span class="font-semibold">Total</span>
                <span class="text-lg font-extrabold text-primary">{{ formatPrice(total) }}</span>
              </div>
            </div>
          </div>
        </div>

        <p class="mt-3 flex items-center justify-center gap-1.5 text-[11px] text-muted-foreground">
          <ShieldCheck class="size-3.5 text-primary" />
          Secure booking · No hidden fees
        </p>
      </aside>
    </div>
  </section>
</template>
