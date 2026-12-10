<script setup>
import { computed } from 'vue'
import AlertD from '../common/AlertD.vue'

const props = defineProps({
  errors: {
    type: [Array, Object],
    default: () => [],
  },
})

const messages = computed(() => {
  if (!props.errors) return []

  const values = Array.isArray(props.errors) ? props.errors : Object.values(props.errors)

  return values
    .flatMap((value) => (Array.isArray(value) ? value : [value]))
    .filter(Boolean)
    .map(String)
})
</script>

<template>
  <div v-if="messages.length > 0" class="mb-4 space-y-2">
    <AlertD v-for="(message, index) in messages" :key="index">
      {{ message }}
    </AlertD>
  </div>
</template>
