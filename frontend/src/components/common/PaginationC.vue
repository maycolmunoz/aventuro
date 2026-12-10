<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ChevronLeft, ChevronRight } from '@lucide/vue'
import { Button } from '@/components/ui/button'
import { clampPage } from '@/lib/utils'

const props = defineProps({
  meta: {
    type: Object,
    default: () => ({}),
  },
})

const route = useRoute()
const router = useRouter()

const lastPage = computed(() => Math.max(1, Number(props.meta?.last_page) || 1))
const currentPage = computed(() => clampPage(props.meta?.current_page, lastPage.value))
const canGoBack = computed(() => currentPage.value > 1)
const canGoForward = computed(() => currentPage.value < lastPage.value)

function goTo(page) {
  const next = clampPage(page, lastPage.value)
  const query = { ...route.query }

  if (next <= 1) {
    delete query.page
  } else {
    query.page = String(next)
  }

  router.push({ name: route.name, query })
}
</script>

<template>
  <nav
    v-if="lastPage > 1"
    class="mt-10 flex items-center justify-center gap-3"
    aria-label="Pagination"
  >
    <Button variant="outline" size="sm" :disabled="!canGoBack" @click="goTo(currentPage - 1)">
      <ChevronLeft />
      Previous
    </Button>

    <span class="px-2 text-sm text-muted-foreground">
      Page {{ currentPage }} of {{ lastPage }}
    </span>

    <Button variant="outline" size="sm" :disabled="!canGoForward" @click="goTo(currentPage + 1)">
      Next
      <ChevronRight />
    </Button>
  </nav>
</template>
