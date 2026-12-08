<script setup lang="ts">
import { ref, onMounted } from 'vue'
const tab = ref<'favorites' | 'posts' | 'comments'>('favorites')
const items = ref<any[]>([])
const loading = ref(true)
async function load() {
  loading.value = true
  const w = window as any
  const res = await fetch(`${w.baolog.restUrl}baolog/v1/me/${tab.value}`, { headers: { 'X-WP-Nonce': w.baolog.nonce } })
  items.value = res.ok ? await res.json() : []
  loading.value = false
}
onMounted(load)
function switchTab(t: typeof tab.value) { tab.value = t; load() }
</script>
<template>
  <div class="tw-scope">
    <div class="flex gap-2 mb-4">
      <button v-for="t in [['favorites','我的收藏'],['posts','我的投稿'],['comments','我的评论']] as const" :key="t[0]"
        class="px-4 py-2 rounded-full text-sm" :class="tab === t[0] ? 'bg-blue-500 text-white' : 'bg-gray-100 text-gray-700'"
        @click="switchTab(t[0])">{{ t[1] }}</button>
    </div>
    <p v-if="loading" class="text-gray-400 text-sm">加载中…</p>
    <p v-else-if="!items.length" class="text-gray-400 text-sm">暂无内容</p>
    <ul v-else class="divide-y divide-gray-100">
      <li v-for="i in items" :key="i.id" class="py-3">
        <a :href="i.link" class="text-gray-800 hover:text-blue-500">{{ i.title }}</a>
        <span class="text-gray-400 text-xs ml-2">{{ i.date }}</span>
        <p v-if="i.excerpt" class="text-gray-500 text-sm mt-1">{{ i.excerpt }}</p>
      </li>
    </ul>
  </div>
</template>
