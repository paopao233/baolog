<script setup lang="ts">
import { ref } from 'vue'
const props = defineProps<{ action?: string; query?: string }>()
const s = ref(props.query ?? ''); const msg = ref('')
function submit() {
  if (!s.value.trim()) { msg.value = '请输入关键词后再搜索...'; return }
  window.location.href = `${props.action ?? '/'}?s=${encodeURIComponent(s.value.trim())}`
}
</script>
<template>
  <form @submit.prevent="submit">
    <div class="input-group form-inline">
      <input v-model="s" type="text" placeholder="搜索一下..." style="box-shadow:none" class="form-control form-control-sm">
      <div class="input-group-append"><button class="btn btn-dark btn-sm" type="submit">搜索</button></div>
    </div>
    <small v-if="msg" class="text-danger">{{ msg }}</small>
  </form>
</template>
