import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { resolve } from 'path';

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [react()],
  server: {
    port: 3000,
    hmr: {
      host: 'localhost',
      protocol: 'ws',
      // clientPort: 443,
    },
    proxy: {
      '/wp-json': {
        target: 'https://bricks.dev',
        changeOrigin: true,
        secure: false, // Needed for self-signed SSL certs
      },
      '/wp-admin': {
        target: 'https://bricks.dev',
        changeOrigin: true,
        secure: false,
      },
      // Also proxy AJAX requests
      '/wp-admin/admin-ajax.php': {
        target: 'https://bricks.dev',
        changeOrigin: true,
        secure: false,
      },
    },
    // Enable CORS for development
    cors: true,
  },
  build: {
    outDir: 'assets/build',
    rollupOptions: {
      input: {
        'course-builder': resolve(__dirname, 'app/course-builder/src/main.tsx'),
        'dashboard': resolve(__dirname, 'app/dashboard/src/main.tsx'),
        'settings': resolve(__dirname, 'app/settings/src/main.tsx'),
        'admin': resolve(__dirname, 'assets/src/admin/main.tsx'),
      },
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: 'chunks/[name]-[hash].js',
        assetFileNames: 'assets/[name]-[hash].[ext]',
      },
    },
    sourcemap: process.env.NODE_ENV !== 'production',
    manifest: true,
    emptyOutDir: true,
  },
  resolve: {
    alias: {
      '@': resolve(__dirname, './assets/src'),
      '@admin': resolve(__dirname, './assets/src/admin'),
      '@shared': resolve(__dirname, './assets/src/shared'),
    },
  },
  base: process.env.NODE_ENV === 'production' ? '/wp-content/plugins/ultra-lms/' : '/',
});