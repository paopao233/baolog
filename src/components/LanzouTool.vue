<script setup lang="ts">
import { ref } from 'vue'
const input = ref(''); const result = ref(''); const name = ref(''); const size = ref(''); const time = ref(''); const type = ref(''); const msg = ref('')
async function parse() {
  if (!input.value) { msg.value = '请输入链接~'; return }
  if (!/(http|https):\/\/[\w\-_]+(\.[\w\-_]+)+/.test(input.value)) { msg.value = '请输入正确的链接哦，要带http://或者https://'; return }
  result.value = '正在解析中...'
  try {
    const res = await (await fetch(`https://api.vvhan.com/api/lz?url=${encodeURIComponent(input.value)}`)).json()
    if (res.success) { result.value = res.download; name.value = res.info.name; size.value = res.info.size; time.value = res.info.time; type.value = res.info.type; msg.value = 'OK~' }
    else { result.value = '解析失败啦，喊管理员修理一下它吧~'; msg.value = res.message ?? '' }
  } catch { result.value = '解析失败啦，喊管理员修理一下它吧~' }
}
const copy = async () => { if (!result.value) { msg.value = '先解析再复制吧~'; return } await navigator.clipboard.writeText(result.value); msg.value = '已经复制到剪辑版啦~' }
</script>
<template>
  <h2 class="d-flex justify-content-start" style="font-size:1.5em">蓝奏云盘直链解析</h2>
  <div class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">蓝奏云地址</span></div>
    <input v-model="input" type="text" class="form-control" placeholder="请输入要解析的链接, 例：https://vpao.lanzouw.com/idwwKve3dzg">
    <div class="input-group-append">
      <button class="btn btn-success" type="button" @click="input=''">清空</button>
      <button class="btn btn-dark" type="button" @click="parse">解析</button>
    </div>
  </div>
  <span class="short-tips text-small text-danger mt-2 d-block">示例链接：https://vpao.lanzoui.com/idwwKve3dzg?w</span>
  <h5 class="my-4" style="border-left:2px solid #ec1611;padding-left:10px">解析结果</h5>
  <span class="short-tips text-small text-danger d-block">注意：出现https://developer.lanzoug.com/file/0 则证明链接有误</span>
  <div class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">直链链接</span></div>
    <input :value="result" type="text" class="form-control" disabled>
    <div class="input-group-append"><button class="btn btn-dark" type="button" @click="copy">复制</button></div>
  </div>
  <div v-for="[label, val] in [['文件名称',name],['文件大小',size],['上传时间',time],['文件类型',type]]" :key="label" class="input-group flex-nowrap mt-4">
    <div class="input-group-prepend"><span class="input-group-text">{{ label }}</span></div>
    <input :value="val" type="text" class="form-control" disabled>
  </div>
  <p v-if="msg" class="mt-2">{{ msg }}</p>
</template>
