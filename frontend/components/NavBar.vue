<template>
  <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" :class="scrolled ? 'bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl shadow-lg shadow-primary-500/5' : 'bg-transparent'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16">
        <!-- Logo Section -->
        <NuxtLink to="/" class="group flex items-center space-x-3 transition-transform hover:scale-105 duration-300">
          <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-br from-accent-cyan to-accent-purple rounded-2xl blur opacity-50 group-hover:opacity-75 transition-opacity"></div>
            <div class="relative w-12 h-12 bg-gradient-to-br from-accent-cyan via-primary-500 to-accent-purple rounded-2xl flex items-center justify-center shadow-lg">
              <span class="text-white font-bold text-xl">K</span>
            </div>
          </div>
          <div class="flex flex-col justify-center">
            <span class="text-xl font-bold bg-gradient-to-r from-gray-900 via-primary-700 to-accent-cyan dark:from-white dark:via-primary-300 dark:to-accent-cyan bg-clip-text text-transparent leading-tight">
              KuberLearning
            </span>
            <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">Interactive DevOps Lab</span>
          </div>
        </NuxtLink>

        <!-- Right Section -->
        <div class="flex items-center space-x-3">
          <!-- Theme Toggle -->
          <button
            @click="toggleColorMode"
            class="group relative p-3 rounded-xl bg-gray-100/50 dark:bg-gray-800/50 hover:bg-gray-200/80 dark:hover:bg-gray-700/80 transition-all duration-300 backdrop-blur-sm"
          >
            <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-accent-cyan/20 to-accent-purple/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <Sun v-if="colorMode.value === 'dark'" class="w-5 h-5 text-yellow-400 relative z-10 transition-transform group-hover:rotate-180 duration-500" />
            <Moon v-else class="w-5 h-5 text-primary-600 relative z-10 transition-transform group-hover:-rotate-12 duration-300" />
          </button>

          <!-- Auth Buttons -->
          <template v-if="auth.isAuthenticated">
            <NuxtLink 
              to="/dashboard" 
              class="group relative px-5 py-2.5 rounded-xl bg-gray-100/50 dark:bg-gray-800/50 hover:bg-gray-200/80 dark:hover:bg-gray-700/80 transition-all duration-300 backdrop-blur-sm overflow-hidden"
            >
              <span class="relative z-10 text-sm font-semibold text-gray-700 dark:text-gray-200">Dashboard</span>
              <div class="absolute inset-0 bg-gradient-to-r from-accent-cyan/10 to-accent-purple/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </NuxtLink>
            <button 
              @click="handleLogout" 
              class="group relative px-5 py-2.5 rounded-xl bg-gradient-to-r from-accent-cyan to-primary-500 hover:from-accent-cyan/90 hover:to-primary-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:shadow-primary-500/25 overflow-hidden"
            >
              <span class="relative z-10 text-sm font-semibold text-white">Logout</span>
              <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </button>
          </template>
          <template v-else>
            <NuxtLink 
              to="/login" 
              class="hidden sm:block group relative px-5 py-2.5 rounded-xl bg-gray-100/50 dark:bg-gray-800/50 hover:bg-gray-200/80 dark:hover:bg-gray-700/80 transition-all duration-300 backdrop-blur-sm overflow-hidden"
            >
              <span class="relative z-10 text-sm font-semibold text-gray-700 dark:text-gray-200">Login</span>
              <div class="absolute inset-0 bg-gradient-to-r from-accent-cyan/10 to-accent-purple/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </NuxtLink>
            <NuxtLink 
              to="/register" 
              class="group relative px-6 py-2.5 rounded-xl bg-gradient-to-r from-accent-cyan to-primary-500 hover:from-accent-cyan/90 hover:to-primary-600 transition-all duration-300 shadow-lg hover:shadow-xl hover:shadow-primary-500/25 hover:scale-105 overflow-hidden"
            >
              <span class="relative z-10 text-sm font-bold text-white">Get Started</span>
              <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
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
const scrolled = ref(false)

const toggleColorMode = () => {
  colorMode.preference = colorMode.value === 'dark' ? 'light' : 'dark'
}

const handleLogout = async () => {
  await auth.logout()
  navigateTo('/')
}

onMounted(() => {
  const handleScroll = () => {
    scrolled.value = window.scrollY > 20
  }
  window.addEventListener('scroll', handleScroll)
  onUnmounted(() => window.removeEventListener('scroll', handleScroll))
})
</script>
