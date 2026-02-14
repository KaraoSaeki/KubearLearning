<template>
  <div>
    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-32 pb-20 lg:pt-40 lg:pb-32">
      <!-- Animated Background -->
      <div class="absolute inset-0 bg-gradient-to-br from-primary-50 via-white to-accent-cyan/10 dark:from-gray-950 dark:via-gray-900 dark:to-primary-950"></div>
      <div class="absolute inset-0 bg-grid-pattern opacity-[0.02] dark:opacity-[0.05]"></div>
      
      <!-- Floating Elements -->
      <div class="absolute top-20 left-10 w-72 h-72 bg-accent-cyan/30 rounded-full blur-3xl animate-float opacity-20"></div>
      <div class="absolute bottom-20 right-10 w-96 h-96 bg-accent-purple/30 rounded-full blur-3xl animate-float opacity-20" style="animation-delay: 2s"></div>
      
      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center animate-slide-up">
          <!-- Badge -->
          <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-primary-100/80 dark:bg-primary-900/30 backdrop-blur-sm border border-primary-200 dark:border-primary-800 mb-8">
            <Sparkles class="w-4 h-4 text-accent-cyan" />
            <span class="text-sm font-semibold bg-gradient-to-r from-primary-700 to-accent-cyan dark:from-primary-300 dark:to-accent-cyan bg-clip-text text-transparent">
              100% Browser-Based Simulations
            </span>
          </div>

          <h1 class="text-5xl md:text-7xl font-bold mb-6 leading-tight">
            <span class="bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900 dark:from-white dark:via-gray-100 dark:to-white bg-clip-text text-transparent">
              Master
            </span>
            <br />
            <span class="relative inline-block">
              <span class="absolute -inset-1 bg-gradient-to-r from-docker-light to-accent-cyan blur-lg opacity-30"></span>
              <span class="relative bg-gradient-to-r from-docker-light to-accent-cyan bg-clip-text text-transparent">Docker</span>
            </span>
            <span class="bg-gradient-to-r from-gray-900 to-gray-800 dark:from-white dark:to-gray-100 bg-clip-text text-transparent"> & </span>
            <span class="relative inline-block">
              <span class="absolute -inset-1 bg-gradient-to-r from-kubernetes-light to-accent-purple blur-lg opacity-30"></span>
              <span class="relative bg-gradient-to-r from-kubernetes-light to-accent-purple bg-clip-text text-transparent">Kubernetes</span>
            </span>
          </h1>

          <p class="text-xl md:text-2xl text-gray-600 dark:text-gray-300 mb-10 max-w-4xl mx-auto font-light leading-relaxed">
            Experience hands-on DevOps training through 
            <span class="font-semibold text-accent-cyan">interactive simulations</span>.
            <br class="hidden sm:block" />
            Zero installation. Instant practice. Real learning.
          </p>

          <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
            <NuxtLink 
              to="/register" 
              class="group relative px-8 py-4 rounded-2xl bg-gradient-to-r from-accent-cyan to-primary-500 hover:from-accent-cyan/90 hover:to-primary-600 transition-all duration-300 shadow-xl hover:shadow-2xl hover:shadow-primary-500/30 hover:scale-105 overflow-hidden"
            >
              <span class="relative z-10 text-lg font-bold text-white flex items-center space-x-2">
                <Rocket class="w-5 h-5" />
                <span>Start Learning Free</span>
              </span>
              <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </NuxtLink>
            
            <NuxtLink 
              to="/login" 
              class="group relative px-8 py-4 rounded-2xl bg-white/50 dark:bg-gray-800/50 hover:bg-white/80 dark:hover:bg-gray-800/80 backdrop-blur-sm transition-all duration-300 border border-gray-200 dark:border-gray-700 hover:border-primary-300 dark:hover:border-primary-700 overflow-hidden"
            >
              <span class="relative z-10 text-lg font-semibold text-gray-700 dark:text-gray-200 flex items-center space-x-2">
                <LogIn class="w-5 h-5" />
                <span>Sign In</span>
              </span>
              <div class="absolute inset-0 bg-gradient-to-r from-accent-cyan/10 to-accent-purple/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </NuxtLink>
          </div>

          <!-- Stats -->
          <div class="flex flex-wrap justify-center gap-8 text-sm text-gray-600 dark:text-gray-400">
            <div class="flex items-center space-x-2">
              <CheckCircle class="w-5 h-5 text-green-500" />
              <span>No Installation Required</span>
            </div>
            <div class="flex items-center space-x-2">
              <CheckCircle class="w-5 h-5 text-green-500" />
              <span>Persistent State</span>
            </div>
            <div class="flex items-center space-x-2">
              <CheckCircle class="w-5 h-5 text-green-500" />
              <span>Real-time Feedback</span>
            </div>
          </div>
        </div>

        <!-- Terminal Preview -->
        <div class="mt-20 max-w-5xl mx-auto animate-fade-in" style="animation-delay: 0.3s">
          <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-accent-cyan via-primary-500 to-accent-purple rounded-3xl blur-xl opacity-25 group-hover:opacity-40 transition-opacity"></div>
            <div class="relative card overflow-hidden rounded-2xl shadow-2xl">
              <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-3 flex items-center justify-between border-b border-gray-700">
                <div class="flex items-center space-x-3">
                  <div class="flex space-x-2">
                    <div class="w-3 h-3 rounded-full bg-red-500 hover:bg-red-400 transition-colors cursor-pointer"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500 hover:bg-yellow-400 transition-colors cursor-pointer"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500 hover:bg-green-400 transition-colors cursor-pointer"></div>
                  </div>
                  <Terminal class="w-4 h-4 text-gray-400" />
                  <span class="text-gray-400 text-sm font-mono font-semibold">KuberLearning Terminal</span>
                </div>
                <div class="flex items-center space-x-2">
                  <div class="px-3 py-1 rounded-lg bg-green-500/20 text-green-400 text-xs font-mono border border-green-500/30">
                    Live Demo
                  </div>
                </div>
              </div>
              <div class="bg-gradient-to-br from-gray-950 to-gray-900 p-6 font-mono text-sm">
                <div class="space-y-3">
                  <div class="flex items-start space-x-2">
                    <span class="text-accent-cyan">$</span>
                    <span class="text-gray-300">docker run -d --name web nginx</span>
                  </div>
                  <p class="text-gray-500 pl-4">abc123def456789...</p>
                  
                  <div class="flex items-start space-x-2 mt-4">
                    <span class="text-accent-cyan">$</span>
                    <span class="text-gray-300">kubectl create deployment webapp --image=nginx --replicas=3</span>
                  </div>
                  <p class="text-green-400 pl-4">deployment.apps/webapp created</p>
                  
                  <div class="flex items-start space-x-2 mt-4">
                    <span class="text-accent-cyan">$</span>
                    <span class="text-gray-300">kubectl get pods</span>
                  </div>
                  <div class="pl-4 text-gray-400 space-y-1">
                    <p>NAME                      READY   STATUS    RESTARTS   AGE</p>
                    <p class="text-green-400">webapp-6d8c9f4b5-x7k2p   1/1     Running   0          5s</p>
                    <p class="text-green-400">webapp-6d8c9f4b5-m9n3q   1/1     Running   0          5s</p>
                    <p class="text-green-400">webapp-6d8c9f4b5-p2r8t   1/1     Running   0          5s</p>
                  </div>
                  
                  <div class="flex items-start space-x-2 mt-4">
                    <span class="text-accent-cyan animate-pulse">$</span>
                    <span class="border-r-2 border-accent-cyan animate-pulse ml-1"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 bg-gradient-to-b from-white via-gray-50 to-white dark:from-gray-800 dark:via-gray-850 dark:to-gray-800">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
          <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-gradient-to-r from-accent-cyan/10 to-accent-purple/10 border border-accent-cyan/20 mb-6">
            <Zap class="w-4 h-4 text-accent-cyan" />
            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Powerful Features</span>
          </div>
          <h2 class="text-4xl md:text-5xl font-bold mb-6">
            <span class="bg-gradient-to-r from-gray-900 to-gray-700 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">
              Why Choose KuberLearning?
            </span>
          </h2>
          <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto leading-relaxed">
            A safe, realistic environment to practice container orchestration without the complexity of real infrastructure
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <!-- Docker Feature -->
          <div class="group relative">
            <div class="absolute inset-0 bg-gradient-to-br from-docker-light/20 to-accent-cyan/20 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="relative card p-8 rounded-3xl border-2 border-transparent hover:border-docker-light/20 transition-all duration-300 bg-white dark:bg-gray-800/50 backdrop-blur-sm">
              <div class="relative w-16 h-16 mb-6">
                <div class="absolute inset-0 bg-gradient-to-br from-docker-light to-accent-cyan rounded-2xl opacity-10 group-hover:opacity-20 transition-opacity"></div>
                <div class="relative w-full h-full bg-gradient-to-br from-docker-light/10 to-accent-cyan/10 rounded-2xl flex items-center justify-center border border-docker-light/20">
                  <Box class="w-8 h-8 text-docker-light" />
                </div>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Docker Simulation</h3>
              <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                Master container basics with <span class="font-semibold text-docker-light">realistic simulations</span>. Run, manage, and debug containers in a safe environment.
              </p>
              <div class="mt-6 flex flex-wrap gap-2">
                <span class="px-3 py-1 rounded-full bg-docker-light/10 text-docker-light text-xs font-semibold">docker run</span>
                <span class="px-3 py-1 rounded-full bg-docker-light/10 text-docker-light text-xs font-semibold">docker ps</span>
                <span class="px-3 py-1 rounded-full bg-docker-light/10 text-docker-light text-xs font-semibold">docker logs</span>
              </div>
            </div>
          </div>

          <!-- Kubernetes Feature -->
          <div class="group relative">
            <div class="absolute inset-0 bg-gradient-to-br from-kubernetes-light/20 to-accent-purple/20 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="relative card p-8 rounded-3xl border-2 border-transparent hover:border-kubernetes-light/20 transition-all duration-300 bg-white dark:bg-gray-800/50 backdrop-blur-sm">
              <div class="relative w-16 h-16 mb-6">
                <div class="absolute inset-0 bg-gradient-to-br from-kubernetes-light to-accent-purple rounded-2xl opacity-10 group-hover:opacity-20 transition-opacity"></div>
                <div class="relative w-full h-full bg-gradient-to-br from-kubernetes-light/10 to-accent-purple/10 rounded-2xl flex items-center justify-center border border-kubernetes-light/20">
                  <Server class="w-8 h-8 text-kubernetes-light" />
                </div>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Kubernetes Cluster</h3>
              <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                Deploy, scale, and manage <span class="font-semibold text-kubernetes-light">cloud-native applications</span>. Learn orchestration without infrastructure overhead.
              </p>
              <div class="mt-6 flex flex-wrap gap-2">
                <span class="px-3 py-1 rounded-full bg-kubernetes-light/10 text-kubernetes-light text-xs font-semibold">kubectl apply</span>
                <span class="px-3 py-1 rounded-full bg-kubernetes-light/10 text-kubernetes-light text-xs font-semibold">scale</span>
                <span class="px-3 py-1 rounded-full bg-kubernetes-light/10 text-kubernetes-light text-xs font-semibold">rollout</span>
              </div>
            </div>
          </div>

          <!-- Persistence Feature -->
          <div class="group relative">
            <div class="absolute inset-0 bg-gradient-to-br from-green-500/20 to-emerald-500/20 rounded-3xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            <div class="relative card p-8 rounded-3xl border-2 border-transparent hover:border-green-500/20 transition-all duration-300 bg-white dark:bg-gray-800/50 backdrop-blur-sm">
              <div class="relative w-16 h-16 mb-6">
                <div class="absolute inset-0 bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl opacity-10 group-hover:opacity-20 transition-opacity"></div>
                <div class="relative w-full h-full bg-gradient-to-br from-green-500/10 to-emerald-500/10 rounded-2xl flex items-center justify-center border border-green-500/20">
                  <Database class="w-8 h-8 text-green-500" />
                </div>
              </div>
              <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">Persistent State</h3>
              <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                Save your progress, <span class="font-semibold text-green-500">restore environments</span>, and experiment fearlessly. Your work is always preserved.
              </p>
              <div class="mt-6 flex flex-wrap gap-2">
                <span class="px-3 py-1 rounded-full bg-green-500/10 text-green-500 text-xs font-semibold">Auto-save</span>
                <span class="px-3 py-1 rounded-full bg-green-500/10 text-green-500 text-xs font-semibold">Restore</span>
                <span class="px-3 py-1 rounded-full bg-green-500/10 text-green-500 text-xs font-semibold">History</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="relative py-32 overflow-hidden">
      <!-- Animated Background -->
      <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-primary-950 to-gray-950 dark:from-gray-950 dark:via-primary-950 dark:to-black"></div>
      <div class="absolute inset-0 bg-grid-pattern opacity-[0.03]"></div>
      
      <!-- Gradient Orbs -->
      <div class="absolute top-0 left-1/4 w-96 h-96 bg-accent-cyan/20 rounded-full blur-3xl animate-float"></div>
      <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-accent-purple/20 rounded-full blur-3xl animate-float" style="animation-delay: 1.5s"></div>
      
      <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Badge -->
        <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 mb-8">
          <Trophy class="w-4 h-4 text-accent-cyan" />
          <span class="text-sm font-semibold text-white">Join the Community</span>
        </div>

        <h2 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
          <span class="bg-gradient-to-r from-white via-gray-100 to-white bg-clip-text text-transparent">
            Ready to Master
          </span>
          <br />
          <span class="bg-gradient-to-r from-accent-cyan via-primary-400 to-accent-purple bg-clip-text text-transparent">
            Container Orchestration?
          </span>
        </h2>
        
        <p class="text-xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed">
          Join developers worldwide who are mastering Docker and Kubernetes through 
          <span class="font-semibold text-white">hands-on practice</span>. 
          Start your journey today—completely free.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
          <NuxtLink 
            to="/register" 
            class="group relative px-10 py-5 rounded-2xl bg-gradient-to-r from-accent-cyan to-primary-500 hover:from-accent-cyan/90 hover:to-primary-600 transition-all duration-300 shadow-2xl hover:shadow-3xl hover:shadow-accent-cyan/25 hover:scale-105 overflow-hidden"
          >
            <span class="relative z-10 text-lg font-bold text-white flex items-center space-x-2">
              <Rocket class="w-6 h-6" />
              <span>Start Learning Now</span>
            </span>
            <div class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity"></div>
          </NuxtLink>
          
          <div class="flex items-center space-x-3 text-white/80">
            <CheckCircle class="w-5 h-5 text-green-400" />
            <span class="text-sm">No credit card required</span>
          </div>
        </div>

        <!-- Trust Indicators -->
        <div class="flex flex-wrap justify-center items-center gap-8 text-sm text-gray-400">
          <div class="flex items-center space-x-2">
            <CheckCircle class="w-5 h-5 text-green-400" />
            <span>Open Source</span>
          </div>
          <div class="flex items-center space-x-2">
            <Shield class="w-5 h-5 text-accent-cyan" />
            <span>Privacy First</span>
          </div>
          <div class="flex items-center space-x-2">
            <Award class="w-5 h-5 text-yellow-500" />
            <span>100% Free</span>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { Box, Server, Database, Rocket, LogIn, CheckCircle, Sparkles, Terminal, Zap, Trophy, Shield, Award } from 'lucide-vue-next'

definePageMeta({
  layout: 'default',
})
</script>
