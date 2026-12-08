<script setup lang="ts">
import { ref } from 'vue'
const props = defineProps<{ alipay?: string; wechat?: string }>()
const open = ref(false)
</script>
<template>
  <span>
    <a class="btn btn-outline-danger support-us" href="#" @click.prevent="open = true">赞助网站</a>
    <div v-if="open" class="modal fade show" style="display:block;background:rgba(0,0,0,.5)" @click.self="open = false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header"><h5 class="modal-title">赞助我们</h5>
            <button type="button" class="close" @click="open = false"><span>&times;</span></button></div>
          <div class="modal-body text-center">
            <img v-if="alipay" :src="alipay" alt="支付宝" class="img-fluid mx-2" style="max-width:45%">
            <img v-if="wechat" :src="wechat" alt="微信" class="img-fluid mx-2" style="max-width:45%">
          </div>
        </div>
      </div>
    </div>
  </span>
</template>
