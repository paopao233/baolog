<script setup lang="ts">
import { onMounted } from 'vue'

// Replaces jQuery/Bootstrap JS behaviors while keeping original markup:
// nav collapse, modals, pills, fold panels.
onMounted(() => {
  document.addEventListener('click', (e) => {
    const target = e.target as HTMLElement
    const collapseBtn = target.closest<HTMLElement>('[data-toggle="collapse"]')
    if (collapseBtn) {
      const sel = collapseBtn.dataset.target
      const el = sel ? document.querySelector(sel) : null
      el?.classList.toggle('show')
      return
    }
    const modalBtn = target.closest<HTMLElement>('[data-toggle="modal"]')
    if (modalBtn) {
      e.preventDefault()
      const sel = modalBtn.dataset.target
      const el = sel ? document.querySelector<HTMLElement>(sel) : null
      if (el) { el.classList.add('show'); el.style.display = 'block'; el.removeAttribute('aria-hidden') }
      return
    }
    const dismiss = target.closest<HTMLElement>('[data-dismiss="modal"]')
    if (dismiss) {
      const el = dismiss.closest<HTMLElement>('.modal')
      if (el) { el.classList.remove('show'); el.style.display = 'none'; el.setAttribute('aria-hidden', 'true') }
      return
    }
    const pill = target.closest<HTMLElement>('[data-toggle="pill"], [data-toggle="tab"]')
    if (pill) {
      e.preventDefault()
      const nav = pill.closest('.nav')
      nav?.querySelectorAll('.nav-link').forEach(a => a.classList.remove('active'))
      pill.classList.add('active')
      const paneId = pill.getAttribute('href')
      const content = pill.closest('.row')?.querySelector('.tab-content') ?? document.querySelector('.tab-content')
      content?.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('show', 'active'))
      if (paneId) content?.querySelector(paneId)?.classList.add('show', 'active')
      return
    }
    const fold = target.closest<HTMLElement>('.fold-plane-title')
    if (fold) {
      fold.classList.toggle('fold-plane-title-zk')
      const body = fold.nextElementSibling as HTMLElement | null
      if (body) body.style.display = body.style.display === 'none' ? '' : 'none'
    }
  })
  document.addEventListener('click', (e) => {
    const el = e.target as HTMLElement
    if (el.classList.contains('modal')) {
      el.classList.remove('show'); el.style.display = 'none'; el.setAttribute('aria-hidden', 'true')
    }
  })
})
</script>
<template><span></span></template>
