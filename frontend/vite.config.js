import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
  plugins: [vue()],
  css: {
    postcss: './postcss.config.js', // ensure this points to your PostCSS config
  },
  build: {
    rollupOptions: {
      output: {
        manualChunks(id) {
          if (!id.includes('node_modules')) return;

          if (id.includes('sweetalert2')) return 'vendor-sweetalert2';
          if (id.includes('chart.js')) return 'vendor-chart';
          if (id.includes('datatables.net') || id.includes('jquery')) return 'vendor-datatables';
          if (id.includes('vue') || id.includes('vue-router')) return 'vendor-vue';
          if (id.includes('axios')) return 'vendor-axios';

          return 'vendor-misc';
        },
      },
    },
  },
});