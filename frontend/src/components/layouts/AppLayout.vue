<template>
  <div class="flex min-h-dvh flex-col">
    <NavBar />
    <main class="flex-1">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import NavBar from '@/components/common/NavBar.vue'
import { RouterView } from 'vue-router'
</script>
