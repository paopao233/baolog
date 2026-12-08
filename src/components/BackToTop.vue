<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue'
const show = ref(false)
const onScroll = () => { show.value = window.scrollY > 200 }
onMounted(() => window.addEventListener('scroll', onScroll))
onUnmounted(() => window.removeEventListener('scroll', onScroll))
</script>
<template>
  <ul v-show="show" class="baolog_side_nav">
    <li id="gotop" style="display:list-item" @click="window.scrollTo({top:0,behavior:'smooth'})">
      <span class="baolog_sn1"><i class="icon icon-arrow-up"></i></span>
    </li>
  </ul>
</template>
