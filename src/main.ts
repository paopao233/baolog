import { createApp, type Component } from 'vue'
import LikeButton from './components/LikeButton.vue'
import CommentSection from './components/CommentSection.vue'
import AuthForm from './components/AuthForm.vue'
import ShareBar from './components/ShareBar.vue'
import BackToTop from './components/BackToTop.vue'

// Registry of Vue islands. PHP templates mount them with:
// <div data-vue="like-button" data-post-id="123"></div>
const registry: Record<string, Component> = {
  'like-button': LikeButton,
  'comment-section': CommentSection,
  'auth-form': AuthForm,
  'share-bar': ShareBar,
  'back-to-top': BackToTop,
}

function mountAll() {
  document.querySelectorAll<HTMLElement>('[data-vue]').forEach((el) => {
    const name = el.dataset.vue ?? ''
    const component = registry[name]
    if (!component || el.dataset.mounted) return
    el.dataset.mounted = '1'
    const props: Record<string, string> = {}
    for (const [key, value] of Object.entries(el.dataset)) {
      if (key !== 'vue' && key !== 'mounted' && value !== undefined) props[key] = value
    }
    createApp(component, props).mount(el)
  })
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', mountAll)
} else {
  mountAll()
}
