export function toast(msg: string, ok = true) {
  const el = document.createElement('div')
  el.textContent = msg
  el.className = 'fixed left-1/2 top-6 z-[9999] -translate-x-1/2 rounded-full px-5 py-2 text-sm text-white shadow-lg ' +
    (ok ? 'bg-green-500' : 'bg-red-500')
  document.body.appendChild(el)
  setTimeout(() => { el.style.opacity = '0'; el.style.transition = 'opacity .3s' }, 2200)
  setTimeout(() => el.remove(), 2600)
}
