<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Welcome back, {{ auth.user?.name }}</p>
      </div>
      <button @click="showCreateModal = true" class="btn btn-primary">
        <Plus class="w-4 h-4 mr-2" /> New Simulation
      </button>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="card p-6">
        <div class="flex items-center">
          <div class="w-12 h-12 bg-docker-light/10 rounded-lg flex items-center justify-center">
            <Box class="w-6 h-6 text-docker-light" />
          </div>
          <div class="ml-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Docker Simulations</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ dockerCount }}</p>
          </div>
        </div>
      </div>
      <div class="card p-6">
        <div class="flex items-center">
          <div class="w-12 h-12 bg-kubernetes-light/10 rounded-lg flex items-center justify-center">
            <Server class="w-6 h-6 text-kubernetes-light" />
          </div>
          <div class="ml-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Kubernetes Simulations</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ kubernetesCount }}</p>
          </div>
        </div>
      </div>
      <div class="card p-6">
        <div class="flex items-center">
          <div class="w-12 h-12 bg-green-500/10 rounded-lg flex items-center justify-center">
            <Archive class="w-6 h-6 text-green-500" />
          </div>
          <div class="ml-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Saved Architectures</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ architectureCount }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Simulations List -->
    <div class="card">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Your Simulations</h2>
      </div>
      
      <div v-if="simulation.loading" class="p-8 text-center">
        <Loader2 class="w-8 h-8 animate-spin mx-auto text-primary-500" />
      </div>
      
      <div v-else-if="simulation.simulations.length === 0" class="p-8 text-center">
        <Box class="w-12 h-12 mx-auto text-gray-400 mb-4" />
        <p class="text-gray-600 dark:text-gray-400">No simulations yet</p>
        <button @click="showCreateModal = true" class="btn btn-primary mt-4">Create your first simulation</button>
      </div>
      
      <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
        <div v-for="sim in simulation.simulations" :key="sim.uuid" class="p-6 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700/50">
          <div class="flex items-center">
            <div :class="[
              'w-10 h-10 rounded-lg flex items-center justify-center',
              sim.type === 'docker' ? 'bg-docker-light/10' : 'bg-kubernetes-light/10'
            ]">
              <Box v-if="sim.type === 'docker'" :class="['w-5 h-5', 'text-docker-light']" />
              <Server v-else :class="['w-5 h-5', 'text-kubernetes-light']" />
            </div>
            <div class="ml-4">
              <h3 class="font-medium text-gray-900 dark:text-white">{{ sim.name }}</h3>
              <p class="text-sm text-gray-500">{{ sim.type }} · {{ formatDate(sim.updated_at) }}</p>
            </div>
          </div>
          <div class="flex items-center space-x-2">
            <NuxtLink :to="`/simulation/${sim.uuid}`" class="btn btn-secondary text-sm">Open</NuxtLink>
            <button @click="deleteSimulation(sim.uuid)" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg">
              <Trash2 class="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Create Modal -->
    <Teleport to="body">
      <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div class="card w-full max-w-md p-6">
          <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Create Simulation</h2>
          <form @submit.prevent="createSimulation">
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                <input v-model="createForm.name" type="text" required class="input" placeholder="My Simulation" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
                <div class="grid grid-cols-2 gap-4">
                  <button type="button" @click="createForm.type = 'docker'" :class="[
                    'p-4 rounded-lg border-2 text-center transition-colors',
                    createForm.type === 'docker' ? 'border-docker-light bg-docker-light/10' : 'border-gray-200 dark:border-gray-700'
                  ]">
                    <Box class="w-8 h-8 mx-auto mb-2 text-docker-light" />
                    <span class="font-medium">Docker</span>
                  </button>
                  <button type="button" @click="createForm.type = 'kubernetes'" :class="[
                    'p-4 rounded-lg border-2 text-center transition-colors',
                    createForm.type === 'kubernetes' ? 'border-kubernetes-light bg-kubernetes-light/10' : 'border-gray-200 dark:border-gray-700'
                  ]">
                    <Server class="w-8 h-8 mx-auto mb-2 text-kubernetes-light" />
                    <span class="font-medium">Kubernetes</span>
                  </button>
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (optional)</label>
                <textarea v-model="createForm.description" class="input" rows="2" placeholder="What is this simulation for?"></textarea>
              </div>
            </div>
            <div class="flex justify-end space-x-3 mt-6">
              <button type="button" @click="showCreateModal = false" class="btn btn-secondary">Cancel</button>
              <button type="submit" :disabled="simulation.loading" class="btn btn-primary">
                <Loader2 v-if="simulation.loading" class="w-4 h-4 mr-2 animate-spin" />
                Create
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { Box, Server, Archive, Plus, Trash2, Loader2 } from 'lucide-vue-next'
import { useAuthStore } from '~/stores/auth'
import { useSimulationStore } from '~/stores/simulation'

definePageMeta({ layout: 'default', middleware: 'auth' })

const auth = useAuthStore()
const simulation = useSimulationStore()

const showCreateModal = ref(false)
const architectureCount = ref(0)

const createForm = reactive({
  name: '',
  type: 'docker' as 'docker' | 'kubernetes',
  description: '',
})

const dockerCount = computed(() => simulation.simulations.filter(s => s.type === 'docker').length)
const kubernetesCount = computed(() => simulation.simulations.filter(s => s.type === 'kubernetes').length)

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const createSimulation = async () => {
  const result = await simulation.createSimulation(createForm.name, createForm.type, createForm.description)
  if (result.success && result.simulation) {
    showCreateModal.value = false
    createForm.name = ''
    createForm.description = ''
    navigateTo(`/simulation/${result.simulation.id}`)
  }
}

const deleteSimulation = async (id: number) => {
  if (confirm('Are you sure you want to delete this simulation?')) {
    await simulation.deleteSimulation(id)
  }
}

onMounted(() => {
  simulation.fetchSimulations()
})
</script>
