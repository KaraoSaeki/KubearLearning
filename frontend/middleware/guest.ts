export default defineNuxtRouteMiddleware((to) => {
  const auth = useAuthStore()
  
  // If already authenticated, redirect to dashboard or intended destination
  if (auth.isAuthenticated) {
    const redirect = to.query.redirect as string
    return navigateTo(redirect && redirect !== '/login' && redirect !== '/register' ? redirect : '/dashboard')
  }
})
