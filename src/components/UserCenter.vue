<script setup lang="ts">
import { ref, onMounted } from 'vue'
const props = defineProps<{ name?: string; avatar?: string; joined?: string }>()
const tab = ref<'favorites' | 'posts' | 'comments'>('favorites')
const items = ref<any[]>([])
const loading = ref(true)
const menus = [['favorites', '我的收藏'], ['posts', '我的投稿'], ['comments', '我的评论']] as const
async function load() {
  loading.value = true
  const w = window as any
  const res = await fetch(`${w.baolog.restUrl}me/${tab.value}`, { headers: { 'X-WP-Nonce': w.baolog.nonce } })
  items.value = res.ok ? await res.json() : []
  loading.value = false
}
onMounted(load)
function switchTab(t: typeof tab.value) { tab.value = t; load() }
</script>
<template>
  <div class="flex flex-col md:flex-row gap-4">
    <aside class="md:w-56 shrink-0">
      <div class="bg-white rounded-xl border border-gray-100 p-5 text-center">
        <img v-if="avatar" :src="avatar" class="w-16 h-16 rounded-full mx-auto" alt="">
        <div v-else class="w-16 h-16 rounded-full mx-auto bg-blue-500 text-white flex items-center justify-center text-2xl">{{ (name || '?')[0] }}</div>
        <div class="mt-3 font-medium text-gray-800">{{ name }}</div>
        <div v-if="joined" class="text-xs text-gray-400 mt-1">{{ joined }} 注册</div>
      </div>
      <nav class="bg-white rounded-xl border border-gray-100 mt-4 p-2 flex md:flex-col gap-1">
        <button v-for="m in menus" :key="m[0]" @click="switchTab(m[0])"
          class="flex-1 md:flex-none text-left px-4 py-2.5 rounded-lg text-sm w-full"
          :class="tab === m[0] ? 'bg-blue-50 text-blue-600 font-medium' : 'text-gray-600 hover:bg-gray-50'">{{ m[1] }}</button>
      </nav>
    </aside>
    <section class="flex-1 bg-white rounded-xl border border-gray-100 p-5 min-h-64">
      <h3 class="font-medium text-gray-800 mb-3">{{ menus.find(m => m[0] === tab)?.[1] }}</h3>
      <p v-if="loading" class="text-gray-400 text-sm py-8 text-center">加载中…</p>
      <p v-else-if="!items.length" class="text-gray-400 text-sm py-8 text-center">暂无内容</p>
      <ul v-else class="divide-y divide-gray-50">
        <li v-for="i in items" :key="i.id" class="py-3">
          <a :href="i.link" class="text-gray-800 hover:text-blue-500">{{ i.title }}</a>
          <span class="text-gray-400 text-xs ml-2">{{ i.date }}</span>
          <p v-if="i.excerpt" class="text-gray-500 text-sm mt-1">{{ i.excerpt }}</p>
        </li>
      </ul>
    </section>
  </div>
</template>
