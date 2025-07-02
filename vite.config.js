import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

//const path = require('path');
import path from 'path'; // Use ESM import
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/app.scss',
                'resources/js/app.js',
            ],
            refresh: true
        }),
    ],

    resolve: {
        alias: {
            '~resources' : '/resources/',
            '~bootstrap' : path.resolve(__dirname, 'node_modules/bootstrap'),
            '~select2': path.resolve(__dirname, 'node_modules/select2'),
            $: 'jQuery',
            jquery: 'jQuery',
            moment: 'moment/moment.js', // Explicitly alias moment
        }
    }
});
