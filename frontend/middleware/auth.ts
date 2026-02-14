export default defineNuxtRouteMiddleware(async (to) => {
  const auth = useAuthStore()

  // If not authenticated, try to fetch user from token
  if (!auth.isAuthenticated) {
    await auth.fetchUser()
  }

  // If still not authenticated, redirect to login
  if (!auth.isAuthenticated) {
    return navigateTo({
      path: '/login',
      query: { redirect: to.fullPath }
    })
  }
})
