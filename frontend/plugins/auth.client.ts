export default defineNuxtPlugin(async () => {
  const authStore = useAuthStore()
  
  // Restore auth state from localStorage on app initialization
  if (process.client) {
    await authStore.fetchUser()
  }
})
