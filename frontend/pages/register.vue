<template>
  <div class="w-full max-w-md">
    <div class="card p-8">
      <div class="text-center mb-8">
        <NuxtLink to="/" class="inline-flex items-center space-x-2 mb-4">
          <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
            <span class="text-white font-bold">K</span>
          </div>
        </NuxtLink>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Create account</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Start learning Docker & Kubernetes</p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-6">
        <div v-if="error" class="bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 p-3 rounded-lg text-sm">
          {{ error }}
        </div>

        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
          <input id="name" v-model="form.name" type="text" required class="input" placeholder="John Doe" />
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
          <input id="email" v-model="form.email" type="email" required class="input" placeholder="you@example.com" />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
          <input id="password" v-model="form.password" type="password" required minlength="8" class="input" placeholder="••••••••" />
        </div>

        <div>
          <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm Password</label>
          <input id="password_confirmation" v-model="form.password_confirmation" type="password" required class="input" placeholder="••••••••" />
        </div>

        <button type="submit" :disabled="auth.loading" class="btn btn-primary w-full">
          <Loader2 v-if="auth.loading" class="w-4 h-4 mr-2 animate-spin" />
          Create Account
        </button>
      </form>

      <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
        Already have an account?
        <NuxtLink to="/login" class="text-primary-600 hover:text-primary-500 font-medium">Sign in</NuxtLink>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Loader2 } from 'lucide-vue-next'
import { useAuthStore } from '~/stores/auth'

definePageMeta({
  layout: 'auth',
  middleware: 'guest',
})

const auth = useAuthStore()
const error = ref('')

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const handleRegister = async () => {
  error.value = ''
  if (form.password !== form.password_confirmation) {
    error.value = 'Passwords do not match'
    return
  }
  const result = await auth.register(form.name, form.email, form.password, form.password_confirmation)
  if (result.success) {
    navigateTo('/dashboard')
  } else {
    error.value = result.error || 'Registration failed'
  }
}
</script>
