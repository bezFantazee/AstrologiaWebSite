import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
    base: '/',
    root: 'src',
    build: {
        outDir: '../../public',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                main: resolve(__dirname, 'src/js/main.js'),
                style: resolve(__dirname, 'src/style/main.css')
            }
        }
    },
    server: {
        origin: 'http://localhost:5173',
        cors: {
            origin: 'http://astrologia.local'
        }
    }
});