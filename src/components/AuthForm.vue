<script setup lang="ts">
import { ref } from 'vue'
const props = defineProps<{ mode?: string }>()
const username = ref(''); const email = ref(''); const password = ref(''); const confirm = ref('')
const message = ref(''); const busy = ref(false)
declare global { interface Window { baolog?: { nonce: string; restUrl: string } } }
async function submit() {
  if (busy.value) return
  busy.value = true; message.value = ''
  const isLogin = props.mode !== 'register'
  try {
    const res = await fetch(`${window.baolog?.restUrl ?? '/wp-json/baolog/v1/'}auth/${isLogin ? 'login' : 'register'}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': window.baolog?.nonce ?? '' },
      credentials: 'same-origin',
      body: JSON.stringify({ username: username.value, email: email.value, password: password.value, confirm: confirm.value }),
    })
    const data = await res.json()
    message.value = data.message ?? ''
    if (res.ok && isLogin) window.location.href = data.redirect ?? '/'
  } finally { busy.value = false }
}
</script>
<template>
  <div class="card">
    <div class="card-header">{{ mode === 'register' ? '用户注册' : '用户登录' }}</div>
    <div class="card-body">
      <div class="form-group input-group">
        <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-user icon-fw"></i></span></div>
        <input v-model="username" type="text" class="form-control" :placeholder="mode === 'register' ? '用户名（4-16位）' : 'Email / 用户名'">
      </div>
      <div v-if="mode === 'register'" class="form-group input-group">
        <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-envelope icon-fw"></i></span></div>
        <input v-model="email" type="email" class="form-control" placeholder="Email">
      </div>
      <div class="form-group input-group">
        <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-lock icon-fw"></i></span></div>
        <input v-model="password" type="password" class="form-control" placeholder="密码" @keyup.enter="submit">
      </div>
      <div v-if="mode === 'register'" class="form-group input-group">
        <div class="input-group-prepend"><span class="input-group-text"><i class="icon icon-lock icon-fw"></i></span></div>
        <input v-model="confirm" type="password" class="form-control" placeholder="确认密码" @keyup.enter="submit">
      </div>
      <button class="btn btn-dark btn-block" :disabled="busy" @click="submit">{{ mode === 'register' ? '注册' : '登录' }}</button>
      <p v-if="message" class="mt-2 mb-0">{{ message }}</p>
    </div>
  </div>
</template>
