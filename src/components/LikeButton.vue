<script setup lang="ts">
import { ref } from 'vue'

const props = defineProps<{ postId?: string }>()
const liked = ref(false)
const count = ref(0)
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
  <button type="button" class="baolog-like-button" :disabled="busy" @click="toggle">
    {{ liked ? '❤️' : '🤍' }} {{ count }}
  </button>
</template>
