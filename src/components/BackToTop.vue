<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue'
const show = ref(false)
const onScroll = () => { show.value = window.scrollY > 600 }
onMounted(() => window.addEventListener('scroll', onScroll))
onUnmounted(() => window.removeEventListener('scroll', onScroll))
</script>
<template>
  <button v-show="show" type="button" class="btn btn-dark" style="position:fixed;right:16px;bottom:24px;z-index:999" @click="window.scrollTo({top:0,behavior:'smooth'})">↑</button>
</template>
