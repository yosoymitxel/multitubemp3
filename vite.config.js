import { defineConfig } from 'vite';

// Solo compila resources/css/app.css (Tailwind) a public/css/app.css, que el layout carga con asset().
export default defineConfig({
    publicDir: false,
    build: {
        outDir: 'public',
        emptyOutDir: false,
        manifest: false,
        rollupOptions: {
            input: 'resources/css/app.css',
            output: { assetFileNames: 'css/app.css' },
        },
    },
});
