import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
	build: {
		outDir: 'assets/dist',
		emptyOutDir: true,
		manifest: true,
		rollupOptions: {
			input: {
				main: resolve(__dirname, 'assets/js/main.js'),
			},
		},
	},
	server: {
		port: 5173,
		strictPort: true,
		cors: true,
		hmr: {
			host: 'localhost',
		},
	},
	css: {
		preprocessorOptions: {
			scss: {
				api: 'modern-compiler',
			},
		},
	},
});
