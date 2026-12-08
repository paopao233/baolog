<script setup lang="ts">
import { onMounted, ref } from 'vue'

interface CommentItem { id: number; parent: number; author: string; avatar: string; date: string; content: string }
const props = defineProps<{ postId?: string; loggedIn?: string }>()
const comments = ref<CommentItem[]>([])
const content = ref('')
const author = ref('')
const email = ref('')
const url = ref('')
const parent = ref(0)
const replyTo = ref('')
const message = ref('')
const busy = ref(false)

declare global { interface Window { baolog?: { nonce: string; restUrl: string } } }
const api = () => window.baolog?.restUrl ?? '/wp-json/baolog/v1/'

async function load() {
  const res = await fetch(`${api()}posts/${props.postId}/comments`)
  if (res.ok) comments.value = (await res.json()).comments
}
onMounted(load)

function reply(c: CommentItem) { parent.value = c.id; replyTo.value = c.author }
function cancelReply() { parent.value = 0; replyTo.value = '' }

async function submit() {
  if (busy.value) return
  busy.value = true; message.value = ''
  try {
    const res = await fetch(`${api()}posts/${props.postId}/comments`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': window.baolog?.nonce ?? '' },
      credentials: 'same-origin',
      body: JSON.stringify({ content: content.value, author: author.value, email: email.value, url: url.value, parent: parent.value }),
    })
    const data = await res.json()
    message.value = data.message ?? data.code ?? ''
    if (res.ok) { content.value = ''; cancelReply(); await load() }
  } finally { busy.value = false }
}
const roots = () => comments.value.filter(c => !c.parent)
const children = (id: number) => comments.value.filter(c => c.parent === id)
</script>

<template>
  <div class="divider"></div>
  <div class="comment-body">
    <div class="comment-input">
      <h5 class="text-center font-weight-bold my-4">发表评论</h5>
      <p v-if="replyTo">回复 @{{ replyTo }} <a href="#" @click.prevent="cancelReply">取消</a></p>
      <div v-if="loggedIn !== '1'" class="row" id="comment-author-info">
        <div class="col-md-4"><div class="form-group input-group">
          <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-user icon-fw"></i></span></div>
          <input v-model="author" type="text" class="form-control" placeholder="昵称 *">
        </div></div>
        <div class="col-md-4"><div class="form-group input-group">
          <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-envelope icon-fw"></i></span></div>
          <input v-model="email" type="text" class="form-control" placeholder="Email *">
        </div></div>
        <div class="col-md-4"><div class="form-group input-group">
          <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-link icon-fw"></i></span></div>
          <input v-model="url" type="text" class="form-control" placeholder="你的网站">
        </div></div>
      </div>
      <p class="comment-form-comment">
        <textarea v-model="content" class="form-control" spellcheck="false" placeholder="快来评论一下这篇文章吧(所有评论要经过管理员审核后才可以显示哦)~"></textarea>
      </p>
      <button class="btn btn-sm btn-dark comment_submit" :disabled="busy" @click="submit">发表评论</button>
      <span v-if="message" class="ml-2">{{ message }}</span>
    </div>
    <div class="comment-list mt-4">
      <p><i class="icon-comments mr-2 mb-1"></i>评论({{ comments.length }}条评论)</p>
      <div v-for="c in roots()" :key="c.id" class="media mb-3">
        <img :src="c.avatar" class="mr-3 rounded" width="48" height="48" alt="">
        <div class="media-body">
          <h6 class="mt-0">{{ c.author }} <small class="text-muted">{{ c.date }}</small></h6>
          <div v-html="c.content"></div>
          <a href="#" @click.prevent="reply(c)">回复</a>
          <div v-for="ch in children(c.id)" :key="ch.id" class="media mt-3">
            <img :src="ch.avatar" class="mr-3 rounded" width="40" height="40" alt="">
            <div class="media-body">
              <h6 class="mt-0">{{ ch.author }} <small class="text-muted">{{ ch.date }}</small></h6>
              <div v-html="ch.content"></div>
              <a href="#" @click.prevent="reply(ch)">回复</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
