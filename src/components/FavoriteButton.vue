<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { toast } from '../toast'
const props = defineProps<{ postId: string }>()
const favorited = ref(false)
const loggedIn = ref(true)
async function call(method: string) {
  const w = window as any
  const res = await fetch(`${w.baolog.restUrl}favorites/${props.postId}`, {
    method, headers: { 'X-WP-Nonce': w.baolog.nonce },
  })
  if (res.status === 401) { loggedIn.value = false; return null }
  return res.json()
}
onMounted(async () => { const d = await call('GET'); if (d) favorited.value = d.favorited })
async function toggle() {
  if (!loggedIn.value) { location.href = '/login/'; return }
  const d = await call('POST'); if (d) { favorited.value = d.favorited; toast(d.favorited ? '已收藏' : '已取消收藏') } else toast('操作失败，请重试', false)
}
</script>
<template>
  <button class="btn btn-sm" :class="favorited ? 'btn-warning' : 'btn-outline-secondary'" @click="toggle">
    {{ favorited ? '★ 已收藏' : '☆ 收藏' }}
  </button>
</template>
