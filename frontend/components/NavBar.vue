<template>
  <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <NuxtLink to="/" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
              <span class="text-white font-bold text-sm">K</span>
            </div>
            <span class="text-xl font-bold text-gray-900 dark:text-white">KuberLearning</span>
          </NuxtLink>
        </div>

        <div class="flex items-center space-x-4">
          <button
            @click="toggleColorMode"
            class="p-2 rounded-lg text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
          >
            <Sun v-if="colorMode.value === 'dark'" class="w-5 h-5" />
            <Moon v-else class="w-5 h-5" />
          </button>

          <template v-if="auth.isAuthenticated">
            <NuxtLink to="/dashboard" class="btn btn-secondary text-sm">
              Dashboard
            </NuxtLink>
            <button @click="handleLogout" class="btn btn-primary text-sm">
              Logout
            </button>
          </template>
          <template v-else>
            <NuxtLink to="/login" class="btn btn-secondary text-sm">
              Login
            </NuxtLink>
            <NuxtLink to="/register" class="btn btn-primary text-sm">
              Get Started
            </NuxtLink>
          </template>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup lang="ts">
import { Sun, Moon } from 'lucide-vue-next'
import { useAuthStore } from '~/stores/auth'

const colorMode = useColorMode()
const auth = useAuthStore()

const toggleColorMode = () => {
  colorMode.preference = colorMode.value === 'dark' ? 'light' : 'dark'
}

const handleLogout = async () => {
  await auth.logout()
  navigateTo('/')
}
</script>
