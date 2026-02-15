export default defineNuxtPlugin(() => {
  const authStore = useAuthStore()
  
  // Restore auth state synchronously (no await, no flash)
  authStore.hydrate()
})
