import { defineStore } from 'pinia'
import { useAuthStore } from './auth'

interface Simulation {
  id: number
  uuid: string
  name: string
  description: string | null
  type: 'docker' | 'kubernetes'
  is_active: boolean
  created_at: string
  updated_at: string
}

interface SimulationState {
  simulations: Simulation[]
  currentSimulation: Simulation | null
  loading: boolean
}

export const useSimulationStore = defineStore('simulation', {
  state: (): SimulationState => ({
    simulations: [],
    currentSimulation: null,
    loading: false,
  }),

  actions: {
    async fetchSimulations() {
      this.loading = true
      try {
        const config = useRuntimeConfig()
        const auth = useAuthStore()
        const response = await $fetch<{ simulations: Simulation[] }>(`${config.public.apiBase}/simulations`, {
          headers: auth.getAuthHeaders(),
        })
        this.simulations = response.simulations
      } catch (error) {
        console.error('Failed to fetch simulations:', error)
      } finally {
        this.loading = false
      }
    },

    async createSimulation(name: string, type: 'docker' | 'kubernetes', description?: string) {
      this.loading = true
      try {
        const config = useRuntimeConfig()
        const auth = useAuthStore()
        const response = await $fetch<{ simulation: Simulation }>(`${config.public.apiBase}/simulations`, {
          method: 'POST',
          headers: auth.getAuthHeaders(),
          body: { name, type, description },
        })
        this.simulations.unshift(response.simulation)
        return { success: true, simulation: response.simulation }
      } catch (error: any) {
        return { success: false, error: error.data?.message || 'Failed to create simulation' }
      } finally {
        this.loading = false
      }
    },

    async fetchSimulation(uuid: string) {
      this.loading = true
      try {
        const config = useRuntimeConfig()
        const auth = useAuthStore()
        const response = await $fetch<{ simulation: Simulation }>(`${config.public.apiBase}/simulations/${uuid}`, {
          headers: auth.getAuthHeaders(),
        })
        this.currentSimulation = response.simulation
        return response.simulation
      } catch (error) {
        console.error('Failed to fetch simulation:', error)
        return null
      } finally {
        this.loading = false
      }
    },

    async deleteSimulation(uuid: string) {
      try {
        const config = useRuntimeConfig()
        const auth = useAuthStore()
        await $fetch(`${config.public.apiBase}/simulations/${uuid}`, {
          method: 'DELETE',
          headers: auth.getAuthHeaders(),
        })
        this.simulations = this.simulations.filter(s => s.uuid !== uuid)
        return { success: true }
      } catch (error: any) {
        return { success: false, error: error.data?.message || 'Failed to delete simulation' }
      }
    },

    async executeCommand(simulationUuid: string, command: string, yaml?: string) {
      try {
        const config = useRuntimeConfig()
        const auth = useAuthStore()
        const simulation = this.simulations.find(s => s.uuid === simulationUuid) || this.currentSimulation
        
        if (!simulation) throw new Error('Simulation not found')

        const endpoint = simulation.type === 'docker' 
          ? `${config.public.apiBase}/simulations/${simulationUuid}/docker/execute`
          : `${config.public.apiBase}/simulations/${simulationUuid}/kubernetes/execute`

        const response = await $fetch<{ success: boolean; output: string }>(endpoint, {
          method: 'POST',
          headers: auth.getAuthHeaders(),
          body: { command, yaml },
        })

        return response
      } catch (error: any) {
        return { success: false, output: error.data?.message || 'Command execution failed' }
      }
    },
  },
})
