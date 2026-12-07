import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/nav.css",
                "resources/css/article-show.css",
                "resources/js/app.js",
                "resources/js/components/sweetalert.js",
            ],
            refresh: true,
        }),
    ],
    server: {
        host: "0.0.0.0",
        hmr: {
            //host: "192.168.10.109",
        },
    },
});
