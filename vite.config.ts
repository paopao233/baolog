import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
import { resolve } from 'node:path'

// Builds Vue islands into assets/dist, loaded by inc/assets.php.
// The PHP host only serves static files; Node runs in CI / locally.
export default defineConfig({
  plugins: [vue(), tailwindcss()],
  build: {
    outDir: 'assets/dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: resolve(__dirname, 'src/main.ts'),
    },
  },
})
