<template>
  <div>
    <!-- Hero Section -->
    <section class="relative overflow-hidden py-20 lg:py-32">
      <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-primary-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900"></div>
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
          <h1 class="text-4xl md:text-6xl font-bold text-gray-900 dark:text-white mb-6">
            Learn <span class="text-docker-light">Docker</span> & 
            <span class="text-kubernetes-light">Kubernetes</span>
          </h1>
          <p class="text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-3xl mx-auto">
            Master container orchestration through interactive simulations. 
            No installations required - practice DevOps concepts safely in your browser.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <NuxtLink to="/register" class="btn btn-primary text-lg px-8 py-3">
              Start Learning Free
            </NuxtLink>
            <NuxtLink to="/login" class="btn btn-secondary text-lg px-8 py-3">
              Sign In
            </NuxtLink>
          </div>
        </div>

        <!-- Terminal Preview -->
        <div class="mt-16 max-w-4xl mx-auto">
          <div class="card overflow-hidden">
            <div class="bg-gray-800 px-4 py-2 flex items-center space-x-2">
              <div class="w-3 h-3 rounded-full bg-red-500"></div>
              <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
              <div class="w-3 h-3 rounded-full bg-green-500"></div>
              <span class="ml-4 text-gray-400 text-sm font-mono">Terminal</span>
            </div>
            <div class="bg-gray-900 p-4 font-mono text-sm text-green-400">
              <p>$ docker run -d nginx</p>
              <p class="text-gray-400">abc123def456...</p>
              <p class="mt-2">$ kubectl create deployment web --image=nginx</p>
              <p class="text-gray-400">deployment.apps/web created</p>
              <p class="mt-2">$ kubectl get pods</p>
              <p class="text-gray-400">NAME                   READY   STATUS    RESTARTS   AGE</p>
              <p class="text-gray-400">web-6d8c9f4b5-x7k2p   1/1     Running   0          5s</p>
              <p class="mt-2 animate-pulse">$ <span class="border-r-2 border-green-400"></span></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white dark:bg-gray-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
            Why KuberLearning?
          </h2>
          <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            A safe, realistic environment to practice container orchestration without the complexity of real infrastructure.
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <div class="card p-6">
            <div class="w-12 h-12 bg-docker-light/10 rounded-lg flex items-center justify-center mb-4">
              <Box class="w-6 h-6 text-docker-light" />
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Docker Simulation</h3>
            <p class="text-gray-600 dark:text-gray-400">
              Practice docker run, ps, logs, stop, and rm commands with realistic container behavior.
            </p>
          </div>

          <div class="card p-6">
            <div class="w-12 h-12 bg-kubernetes-light/10 rounded-lg flex items-center justify-center mb-4">
              <Server class="w-6 h-6 text-kubernetes-light" />
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Kubernetes Cluster</h3>
            <p class="text-gray-600 dark:text-gray-400">
              Create deployments, scale pods, apply YAML manifests, and observe realistic cluster states.
            </p>
          </div>

          <div class="card p-6">
            <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center mb-4">
              <Save class="w-6 h-6 text-green-500" />
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Save & Restore</h3>
            <p class="text-gray-600 dark:text-gray-400">
              Save your architectures, reload previous states, and experiment without fear of losing progress.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary-600 to-primary-700">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">
          Ready to Master Container Orchestration?
        </h2>
        <p class="text-primary-100 mb-8">
          Join thousands of developers learning Docker and Kubernetes the hands-on way.
        </p>
        <NuxtLink to="/register" class="btn bg-white text-primary-600 hover:bg-gray-100 text-lg px-8 py-3">
          Create Free Account
        </NuxtLink>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { Box, Server, Save } from 'lucide-vue-next'

definePageMeta({
  layout: 'default',
})
</script>
