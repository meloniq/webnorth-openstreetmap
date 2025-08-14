import { defineConfig } from 'vite';
import path from 'path';

export default defineConfig({
	root: path.resolve(__dirname, 'assets/src'),
	build: {
		outDir: path.resolve(__dirname, 'assets/build'),
		emptyOutDir: true,
		rollupOptions: {
			input: {
				scripts: path.resolve(__dirname, 'assets/src/scripts.js'),
				styles: path.resolve(__dirname, 'assets/src/styles.scss')
			},
			output: {
				entryFileNames: '[name].js',
				assetFileNames: () => {
					return '[name][extname]';
				}
			}
		}
	}
});
