import path from 'node:path';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import autoprefixer from 'autoprefixer';
import { defineConfig } from 'vite';

export default defineConfig({
    root: path.resolve(__dirname, 'capacitor'),
    base: './',
    publicDir: path.resolve(__dirname, 'public'),
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js'),
        },
    },
    css: {
        postcss: {
            plugins: [autoprefixer()],
        },
    },
    plugins: [tailwindcss(), vue()],
    build: {
        outDir: path.resolve(__dirname, 'dist-capacitor'),
        emptyOutDir: true,
    },
});