<script setup lang="ts">
import { ref } from 'vue'
defineProps<{ title?: string }>()
const open = ref(false)
</script>
<template>
  <div class="fold-plane">
    <div class="fold-plane-title" :class="{ 'fold-plane-title-zk': open }" @click="open = !open">{{ title }}</div>
    <div v-show="open" class="fold-plane-content"><slot /></div>
  </div>
</template>
