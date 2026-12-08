<script setup lang="ts">
import { ref } from 'vue'

const props = defineProps<{ postId?: string; count?: string; liked?: string }>()
const liked = ref(props.liked === '1')
const count = ref(Number(props.count ?? 0))
const busy = ref(false)

declare global {
  interface Window {
    baolog?: { nonce: string; restUrl: string }
  }
}

async function toggle() {
  if (busy.value || !props.postId) return
  busy.value = true
  try {
    const res = await fetch(`${window.baolog?.restUrl ?? '/wp-json/baolog/v1/'}posts/${props.postId}/like`, {
      method: 'POST',
      headers: { 'X-WP-Nonce': window.baolog?.nonce ?? '' },
      credentials: 'same-origin',
    })
    if (res.ok) {
      const data = await res.json()
      liked.value = !!data.liked
      count.value = data.count ?? count.value
    }
  } finally {
    busy.value = false
  }
}
</script>

<template>
  <span class="btn-group haya-favoriter-info" role="group">
    <button class="btn btn-outline-secondary" type="button" :disabled="busy" @click="toggle">
      <i class="icon" :class="liked ? 'icon-star done' : 'icon-star-o'" aria-label="喜欢本帖"></i>
      <span class="haya-favorite-btn">喜欢</span>
    </button>
    <button class="btn btn-outline-secondary" type="button" :title="`当前有 ${count} 人喜欢本贴`">
      <span class="haya-favorite-user-count">{{ count }}</span>
    </button>
  </span>
</template>
