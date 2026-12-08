<script setup lang="ts">
import { ref } from 'vue'
const props = defineProps<{ name?: string; email?: string; site?: string; categories?: string }>()
const name = ref(props.name ?? ''); const email = ref(props.email ?? ''); const site = ref(props.site ?? '')
const title = ref(''); const tags = ref(''); const content = ref(''); const cat = ref('')
const msg = ref(''); const busy = ref(false)
const cats = (() => { try { return JSON.parse(props.categories ?? '[]') } catch { return [] } })()
declare global { interface Window { baolog?: { nonce: string; restUrl: string } } }
async function submit() {
  if (busy.value) return
  busy.value = true; msg.value = ''
  try {
    const res = await fetch(`${window.baolog?.restUrl ?? '/wp-json/baolog/v1/'}tougao`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': window.baolog?.nonce ?? '' },
      credentials: 'same-origin',
      body: JSON.stringify({ name: name.value, email: email.value, site: site.value, title: title.value, tags: tags.value, content: content.value, cat: cat.value }),
    })
    const data = await res.json()
    msg.value = data.message ?? ''
    if (res.ok) { title.value = ''; tags.value = ''; content.value = '' }
  } finally { busy.value = false }
}
</script>
<template>
  <form class="row" @submit.prevent="submit">
    <div class="col-sm-4"><div class="form-group input-group">
      <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-user icon-fw"></i></span></div>
      <input v-model="name" class="form-control" type="text" placeholder="昵称*">
    </div></div>
    <div class="col-sm-4"><div class="form-group input-group">
      <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-envelope icon-fw"></i></span></div>
      <input v-model="email" class="form-control" type="text" placeholder="Email*">
    </div></div>
    <div class="col-sm-4"><div class="form-group input-group">
      <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-link icon-fw"></i></span></div>
      <input v-model="site" class="form-control" type="text" placeholder="你的网站">
    </div></div>
    <div class="col-sm-8"><div class="form-group">
      <input v-model="title" class="form-control" type="text" placeholder="文章标题*（6到50字之间）">
    </div></div>
    <div class="col-sm-4"><div class="form-group">
      <select v-model="cat" class="form-control">
        <option value="">选择分类</option>
        <option v-for="c in cats" :key="c.id" :value="c.id">{{ c.name }}</option>
      </select>
    </div></div>
    <div class="col-sm-12"><div class="form-group">
      <input v-model="tags" class="form-control" type="text" placeholder="文章标签*（以英文逗号分开）">
    </div></div>
    <div class="col-sm-12" id="postform"><div class="form-group">
      <textarea v-model="content" rows="15" class="form-control" placeholder="请输入文章内容...（50到1000字）"></textarea>
    </div></div>
    <div class="col-sm-12" id="submit_post">
      <button class="btn btn-danger pull-right" type="submit" :disabled="busy">投稿文章</button>
      <span v-if="msg" class="ml-2">{{ msg }}</span>
    </div>
  </form>
</template>
