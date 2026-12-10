<script setup>
import { computed, ref, watch } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { storeToRefs } from 'pinia'
import { CalendarDays, Compass, LogOut, Menu, User } from '@lucide/vue'
import { useAuthStore } from '@/stores/auth'
import { Button } from '@/components/ui/button'
import {
  Sheet,
  SheetContent,
  SheetDescription,
  SheetHeader,
  SheetTitle,
  SheetTrigger,
} from '@/components/ui/sheet'
import { initials } from '@/lib/utils'
import DropDown from './DropDown.vue'

const route = useRoute()
const { token, user } = storeToRefs(useAuthStore())
const { handleLogout } = useAuthStore()

const mobileOpen = ref(false)

const links = computed(() => [
  {
    label: 'Packages',
    to: { name: 'packages' },
    active: route.path.startsWith('/packages'),
  },
  ...(token.value
    ? [
        {
          label: 'Bookings',
          to: { name: 'bookings' },
          active: route.path.startsWith('/bookings'),
        },
      ]
    : []),
])

const userInitials = computed(() => initials(user.value?.name || 'Aventuro user'))

function closeMobile() {
  mobileOpen.value = false
}

watch(
  () => route.fullPath,
  () => closeMobile(),
)
</script>

<template>
  <header class="sticky top-0 z-40 h-16 border-b border-border/70 bg-background/80 backdrop-blur-xl">
    <div class="mx-auto flex h-full max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8">
      <RouterLink to="/" class="flex shrink-0 items-center gap-2.5" aria-label="Aventuro home">
        <span
          class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-[0_0_24px_-8px_var(--primary)]"
        >
          <Compass class="size-5" />
        </span>
        <span class="font-display text-lg font-semibold tracking-tight">Aventuro</span>
      </RouterLink>

      <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
        <RouterLink
          v-for="link in links"
          :key="link.label"
          :to="link.to"
          class="rounded-lg px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
          :class="{ 'bg-accent text-foreground': link.active }"
          :aria-current="link.active ? 'page' : undefined"
        >
          {{ link.label }}
        </RouterLink>
      </nav>

      <div class="ml-auto flex items-center gap-2">
        <template v-if="!token">
          <Button as-child variant="ghost" size="sm" class="hidden sm:inline-flex">
            <RouterLink :to="{ name: 'login' }">Sign in</RouterLink>
          </Button>
          <Button as-child size="sm" class="hidden sm:inline-flex">
            <RouterLink :to="{ name: 'register' }">Create account</RouterLink>
          </Button>
        </template>

        <div v-else class="hidden sm:block">
          <DropDown />
        </div>

        <Sheet v-model:open="mobileOpen">
          <SheetTrigger as-child>
            <Button variant="ghost" size="icon" class="lg:hidden" aria-label="Open menu">
              <Menu />
            </Button>
          </SheetTrigger>

          <SheetContent side="right" class="w-80 border-border bg-background p-0">
            <SheetHeader class="border-b border-border/70 px-5 py-4 text-left">
              <SheetTitle class="flex items-center gap-2.5">
                <span
                  class="flex size-8 items-center justify-center rounded-lg bg-primary text-primary-foreground"
                >
                  <Compass class="size-4" />
                </span>
                Aventuro
              </SheetTitle>
              <SheetDescription class="sr-only">Main navigation</SheetDescription>
            </SheetHeader>

            <nav class="flex flex-col gap-1 px-3 py-4" aria-label="Mobile">
              <RouterLink
                to="/"
                class="rounded-lg px-3 py-2.5 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-foreground"
                :class="{ 'bg-accent text-foreground': route.path === '/' }"
                :aria-current="route.path === '/' ? 'page' : undefined"
                @click="closeMobile"
              >
                Home
              </RouterLink>
              <RouterLink
                v-for="link in links"
                :key="link.label"
                :to="link.to"
                class="rounded-lg px-3 py-2.5 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-foreground"
                :class="{ 'bg-accent text-foreground': link.active }"
                :aria-current="link.active ? 'page' : undefined"
                @click="closeMobile"
              >
                {{ link.label }}
              </RouterLink>
            </nav>

            <div class="mt-auto border-t border-border/70 p-4">
              <template v-if="!token">
                <Button as-child variant="outline" class="mb-2 w-full">
                  <RouterLink :to="{ name: 'login' }" @click="closeMobile">Sign in</RouterLink>
                </Button>
                <Button as-child class="w-full">
                  <RouterLink :to="{ name: 'register' }" @click="closeMobile">
                    Create account
                  </RouterLink>
                </Button>
              </template>

              <template v-else>
                <div class="mb-3 flex items-center gap-3">
                  <span
                    class="flex size-9 items-center justify-center rounded-full bg-primary/15 text-xs font-bold text-primary"
                  >
                    {{ userInitials }}
                  </span>
                  <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ user?.name }}</p>
                    <p class="truncate text-xs text-muted-foreground">{{ user?.email }}</p>
                  </div>
                </div>
                <Button as-child variant="ghost" class="w-full justify-start">
                  <RouterLink :to="{ name: 'profile' }" @click="closeMobile">
                    <User />
                    Profile
                  </RouterLink>
                </Button>
                <Button as-child variant="ghost" class="w-full justify-start">
                  <RouterLink :to="{ name: 'bookings' }" @click="closeMobile">
                    <CalendarDays />
                    My bookings
                  </RouterLink>
                </Button>
                <Button variant="destructive" class="mt-2 w-full justify-start" @click="handleLogout">
                  <LogOut />
                  Sign out
                </Button>
              </template>
            </div>
          </SheetContent>
        </Sheet>
      </div>
    </div>
  </header>
</template>
