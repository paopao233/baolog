<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue'
const props = defineProps<{ end?: string }>()
const text = ref('')
let timer: number | undefined
function tick() {
  const diff = new Date(props.end ?? '').getTime() - Date.now()
  if (isNaN(diff) || diff <= 0) { text.value = '已结束'; return }
  const d = Math.floor(diff / 86400000), h = Math.floor(diff / 3600000) % 24, m = Math.floor(diff / 60000) % 60, s = Math.floor(diff / 1000) % 60
  text.value = `${d}天 ${h}时 ${m}分 ${s}秒`
}
onMounted(() => { tick(); timer = window.setInterval(tick, 1000) })
onUnmounted(() => clearInterval(timer))
</script>
<template>
  <div class="flex-row justify-content-center text-center"><span>{{ text }}</span></div>
</template>
