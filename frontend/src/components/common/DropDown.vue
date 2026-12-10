<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import { CalendarDays, ChevronDown, LogOut, User } from '@lucide/vue'
import { useAuthStore } from '@/stores/auth'
import { Button } from '@/components/ui/button'
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import { initials } from '@/lib/utils'

const { user } = storeToRefs(useAuthStore())
const { handleLogout } = useAuthStore()

const userInitials = computed(() => initials(user.value?.name || 'Aventuro user'))
</script>

<template>
  <DropdownMenu>
    <DropdownMenuTrigger as-child>
      <Button
        variant="ghost"
        class="h-10 gap-2 rounded-full border border-border/70 pl-1.5 pr-3"
        aria-label="Open user menu"
      >
        <span
          class="flex size-7 items-center justify-center rounded-full bg-primary/15 text-xs font-bold text-primary"
        >
          {{ userInitials }}
        </span>
        <span class="hidden max-w-28 truncate text-sm font-medium md:block">
          {{ user?.name }}
        </span>
        <ChevronDown class="size-3.5 text-muted-foreground" />
      </Button>
    </DropdownMenuTrigger>

    <DropdownMenuContent align="end" class="w-56 border-border bg-popover">
      <DropdownMenuLabel class="flex flex-col gap-0.5">
        <span class="truncate">{{ user?.name }}</span>
        <span class="truncate text-xs font-normal text-muted-foreground">
          {{ user?.email }}
        </span>
      </DropdownMenuLabel>
      <DropdownMenuSeparator />
      <DropdownMenuItem as-child>
        <RouterLink :to="{ name: 'profile' }">
          <User />
          Profile
        </RouterLink>
      </DropdownMenuItem>
      <DropdownMenuItem as-child>
        <RouterLink :to="{ name: 'bookings' }">
          <CalendarDays />
          My bookings
        </RouterLink>
      </DropdownMenuItem>
      <DropdownMenuSeparator />
      <DropdownMenuItem variant="destructive" @select="handleLogout">
        <LogOut />
        Sign out
      </DropdownMenuItem>
    </DropdownMenuContent>
  </DropdownMenu>
</template>
