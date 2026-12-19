import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');

    // Port dibedakan dari proyek BEM (Vite 5173). strictPort: gagal jelas
    // daripada diam-diam pindah port dan bentrok dengan proyek lain.
    const port = Number(env.VITE_PORT || 5183);

    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
            tailwindcss(),
        ],
        server: {
            port,
            strictPort: true,
            hmr: { host: 'localhost', port },
        },
    };
});
