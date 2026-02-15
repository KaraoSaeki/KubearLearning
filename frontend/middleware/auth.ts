export default defineNuxtRouteMiddleware((to) => {
  const auth = useAuthStore()

  // Wait for hydration to complete before making auth decisions
  if (auth.isHydrating) {
    // During hydration, allow navigation (state is being restored)
    return
  }

  // After hydration, check if authenticated
  if (!auth.isAuthenticated) {
    return navigateTo({
      path: '/login',
      query: { redirect: to.fullPath }
    })
  }
})
