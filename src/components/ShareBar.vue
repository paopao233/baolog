<script setup lang="ts">
import { ref } from 'vue'
const props = defineProps<{ title?: string; url?: string }>()
const copied = ref(false)
async function copy() {
  try { await navigator.clipboard.writeText(props.url ?? window.location.href); copied.value = true; setTimeout(() => copied.value = false, 2000) } catch {}
}
const share = (base: string) => `${base}${encodeURIComponent(props.url ?? '')}&title=${encodeURIComponent(props.title ?? '')}`
</script>
<template>
  <span class="btn-group" role="group">
    <button class="btn btn-outline-info" type="button" @click="copy">{{ copied ? '已复制链接' : '分享文章' }}</button>
    <a class="btn btn-outline-info" target="_blank" rel="noopener" :href="share('https://service.weibo.com/share/share.php?url=')">微博</a>
    <a class="btn btn-outline-info" target="_blank" rel="noopener" :href="share('https://twitter.com/intent/tweet?url=')">X</a>
  </span>
</template>
