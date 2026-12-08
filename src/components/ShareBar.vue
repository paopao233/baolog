<script setup lang="ts">
defineProps<{ title?: string; url?: string }>()
</script>
<template>
  <a href="#" data-toggle="modal" data-target="#shareModal" class="btn btn-outline-info share-post">分享文章</a>
</template>
