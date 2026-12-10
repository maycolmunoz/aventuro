<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { ArrowRight, CalendarDays, Users } from '@lucide/vue'
import { Badge } from '@/components/ui/badge'
import { formatPrice } from '@/lib/format'

const props = defineProps({
  booking: {
    type: Object,
    required: true,
  },
})

const statusVariant = computed(
  () =>
    ({
      Pending: 'warning',
      Payed: 'success',
      Cancelled: 'destructive',
    })[props.booking.status] || 'outline',
)
</script>

<template>
  <RouterLink
    :to="
      booking.package?.slug
        ? { name: 'packages.details', params: { slug: booking.package.slug } }
        : { name: 'packages' }
    "
    class="group flex h-full flex-col rounded-2xl border border-border/70 bg-card p-5 transition-all duration-300 hover:-translate-y-1 hover:border-primary/40"
  >
    <div class="flex items-start justify-between gap-3">
      <div class="min-w-0">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted-foreground">
          Booking #{{ booking.id }}
        </p>
        <h3 class="mt-1 line-clamp-2 text-lg font-semibold leading-snug transition-colors group-hover:text-primary">
          {{ booking.package?.title || 'Package' }}
        </h3>
      </div>
      <Badge :variant="statusVariant">
        {{ booking.status === 'Payed' ? 'Paid' : booking.status }}
      </Badge>
    </div>

    <div class="mt-4 space-y-2 text-sm">
      <div class="flex items-start justify-between gap-3">
        <span class="flex shrink-0 items-center gap-1.5 text-muted-foreground">
          <CalendarDays class="size-4" />
          Travel date
        </span>
        <span class="text-right text-xs font-medium">{{ booking.travel_date }}</span>
      </div>
      <div class="flex items-center justify-between gap-3">
        <span class="flex items-center gap-1.5 text-muted-foreground">
          <Users class="size-4" />
          Travelers
        </span>
        <span class="font-medium">{{ booking.quantity }}</span>
      </div>
    </div>

    <div class="mt-auto flex items-center justify-between gap-3 border-t border-border/70 pt-4">
      <span class="text-xs text-muted-foreground">Total</span>
      <div class="flex items-center gap-3">
        <span class="font-display text-lg font-semibold">{{ formatPrice(booking.total) }}</span>
        <span
          class="flex size-8 items-center justify-center rounded-full border border-border/70 text-muted-foreground transition-colors group-hover:border-primary/40 group-hover:text-primary"
        >
          <ArrowRight class="size-4" />
        </span>
      </div>
    </div>
  </RouterLink>
</template>
