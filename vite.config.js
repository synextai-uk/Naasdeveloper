import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

const fontCacheRevision = '20261223';

function bustFontCacheUrls() {
    return {
        name: 'bust-font-cache-urls',
        generateBundle: {
            order: 'pre',
            handler(_options, bundle) {
                for (const item of Object.values(bundle)) {
                    if (item.type === 'asset' && item.fileName.endsWith('.css') && typeof item.source === 'string') {
                        item.source = item.source.replace(/\.(woff2?)(?!\?)/g, '.$1?v=' + fontCacheRevision);
                    }
                }
            },
        },
    };
}

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/admin.css',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
        bustFontCacheUrls(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
