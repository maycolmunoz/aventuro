<script setup>
import { onMounted, reactive, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { storeToRefs } from 'pinia'
import { LoaderCircle } from '@lucide/vue'
import { useAuthStore } from '@/stores/auth'
import { initials } from '@/lib/utils'
import ErrorsF from '../common/ErrorsF.vue'
import AlertD from '../common/AlertD.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

const auth = useAuthStore()
const { user, errors } = storeToRefs(auth)
const { getUser, updateUser } = auth

const saving = ref(false)
const loadError = ref(false)
const form = reactive({
  name: '',
  email: '',
  phone: '',
  address: '',
})

function syncForm() {
  form.name = user.value?.name ?? ''
  form.email = user.value?.email ?? ''
  form.phone = user.value?.phone ?? ''
  form.address = user.value?.address ?? ''
}

async function save() {
  if (saving.value) return

  user.value = { ...(user.value || {}), ...form }
  saving.value = true

  try {
    await updateUser()
  } finally {
    saving.value = false
  }
}

onMounted(async () => {
  try {
    await getUser()
  } catch {
    loadError.value = true
  } finally {
    syncForm()
  }
})
</script>

<template>
  <section class="mx-auto max-w-4xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Account</p>
    <h1 class="mt-1 text-3xl font-extrabold tracking-tight sm:text-4xl">Your profile</h1>
    <p class="mt-2 text-sm text-muted-foreground">
      Manage your personal details and contact information.
    </p>

    <div class="mt-8 overflow-hidden rounded-2xl border border-border/70 bg-card">
      <div class="flex flex-col gap-4 border-b border-border/70 p-6 sm:flex-row sm:items-center">
        <span
          class="flex size-14 items-center justify-center rounded-full bg-primary/15 text-lg font-bold text-primary"
        >
          {{ initials(user?.name) }}
        </span>
        <div class="min-w-0">
          <p class="truncate text-base font-semibold">{{ user?.name || 'Your account' }}</p>
          <p class="truncate text-sm text-muted-foreground">{{ user?.email }}</p>
        </div>
        <Button as-child variant="outline" size="sm" class="sm:ml-auto">
          <RouterLink :to="{ name: 'bookings' }">My bookings</RouterLink>
        </Button>
      </div>

      <div class="p-6">
        <AlertD v-if="loadError" class="mb-4">
          We couldn't load your profile. Refresh the page to try again.
        </AlertD>
        <ErrorsF :errors="errors" />

        <form class="space-y-8" @submit.prevent="save">
          <section>
            <h2 class="text-sm font-semibold">Personal details</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
              <div class="space-y-2">
                <Label for="profile-name">Name</Label>
                <Input id="profile-name" v-model="form.name" autocomplete="name" placeholder="Your name" />
              </div>
              <div class="space-y-2">
                <Label for="profile-email">Email</Label>
                <Input
                  id="profile-email"
                  v-model="form.email"
                  type="email"
                  autocomplete="email"
                  placeholder="you@example.com"
                />
              </div>
            </div>
          </section>

          <section>
            <h2 class="text-sm font-semibold">Contact</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
              <div class="space-y-2">
                <Label for="profile-phone">Phone</Label>
                <Input
                  id="profile-phone"
                  v-model="form.phone"
                  type="tel"
                  autocomplete="tel"
                  placeholder="Your phone number"
                />
              </div>
              <div class="space-y-2">
                <Label for="profile-address">Address</Label>
                <Input
                  id="profile-address"
                  v-model="form.address"
                  autocomplete="street-address"
                  placeholder="Your address"
                />
              </div>
            </div>
          </section>

          <div class="flex justify-end">
            <Button type="submit" :disabled="saving">
              <LoaderCircle v-if="saving" class="animate-spin" />
              {{ saving ? 'Saving...' : 'Save changes' }}
            </Button>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>
