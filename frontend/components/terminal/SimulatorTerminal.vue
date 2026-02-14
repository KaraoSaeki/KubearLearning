<template>
  <div class="terminal-container h-full flex flex-col">
    <div class="bg-gray-800 px-4 py-2 flex items-center justify-between border-b border-gray-700">
      <div class="flex items-center space-x-2">
        <div class="w-3 h-3 rounded-full bg-red-500"></div>
        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
        <div class="w-3 h-3 rounded-full bg-green-500"></div>
        <span class="ml-4 text-gray-400 text-sm font-mono">{{ title }}</span>
      </div>
      <button @click="clearTerminal" class="text-gray-400 hover:text-white text-sm">Clear</button>
    </div>
    <div ref="terminalRef" class="flex-1 p-2"></div>
  </div>
</template>

<script setup lang="ts">
interface Props {
  title?: string
  simulationType: 'docker' | 'kubernetes'
  simulationId: number
}

const props = withDefaults(defineProps<Props>(), {
  title: 'Terminal',
})

const emit = defineEmits<{
  (e: 'command', command: string): void
}>()

const terminalRef = ref<HTMLElement | null>(null)
const terminal = ref<any>(null)
const fitAddon = ref<any>(null)
const commandBuffer = ref('')
const commandHistory = ref<string[]>([])
const historyIndex = ref(-1)
const isProcessing = ref(false)
const isTerminalReady = ref(false)

const simulationStore = useSimulationStore()

const prompt = computed(() => {
  return props.simulationType === 'docker' ? '$ ' : 'kubectl> '
})

const writePrompt = () => {
  terminal.value?.write(`\r\n\x1b[32m${prompt.value}\x1b[0m`)
}

const clearTerminal = () => {
  terminal.value?.clear()
  writePrompt()
}

const processCommand = async (command: string) => {
  if (!command.trim()) {
    writePrompt()
    return
  }

  commandHistory.value.push(command)
  historyIndex.value = commandHistory.value.length
  isProcessing.value = true

  try {
    const result = await simulationStore.executeCommand(props.simulationId, command)
    
    if (result.output) {
      const lines = result.output.split('\n')
      for (const line of lines) {
        terminal.value?.write(`\r\n${line}`)
      }
    }
  } catch (error) {
    terminal.value?.write(`\r\n\x1b[31mError: Command execution failed\x1b[0m`)
  } finally {
    isProcessing.value = false
    writePrompt()
  }
}

const handleKeyInput = (data: string) => {
  if (isProcessing.value) return

  const code = data.charCodeAt(0)

  if (code === 13) { // Enter
    terminal.value?.write('\r\n')
    processCommand(commandBuffer.value)
    commandBuffer.value = ''
  } else if (code === 127) { // Backspace
    if (commandBuffer.value.length > 0) {
      commandBuffer.value = commandBuffer.value.slice(0, -1)
      terminal.value?.write('\b \b')
    }
  } else if (code === 27) { // Escape sequences (arrows)
    // Handle arrow keys for history
    if (data === '\x1b[A') { // Up arrow
      if (historyIndex.value > 0) {
        historyIndex.value--
        const cmd = commandHistory.value[historyIndex.value]
        // Clear current line
        terminal.value?.write('\r\x1b[K')
        terminal.value?.write(`\x1b[32m${prompt.value}\x1b[0m${cmd}`)
        commandBuffer.value = cmd
      }
    } else if (data === '\x1b[B') { // Down arrow
      if (historyIndex.value < commandHistory.value.length - 1) {
        historyIndex.value++
        const cmd = commandHistory.value[historyIndex.value]
        terminal.value?.write('\r\x1b[K')
        terminal.value?.write(`\x1b[32m${prompt.value}\x1b[0m${cmd}`)
        commandBuffer.value = cmd
      } else {
        historyIndex.value = commandHistory.value.length
        terminal.value?.write('\r\x1b[K')
        terminal.value?.write(`\x1b[32m${prompt.value}\x1b[0m`)
        commandBuffer.value = ''
      }
    }
  } else if (code >= 32) { // Printable characters
    commandBuffer.value += data
    terminal.value?.write(data)
  }
}

onMounted(async () => {
  if (!terminalRef.value) return

  // Dynamic import of xterm modules (client-side only)
  const { Terminal } = await import('xterm')
  const { FitAddon } = await import('xterm-addon-fit')
  const { WebLinksAddon } = await import('xterm-addon-web-links')
  await import('xterm/css/xterm.css')

  terminal.value = new Terminal({
    cursorBlink: true,
    fontSize: 14,
    fontFamily: 'JetBrains Mono, Fira Code, Monaco, monospace',
    theme: {
      background: '#1a1a2e',
      foreground: '#eee',
      cursor: '#00ff00',
      cursorAccent: '#000',
      selectionBackground: '#3d3d5c',
    },
    convertEol: true,
    scrollback: 1000,
  })

  fitAddon.value = new FitAddon()
  terminal.value.loadAddon(fitAddon.value)
  terminal.value.loadAddon(new WebLinksAddon())

  terminal.value.open(terminalRef.value)
  fitAddon.value.fit()

  isTerminalReady.value = true

  terminal.value.writeln('\x1b[1;36m╔════════════════════════════════════════════════════╗\x1b[0m')
  terminal.value.writeln('\x1b[1;36m║\x1b[0m  \x1b[1;33mKuberLearning Simulator\x1b[0m                           \x1b[1;36m║\x1b[0m')
  terminal.value.writeln('\x1b[1;36m║\x1b[0m  Type commands to interact with the simulation      \x1b[1;36m║\x1b[0m')
  terminal.value.writeln('\x1b[1;36m╚════════════════════════════════════════════════════╝\x1b[0m')
  
  if (props.simulationType === 'docker') {
    terminal.value.writeln('\x1b[90mAvailable: docker run, ps, logs, stop, rm, images\x1b[0m')
  } else {
    terminal.value.writeln('\x1b[90mAvailable: kubectl get, create, describe, scale, apply, delete\x1b[0m')
  }

  writePrompt()

  terminal.value.onData(handleKeyInput)

  const resizeObserver = new ResizeObserver(() => {
    fitAddon.value?.fit()
  })
  resizeObserver.observe(terminalRef.value)
})

onUnmounted(() => {
  terminal.value?.dispose()
})
</script>

<style>
.xterm {
  height: 100%;
  padding: 8px;
}
</style>
