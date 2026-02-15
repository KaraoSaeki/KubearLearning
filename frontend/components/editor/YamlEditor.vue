<template>
  <div class="h-full flex flex-col bg-gray-900 rounded-lg overflow-hidden">
    <div class="bg-gray-800 px-4 py-2 flex items-center justify-between border-b border-gray-700">
      <span class="text-gray-400 text-sm font-mono">YAML Editor</span>
      <div class="flex items-center space-x-2">
        <button @click="formatYaml" class="text-gray-400 hover:text-white text-sm px-2 py-1 rounded hover:bg-gray-700">
          Format
        </button>
        <button @click="applyYaml" :disabled="!modelValue" class="btn btn-kubernetes text-xs px-3 py-1">
          Apply
        </button>
      </div>
    </div>
    <div ref="editorRef" class="flex-1"></div>
  </div>
</template>

<script setup lang="ts">
interface Props {
  modelValue: string
}

const props = defineProps<Props>()
const emit = defineEmits<{
  (e: 'update:modelValue', value: string): void
  (e: 'apply', yaml: string): void
}>()

const editorRef = ref<HTMLElement | null>(null)
const editor = ref<any>(null)
const monaco = ref<any>(null)

const defaultYaml = `apiVersion: apps/v1
kind: Deployment
metadata:
  name: my-app
  labels:
    app: my-app
spec:
  replicas: 3
  selector:
    matchLabels:
      app: my-app
  template:
    metadata:
      labels:
        app: my-app
    spec:
      containers:
      - name: my-app
        image: nginx:latest
        ports:
        - containerPort: 80
`

const formatYaml = () => {
  editor.value?.getAction('editor.action.formatDocument')?.run()
}

const applyYaml = () => {
  const value = editor.value?.getValue() || ''
  emit('apply', value)
}

onMounted(async () => {
  if (!editorRef.value) return

  // Dynamic import of monaco-editor (client-side only)
  const monacoModule = await import('monaco-editor')
  monaco.value = monacoModule

  monaco.value.editor.defineTheme('kuberlearning', {
    base: 'vs-dark',
    inherit: true,
    rules: [],
    colors: {
      'editor.background': '#1a1a2e',
    },
  })

  editor.value = monaco.value.editor.create(editorRef.value, {
    value: props.modelValue || defaultYaml,
    language: 'yaml',
    theme: 'kuberlearning',
    minimap: { enabled: false },
    fontSize: 14,
    fontFamily: 'JetBrains Mono, Fira Code, Monaco, monospace',
    lineNumbers: 'on',
    scrollBeyondLastLine: false,
    automaticLayout: true,
    tabSize: 2,
    wordWrap: 'on',
  })

  editor.value.onDidChangeModelContent(() => {
    emit('update:modelValue', editor.value?.getValue() || '')
  })
})

onUnmounted(() => {
  editor.value?.dispose()
})
</script>
