import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/nav.css",
                "resources/css/article-show.css",
                "resources/css/privacy.css",
                "resources/css/terms.css",
                "resources/css/contact.css",
                "resources/css/about.css",
                "resources/css/components/article-gallery.css",
                "resources/css/components/article-trans-add-edit.css",

                "resources/js/app.js",
                "resources/js/components/sweetalert.js",
                "resources/js/components/tinymce-gallery-editor.js",
                "resources/js/components/reading-tracker.js",
                "resources/js/components/faqs-repeater.js",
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
