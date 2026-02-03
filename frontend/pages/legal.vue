<template>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Legal Notice</h1>
    
    <div class="prose dark:prose-invert max-w-none">
      <h2>Publisher Information</h2>
      <p>
        KuberLearning is an educational platform for learning Docker and Kubernetes through simulation.
      </p>

      <h2>Purpose of the Platform</h2>
      <p>
        This platform provides a simulated environment for educational purposes only. No real Docker containers 
        or Kubernetes clusters are executed. All operations are simulated to provide a safe learning experience.
      </p>

      <h2>Intellectual Property</h2>
      <p>
        Docker® is a registered trademark of Docker, Inc. Kubernetes® is a registered trademark of 
        The Linux Foundation. This platform is not affiliated with, endorsed by, or sponsored by 
        Docker, Inc. or The Linux Foundation.
      </p>

      <h2>Disclaimer</h2>
      <p>
        The simulations provided on this platform are for educational purposes only. While we strive 
        to make the simulations as realistic as possible, they may not perfectly represent the behavior 
        of actual Docker or Kubernetes environments. Users should refer to official documentation 
        for production use cases.
      </p>

      <h2>Data Protection</h2>
      <p>
        We collect only the minimum data necessary to provide our services. User data is stored securely 
        and is not shared with third parties. For more information, please review our Terms of Use.
      </p>

      <h2>Contact</h2>
      <p>
        For any questions regarding this legal notice, please contact us through the platform.
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({ layout: 'default' })
</script>
