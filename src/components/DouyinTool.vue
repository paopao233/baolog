<script setup lang="ts">
import { ref } from 'vue'
const input = ref(''); const title = ref(''); const cover = ref(''); const url = ref(''); const msg = ref('')
const valid = (v: string) => /(http|https):\/\/[\w\-_]+(\.[\w\-_]+)+/.test(v)
async function parse() {
  if (!input.value) { msg.value = '请输入链接~'; return }
  if (!valid(input.value)) { msg.value = '请输入正确的链接哦，要带http://或者https://'; return }
  title.value = '正在解析中...'
  try {
    const res = await (await fetch(`https://www.devtool.top/api/douyin/parse?url=${encodeURIComponent(input.value)}`)).json()
    if (res.code === 200) { title.value = res.data.title; cover.value = res.data.video.cover; url.value = res.data.video.url; msg.value = 'OK~' }
    else { title.value = '解析失败啦，喊管理员修理一下它吧~'; msg.value = title.value }
  } catch { title.value = '解析失败啦，喊管理员修理一下它吧~' }
}
const copy = async (v: string) => { if (!v) { msg.value = '先解析再复制吧~'; return } await navigator.clipboard.writeText(v); msg.value = '已经复制到剪辑版啦~' }
</script>
<template>
  <h2 class="d-flex justify-content-start" style="font-size:1.5em">抖音无水印视频在线解析下载工具</h2>
  <div class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">视频链接</span></div>
    <input v-model="input" type="text" class="form-control" placeholder="请输入要解析的链接, 例：https://v.douyin.com/Ng97rGm/">
    <div class="input-group-append">
      <button class="btn btn-success" type="button" @click="input=''">清空</button>
      <button class="btn btn-dark" type="button" @click="parse">解析</button>
    </div>
  </div>
  <span class="short-tips text-small text-danger mt-2 d-block">示例链接：https://v.douyin.com/Ng97rGm/</span>
  <h5 class="my-4" style="border-left:2px solid #ec1611;padding-left:10px">解析结果</h5>
  <div class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">视频文案</span></div>
    <input :value="title" type="text" class="form-control" disabled>
    <div class="input-group-append"><button class="btn btn-dark" type="button" @click="copy(title)">复制</button></div>
  </div>
  <div class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">封面图片</span></div>
    <input :value="cover" type="text" class="form-control" disabled>
    <div class="input-group-append"><button class="btn btn-dark" type="button" @click="cover && window.open(cover)">打开</button></div>
  </div>
  <div class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">无水印链接</span></div>
    <input :value="url" type="text" class="form-control" disabled>
    <div class="input-group-append"><button class="btn btn-dark" type="button" @click="copy(url)">复制</button></div>
  </div>
  <p v-if="msg" class="mt-2">{{ msg }}</p>
</template>
