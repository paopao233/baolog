import { createApp, type Component } from 'vue'
import './style.css'
import FavoriteButton from './components/FavoriteButton.vue'
import UserCenter from './components/UserCenter.vue'
import LikeButton from './components/LikeButton.vue'
import CommentSection from './components/CommentSection.vue'
import AuthForm from './components/AuthForm.vue'
import ShareBar from './components/ShareBar.vue'
import BackToTop from './components/BackToTop.vue'
import Countdown from './components/Countdown.vue'
import LegacyUi from './components/LegacyUi.vue'
import FoldPlane from './components/FoldPlane.vue'
import SupportButton from './components/SupportButton.vue'
import SearchForm from './components/SearchForm.vue'
import TougaoForm from './components/TougaoForm.vue'
import LanzouTool from './components/LanzouTool.vue'
import DouyinTool from './components/DouyinTool.vue'

// Registry of Vue islands. PHP templates mount them with:
// <div data-vue="like-button" data-post-id="123"></div>
const registry: Record<string, Component> = {
  'like-button': LikeButton,
  'favorite-button': FavoriteButton,
  'user-center': UserCenter,
  'comment-section': CommentSection,
  'auth-form': AuthForm,
  'share-bar': ShareBar,
  'back-to-top': BackToTop,
  'countdown': Countdown,
  'legacy-ui': LegacyUi,
  'fold-plane': FoldPlane,
  'support-button': SupportButton,
  'search-form': SearchForm,
  'tougao-form': TougaoForm,
  'lanzou-tool': LanzouTool,
  'douyin-tool': DouyinTool,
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
