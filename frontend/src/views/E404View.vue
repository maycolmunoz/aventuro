<script setup>
import { RouterLink } from 'vue-router'
import { Compass } from '@lucide/vue'
import { Button } from '@/components/ui/button'
</script>

<template>
  <section class="flex min-h-[calc(100dvh-4rem)] items-center justify-center px-4 py-16">
    <div class="max-w-md text-center">
      <Compass class="mx-auto mb-4 size-8 text-primary" />
      <p class="eyebrow justify-center">Off the map</p>
      <p class="mt-2 font-display text-7xl font-semibold tracking-tight text-primary">404</p>
      <h1 class="mt-2 font-display text-2xl font-semibold tracking-tight">This trail ends here.</h1>
      <p class="mt-2 text-sm leading-relaxed text-muted-foreground">
        The page you're looking for doesn't exist or has moved. Let's get you back to the adventure.
      </p>
      <div class="mt-6 flex flex-wrap justify-center gap-3">
        <Button as-child>
          <RouterLink to="/">Back home</RouterLink>
        </Button>
        <Button as-child variant="outline">
          <RouterLink :to="{ name: 'packages' }">Browse packages</RouterLink>
        </Button>
      </div>
    </div>
  </section>
</template>
