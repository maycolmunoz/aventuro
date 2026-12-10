<script setup>
import { RouterLink } from 'vue-router'
import { Badge } from '@/components/ui/badge'
import { formatPrice } from '@/lib/format'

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
    class="group relative block aspect-[4/3] overflow-hidden rounded-2xl border border-border/70 bg-card transition-all duration-300 hover:-translate-y-1 hover:border-primary/40 hover:shadow-[0_24px_60px_-30px_rgba(216,162,90,0.35)]"
  >
    <img
      :src="pack.image"
      :alt="pack.title"
      loading="lazy"
      class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
    />
    <div class="absolute inset-0 bg-gradient-to-t from-background via-background/30 to-transparent" />

    <Badge
      variant="secondary"
      class="absolute left-3 top-3 border-paper/10 bg-background/70 text-foreground backdrop-blur"
    >
      {{ pack.category }}
    </Badge>
    <Badge
      v-if="pack.priced && pack.offer?.discount"
      variant="warning"
      class="absolute right-3 top-3"
    >
      -{{ pack.offer.discount }}%
    </Badge>

    <div class="absolute inset-x-0 bottom-0 p-4">
      <p class="mb-1 text-[11px] font-medium uppercase tracking-[0.16em] text-paper/70">
        {{ pack.country || 'Worldwide' }} · {{ pack.duration }} days
      </p>
      <h3 class="line-clamp-2 text-base font-semibold leading-snug text-paper">
        {{ pack.title }}
      </h3>
      <div class="mt-2 flex items-baseline gap-2">
        <span class="font-display text-sm font-semibold text-primary">
          {{ formatPrice(pack.priced || pack.price) }}
        </span>
        <span v-if="pack.priced" class="text-xs text-paper/60 line-through">
          {{ formatPrice(pack.price) }}
        </span>
      </div>
    </div>
  </RouterLink>
</template>
