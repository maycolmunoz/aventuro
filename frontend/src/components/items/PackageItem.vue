<script setup>
import { RouterLink } from 'vue-router'
import { ArrowRight, Clock, MapPin } from '@lucide/vue'
import { Badge } from '@/components/ui/badge'
import { formatPrice, unitPrice } from '@/lib/format'

defineProps({
  pack: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <RouterLink
    :to="{ name: 'packages.details', params: { slug: pack.slug } }"
    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border/70 bg-card transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-[0_24px_60px_-30px_rgba(216,162,90,0.35)]"
  >
    <div class="relative aspect-[16/10] overflow-hidden bg-muted">
      <img
        :src="pack.image"
        :alt="pack.title"
        loading="lazy"
        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
      />
      <div class="absolute inset-0 bg-gradient-to-t from-card/80 via-transparent to-transparent" />

      <Badge
        variant="secondary"
        class="absolute left-3 top-3 border-paper/10 bg-background/70 text-foreground backdrop-blur"
      >
        {{ pack.category }}
      </Badge>
      <Badge
        v-if="pack.priced != null && pack.offer?.discount"
        variant="warning"
        class="absolute right-3 top-3"
      >
        -{{ pack.offer.discount }}%
      </Badge>
    </div>

    <div class="flex flex-1 flex-col gap-3 p-4">
      <div class="flex items-center gap-2 text-xs text-muted-foreground">
        <span class="flex min-w-0 items-center gap-1">
          <MapPin class="size-3.5 shrink-0" />
          <span class="truncate">{{ pack.country || 'Worldwide' }}</span>
        </span>
        <span class="size-1 shrink-0 rounded-full bg-border" />
        <span class="flex shrink-0 items-center gap-1">
          <Clock class="size-3.5" />
          {{ pack.duration }}d
        </span>
      </div>

      <h3
        class="line-clamp-2 min-h-[2.6rem] text-base font-semibold leading-snug tracking-tight transition-colors group-hover:text-primary"
      >
        {{ pack.title }}
      </h3>

      <div class="mt-auto flex items-end justify-between gap-3 pt-1">
        <div class="flex flex-col leading-none">
          <span v-if="pack.priced != null" class="text-xs text-muted-foreground line-through">
            {{ formatPrice(pack.price) }}
          </span>
          <span class="font-display text-lg font-semibold tracking-tight">
            {{ formatPrice(unitPrice(pack)) }}
          </span>
        </div>
        <span
          class="flex size-8 shrink-0 items-center justify-center rounded-full border border-border/70 text-muted-foreground transition-colors group-hover:border-primary/40 group-hover:text-primary"
        >
          <ArrowRight class="size-4" />
        </span>
      </div>
    </div>
  </RouterLink>
</template>
