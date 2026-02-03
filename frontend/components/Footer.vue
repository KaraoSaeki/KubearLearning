<template>
  <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div>
          <div class="flex items-center space-x-2 mb-4">
            <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
              <span class="text-white font-bold text-sm">K</span>
            </div>
            <span class="text-lg font-bold text-gray-900 dark:text-white">KuberLearning</span>
          </div>
          <p class="text-sm text-gray-600 dark:text-gray-400">
            Learn Docker and Kubernetes through interactive simulations.
          </p>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Quick Links</h3>
          <ul class="space-y-2">
            <li>
              <NuxtLink to="/" class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400">
                Home
              </NuxtLink>
            </li>
            <li>
              <NuxtLink to="/legal" class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400">
                Legal Notice
              </NuxtLink>
            </li>
            <li>
              <NuxtLink to="/terms" class="text-sm text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400">
                Terms of Use
              </NuxtLink>
            </li>
          </ul>
        </div>

        <div>
          <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4">Technologies</h3>
          <div class="flex flex-wrap gap-2">
            <span class="px-2 py-1 text-xs bg-docker-light/10 text-docker-light rounded">Docker</span>
            <span class="px-2 py-1 text-xs bg-kubernetes-light/10 text-kubernetes-light rounded">Kubernetes</span>
            <span class="px-2 py-1 text-xs bg-green-500/10 text-green-500 rounded">Vue.js</span>
            <span class="px-2 py-1 text-xs bg-red-500/10 text-red-500 rounded">Laravel</span>
          </div>
        </div>
      </div>

      <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
          &copy; {{ new Date().getFullYear() }} KuberLearning. Educational simulation platform.
        </p>
      </div>
    </div>
  </footer>
</template>
