<template>
  <div class="h-[calc(100vh-4rem)] flex flex-col">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-3">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
          <button @click="navigateTo('/dashboard')" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition-colors">
            <ArrowLeft class="w-5 h-5" />
          </button>
          <div>
            <h1 class="text-lg font-semibold text-gray-900 dark:text-white">{{ currentSimulation?.name }}</h1>
            <p class="text-sm text-gray-500">{{ currentSimulation?.type }} simulation</p>
          </div>
        </div>
        <div class="flex items-center space-x-2">
          <span :class="[
            'px-2 py-1 text-xs font-medium rounded',
            currentSimulation?.type === 'docker' ? 'bg-docker-light/10 text-docker-light' : 'bg-kubernetes-light/10 text-kubernetes-light'
          ]">
            {{ currentSimulation?.type?.toUpperCase() }}
          </span>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex overflow-hidden bg-gray-900">
      <!-- Left: Terminal + YAML Editor -->
      <div class="flex-1 flex min-w-0">
        <!-- Terminal Panel -->
        <div class="flex-1 flex flex-col bg-gray-900">
          <div v-if="!currentSimulation" class="flex-1 flex items-center justify-center">
            <div class="text-center">
              <div class="w-12 h-12 border-4 border-primary-500 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
              <p class="text-gray-400">Loading simulation...</p>
            </div>
          </div>
          <ClientOnly v-else>
            <SimulatorTerminal
              :simulation-id="currentSimulation.uuid"
              :simulation-type="currentSimulation.type"
              :title="currentSimulation.type === 'docker' ? 'Docker Terminal' : 'kubectl Terminal'"
              class="h-full w-full"
            />
            <template #fallback>
              <div class="flex-1 flex items-center justify-center bg-gray-800">
                <div class="text-center">
                  <div class="w-12 h-12 border-4 border-accent-cyan border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                  <p class="text-gray-300">Loading terminal...</p>
                </div>
              </div>
            </template>
          </ClientOnly>
        </div>

        <!-- YAML Editor Panel (Kubernetes only) -->
        <div v-if="currentSimulation?.type === 'kubernetes'" class="w-96 border-l border-gray-700">
          <ClientOnly>
            <YamlEditor
              v-model="yamlContent"
              @apply="handleApplyYaml"
            />
            <template #fallback>
              <div class="flex items-center justify-center h-full bg-gray-900">
                <div class="text-center">
                  <div class="w-12 h-12 border-4 border-primary-500 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
                  <p class="text-gray-400">Loading editor...</p>
                </div>
              </div>
            </template>
          </ClientOnly>
        </div>
      </div>

      <!-- Right: Command Helper Panel -->
      <div class="w-80 h-full border-l border-gray-700">
        <ClientOnly>
          <CommandHelper />
          <template #fallback>
            <div class="flex items-center justify-center h-full bg-gray-900">
              <p class="text-gray-400">Loading...</p>
            </div>
          </template>
        </ClientOnly>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ArrowLeft } from 'lucide-vue-next'
import { useSimulationStore } from '~/stores/simulation'

definePageMeta({ layout: 'default', middleware: 'auth' })

const route = useRoute()
const simulation = useSimulationStore()

const currentSimulation = computed(() => simulation.currentSimulation)
const yamlContent = ref('')

const handleApplyYaml = async (yaml: string) => {
  if (!currentSimulation.value) return
  
  await simulation.executeCommand(
    currentSimulation.value.uuid,
    `kubectl apply -f manifest.yaml`,
    yaml
  )
}

onMounted(async () => {
  const uuid = route.params.id as string
  if (uuid) {
    await simulation.fetchSimulation(uuid)
  }
})
</script>
