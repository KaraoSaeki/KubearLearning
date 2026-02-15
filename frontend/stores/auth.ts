import { defineStore } from 'pinia'

interface User {
  id: number
  name: string
  email: string
}

interface AuthState {
  user: User | null
  token: string | null
  loading: boolean
  isHydrating: boolean
}

export const useAuthStore = defineStore('auth', {
  state: (): AuthState => ({
    user: null,
    token: null,
    loading: false,
    isHydrating: true,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token && !!state.user,
    isReady: (state) => !state.isHydrating,
  },

  actions: {
    async register(name: string, email: string, password: string, password_confirmation: string) {
      this.loading = true
      try {
        const config = useRuntimeConfig()
        
        // Get CSRF cookie first
        await $fetch(`${config.public.apiBase.replace('/api/v1', '')}/sanctum/csrf-cookie`, {
          credentials: 'include',
        })
        
        const response = await $fetch<{ user: User; token: string }>(`${config.public.apiBase}/auth/register`, {
          method: 'POST',
          body: { name, email, password, password_confirmation },
          credentials: 'include',
        })
        
        this.user = response.user
        this.token = response.token
        localStorage.setItem('auth_token', response.token)
        localStorage.setItem('auth_user', JSON.stringify(response.user))
        
        return { success: true }
      } catch (error: any) {
        return { success: false, error: error.data?.message || 'Registration failed' }
      } finally {
        this.loading = false
      }
    },

    async login(email: string, password: string) {
      this.loading = true
      try {
        const config = useRuntimeConfig()
        
        // Get CSRF cookie first
        await $fetch(`${config.public.apiBase.replace('/api/v1', '')}/sanctum/csrf-cookie`, {
          credentials: 'include',
        })
        
        const response = await $fetch<{ user: User; token: string }>(`${config.public.apiBase}/auth/login`, {
          method: 'POST',
          body: { email, password },
          credentials: 'include',
        })
        
        this.user = response.user
        this.token = response.token
        localStorage.setItem('auth_token', response.token)
        localStorage.setItem('auth_user', JSON.stringify(response.user))
        
        return { success: true }
      } catch (error: any) {
        return { success: false, error: error.data?.message || 'Invalid credentials' }
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        const config = useRuntimeConfig()
        await $fetch(`${config.public.apiBase}/auth/logout`, {
          method: 'POST',
          headers: { Authorization: `Bearer ${this.token}` },
        })
      } catch (error) {
        // Ignore logout errors
      } finally {
        this.user = null
        this.token = null
        localStorage.removeItem('auth_token')
        localStorage.removeItem('auth_user')
      }
    },

    // Hydrate auth state from localStorage (called on app initialization)
    hydrate() {
      if (process.client) {
        const storedToken = localStorage.getItem('auth_token')
        const storedUser = localStorage.getItem('auth_user')
        
        if (storedToken && storedUser) {
          // Restore state optimistically (synchronous)
          this.token = storedToken
          try {
            this.user = JSON.parse(storedUser)
          } catch {
            // If user data is corrupted, clear everything
            this.token = null
            localStorage.removeItem('auth_token')
            localStorage.removeItem('auth_user')
          }
        }
        
        this.isHydrating = false
        
        // Validate token in background (non-blocking)
        if (this.token) {
          this.validateToken()
        }
      }
    },

    // Validate token with backend (called after hydration)
    async validateToken() {
      try {
        const config = useRuntimeConfig()
        const response = await $fetch<{ user: User }>(`${config.public.apiBase}/auth/user`, {
          headers: { Authorization: `Bearer ${this.token}` },
        })
        // Update user data if it changed
        this.user = response.user
        localStorage.setItem('auth_user', JSON.stringify(response.user))
      } catch (error) {
        // Token is invalid, clear auth state
        this.user = null
        this.token = null
        localStorage.removeItem('auth_token')
        localStorage.removeItem('auth_user')
      }
    },

    async fetchUser() {
      const storedToken = localStorage.getItem('auth_token')
      if (!storedToken) {
        this.isHydrating = false
        return
      }

      this.token = storedToken
      this.loading = true

      try {
        const config = useRuntimeConfig()
        const response = await $fetch<{ user: User }>(`${config.public.apiBase}/auth/user`, {
          headers: { Authorization: `Bearer ${this.token}` },
        })
        this.user = response.user
        localStorage.setItem('auth_user', JSON.stringify(response.user))
      } catch (error) {
        this.token = null
        this.user = null
        localStorage.removeItem('auth_token')
        localStorage.removeItem('auth_user')
      } finally {
        this.loading = false
        this.isHydrating = false
      }
    },

    getAuthHeaders() {
      return this.token ? { Authorization: `Bearer ${this.token}` } : {}
    },
  },
})
