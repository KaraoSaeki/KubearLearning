<template>
  <div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors">
    <NavBar />
    <main class="pt-16">
      <slot />
    </main>
    <Footer />
  </div>
</template>

<script setup lang="ts">
</script>
