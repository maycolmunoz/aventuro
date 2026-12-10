<script setup>
import { CircleAlert } from '@lucide/vue'
</script>

<template>
  <div
    class="flex items-start gap-3 rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive"
  >
    <CircleAlert class="mt-0.5 size-4 shrink-0 text-destructive" />
    <div class="min-w-0 leading-relaxed">
      <slot />
    </div>
  </div>
</template>
