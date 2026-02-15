<template>
  <div class="relative h-full">
    <!-- Toggle Button (when collapsed) -->
    <Transition name="slide-fade">
      <button
        v-if="!isOpen"
        @click="isOpen = true"
        class="absolute top-4 -left-12 z-10 p-3 bg-gradient-to-br from-accent-cyan to-primary-500 rounded-l-xl shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 group"
        title="Show Commands Helper"
      >
        <Lightbulb class="w-5 h-5 text-white group-hover:animate-pulse" />
      </button>
    </Transition>

    <!-- Command Helper Panel -->
    <Transition name="slide-right">
      <div
        v-if="isOpen"
        class="h-full bg-gray-900/95 backdrop-blur-xl border-l border-gray-700/50 flex flex-col shadow-2xl"
      >
        <!-- Header -->
        <div class="flex items-center justify-between p-4 border-b border-gray-700/50 bg-gradient-to-r from-gray-800/50 to-gray-900/50">
          <div class="flex items-center space-x-2">
            <Lightbulb class="w-5 h-5 text-yellow-400" />
            <h3 class="text-sm font-bold text-white">Commands Helper</h3>
          </div>
          <button
            @click="isOpen = false"
            class="p-1.5 hover:bg-gray-700/50 rounded-lg transition-colors group"
            title="Hide Helper"
          >
            <X class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors" />
          </button>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-gray-700/50 bg-gray-800/30">
          <button
            @click="activeTab = 'docker'"
            :class="[
              'flex-1 px-4 py-3 text-sm font-semibold transition-all duration-300 relative',
              activeTab === 'docker'
                ? 'text-docker bg-docker/10'
                : 'text-gray-400 hover:text-white hover:bg-gray-700/30'
            ]"
          >
            Docker
            <div
              v-if="activeTab === 'docker'"
              class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-docker to-primary-400"
            ></div>
          </button>
          <button
            @click="activeTab = 'kubernetes'"
            :class="[
              'flex-1 px-4 py-3 text-sm font-semibold transition-all duration-300 relative',
              activeTab === 'kubernetes'
                ? 'text-kubernetes bg-kubernetes/10'
                : 'text-gray-400 hover:text-white hover:bg-gray-700/30'
            ]"
          >
            Kubernetes
            <div
              v-if="activeTab === 'kubernetes'"
              class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-kubernetes to-accent-cyan"
            ></div>
          </button>
        </div>

        <!-- Commands List -->
        <div class="flex-1 overflow-y-auto custom-scrollbar">
          <!-- Docker Commands -->
          <div v-if="activeTab === 'docker'" class="p-4 space-y-3">
            <div
              v-for="cmd in dockerCommands"
              :key="cmd.command"
              class="group p-3 bg-gray-800/40 hover:bg-gray-800/60 rounded-lg border border-gray-700/30 hover:border-docker/30 transition-all duration-300 cursor-pointer"
            >
              <div class="flex items-start space-x-2">
                <Terminal class="w-4 h-4 text-docker mt-0.5 flex-shrink-0" />
                <div class="flex-1 min-w-0">
                  <code class="text-sm font-mono text-docker block break-all">{{ cmd.command }}</code>
                  <p class="text-xs text-gray-400 mt-1 leading-relaxed">{{ cmd.description }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Kubernetes Commands -->
          <div v-if="activeTab === 'kubernetes'" class="p-4 space-y-3">
            <div
              v-for="cmd in kubernetesCommands"
              :key="cmd.command"
              class="group p-3 bg-gray-800/40 hover:bg-gray-800/60 rounded-lg border border-gray-700/30 hover:border-kubernetes/30 transition-all duration-300 cursor-pointer"
            >
              <div class="flex items-start space-x-2">
                <Terminal class="w-4 h-4 text-kubernetes mt-0.5 flex-shrink-0" />
                <div class="flex-1 min-w-0">
                  <code class="text-sm font-mono text-kubernetes block break-all">{{ cmd.command }}</code>
                  <p class="text-xs text-gray-400 mt-1 leading-relaxed">{{ cmd.description }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="p-3 border-t border-gray-700/50 bg-gray-800/30">
          <p class="text-xs text-gray-500 text-center">
            Click on a command to copy
          </p>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { Lightbulb, X, Terminal } from 'lucide-vue-next'

const isOpen = ref(true)
const activeTab = ref<'docker' | 'kubernetes'>('docker')

interface Command {
  command: string
  description: string
}

const dockerCommands: Command[] = [
  {
    command: 'docker ps',
    description: 'Liste tous les conteneurs en cours d\'exécution'
  },
  {
    command: 'docker ps -a',
    description: 'Liste tous les conteneurs (y compris arrêtés)'
  },
  {
    command: 'docker run -d nginx',
    description: 'Lance un conteneur nginx en arrière-plan'
  },
  {
    command: 'docker run -d -p 8080:80 nginx',
    description: 'Lance nginx avec mapping de port 8080→80'
  },
  {
    command: 'docker stop <container>',
    description: 'Arrête un conteneur spécifique'
  },
  {
    command: 'docker start <container>',
    description: 'Démarre un conteneur arrêté'
  },
  {
    command: 'docker rm <container>',
    description: 'Supprime un conteneur arrêté'
  },
  {
    command: 'docker logs <container>',
    description: 'Affiche les logs d\'un conteneur'
  },
  {
    command: 'docker inspect <container>',
    description: 'Affiche les détails d\'un conteneur'
  },
  {
    command: 'docker images',
    description: 'Liste toutes les images disponibles'
  }
]

const kubernetesCommands: Command[] = [
  {
    command: 'kubectl get pods',
    description: 'Liste tous les pods'
  },
  {
    command: 'kubectl get deployments',
    description: 'Liste tous les déploiements'
  },
  {
    command: 'kubectl get services',
    description: 'Liste tous les services'
  },
  {
    command: 'kubectl create deployment nginx --image=nginx',
    description: 'Crée un déploiement nginx'
  },
  {
    command: 'kubectl scale deployment nginx --replicas=3',
    description: 'Scale le déploiement nginx à 3 réplicas'
  },
  {
    command: 'kubectl delete pod <pod-name>',
    description: 'Supprime un pod spécifique'
  },
  {
    command: 'kubectl delete deployment <name>',
    description: 'Supprime un déploiement'
  },
  {
    command: 'kubectl logs <pod-name>',
    description: 'Affiche les logs d\'un pod'
  },
  {
    command: 'kubectl describe pod <pod-name>',
    description: 'Affiche les détails d\'un pod'
  },
  {
    command: 'kubectl apply -f <file.yaml>',
    description: 'Applique une configuration depuis un fichier YAML'
  },
  {
    command: 'kubectl exec -it <pod> -- /bin/bash',
    description: 'Ouvre un shell dans un pod'
  }
]
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: rgba(31, 41, 55, 0.3);
  border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(107, 114, 128, 0.5);
  border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(107, 114, 128, 0.7);
}

.slide-right-enter-active,
.slide-right-leave-active {
  transition: all 0.3s ease-out;
}

.slide-right-enter-from {
  transform: translateX(100%);
  opacity: 0;
}

.slide-right-leave-to {
  transform: translateX(100%);
  opacity: 0;
}

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease-out;
}

.slide-fade-enter-from {
  transform: translateX(20px);
  opacity: 0;
}

.slide-fade-leave-to {
  transform: translateX(20px);
  opacity: 0;
}
</style>
