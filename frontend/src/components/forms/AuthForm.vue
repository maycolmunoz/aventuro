<script setup>
import { computed, reactive, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { CalendarDays, Compass, LoaderCircle, ShieldCheck } from '@lucide/vue'
import { useAuthStore } from '@/stores/auth'
import ErrorsF from '../common/ErrorsF.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'

const props = defineProps({
  type: {
    type: String,
    required: true,
  },
})

const auth = useAuthStore()
const submitting = ref(false)

const isLogin = computed(() => props.type === 'Login')
const title = computed(() => (isLogin.value ? 'Sign in to Aventuro' : 'Create your account'))
const subtitle = computed(() =>
  isLogin.value
    ? 'Welcome back. Pick up your next adventure where you left off.'
    : 'Start exploring curated escapes and book your first trip in minutes.',
)

const user = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

async function handleSubmit() {
  if (submitting.value) return

  submitting.value = true

  try {
    await (isLogin.value ? auth.handleLogin(user) : auth.handleRegister(user))
  } finally {
    submitting.value = false
  }
}
</script>

<template>
  <section class="grid min-h-dvh lg:grid-cols-2">
    <aside
      class="relative hidden overflow-hidden border-r border-border/70 bg-card p-10 lg:flex lg:flex-col lg:justify-between"
    >
      <div
        class="pointer-events-none absolute inset-0 bg-[radial-gradient(600px_400px_at_80%_0%,rgba(216,162,90,0.16),transparent_70%)]"
      />
      <Compass class="pointer-events-none absolute -right-24 -top-24 size-96 text-primary/5" />

      <RouterLink to="/" class="relative flex items-center gap-2.5">
        <span
          class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-[0_0_24px_-8px_var(--primary)]"
        >
          <Compass class="size-5" />
        </span>
        <span class="text-lg font-bold tracking-tight">Aventuro</span>
      </RouterLink>

      <div class="relative max-w-md">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">Travel, simplified</p>
        <p class="mt-4 font-display text-3xl font-semibold leading-tight tracking-tight">
          Your next adventure starts with a single search.
        </p>
        <ul class="mt-8 space-y-4 text-sm text-muted-foreground">
          <li class="flex items-start gap-3">
            <Compass class="mt-0.5 size-4 shrink-0 text-primary" />
            Curated escapes in extraordinary destinations.
          </li>
          <li class="flex items-start gap-3">
            <ShieldCheck class="mt-0.5 size-4 shrink-0 text-primary" />
            Secure booking with no hidden fees.
          </li>
          <li class="flex items-start gap-3">
            <CalendarDays class="mt-0.5 size-4 shrink-0 text-primary" />
            Flexible dates and a booking history in one place.
          </li>
        </ul>
      </div>

      <p class="relative text-xs text-muted-foreground">© Aventuro. Curated escapes worldwide.</p>
    </aside>

    <main class="flex min-h-dvh items-center justify-center px-4 py-10 sm:px-6">
      <div class="w-full max-w-md">
        <RouterLink to="/" class="mb-8 inline-flex items-center gap-2.5 lg:hidden">
          <span
            class="flex size-9 items-center justify-center rounded-xl bg-primary text-primary-foreground"
          >
            <Compass class="size-5" />
          </span>
          <span class="text-lg font-bold tracking-tight">Aventuro</span>
        </RouterLink>

        <div class="rounded-2xl border border-border/70 bg-card p-6 sm:p-8">
          <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
            {{ isLogin ? 'Welcome back' : 'Get started' }}
          </p>
          <h1 class="mt-1 text-2xl font-extrabold tracking-tight">{{ title }}</h1>
          <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ subtitle }}</p>

          <ErrorsF :errors="auth.errors" class="mt-5" />

          <form class="mt-6 space-y-4" @submit.prevent="handleSubmit">
            <div v-if="!isLogin" class="space-y-2">
              <Label for="auth-name">Name</Label>
              <Input
                id="auth-name"
                v-model="user.name"
                autocomplete="name"
                placeholder="Your name"
                required
              />
            </div>

            <div class="space-y-2">
              <Label for="auth-email">Email</Label>
              <Input
                id="auth-email"
                v-model="user.email"
                type="email"
                autocomplete="email"
                placeholder="you@example.com"
                required
              />
            </div>

            <div class="space-y-2">
              <Label for="auth-password">Password</Label>
              <Input
                id="auth-password"
                v-model="user.password"
                type="password"
                :autocomplete="isLogin ? 'current-password' : 'new-password'"
                placeholder="Your password"
                required
              />
            </div>

            <div v-if="!isLogin" class="space-y-2">
              <Label for="auth-password-confirmation">Confirm password</Label>
              <Input
                id="auth-password-confirmation"
                v-model="user.password_confirmation"
                type="password"
                autocomplete="new-password"
                placeholder="Repeat your password"
                required
              />
            </div>

            <Button type="submit" size="lg" class="mt-2 w-full" :disabled="submitting">
              <LoaderCircle v-if="submitting" class="animate-spin" />
              {{ submitting ? 'Please wait...' : isLogin ? 'Sign in' : 'Create account' }}
            </Button>
          </form>

          <p class="mt-6 text-center text-sm text-muted-foreground">
            <template v-if="isLogin">
              New to Aventuro?
              <RouterLink
                :to="{ name: 'register' }"
                class="font-medium text-primary underline-offset-4 hover:underline"
              >
                Create an account
              </RouterLink>
            </template>
            <template v-else>
              Already have an account?
              <RouterLink
                :to="{ name: 'login' }"
                class="font-medium text-primary underline-offset-4 hover:underline"
              >
                Sign in
              </RouterLink>
            </template>
          </p>
        </div>

        <p class="mt-6 text-center text-xs text-muted-foreground">
          <RouterLink to="/" class="transition-colors hover:text-foreground">
            ← Back to home
          </RouterLink>
        </p>
      </div>
    </main>
  </section>
</template>
