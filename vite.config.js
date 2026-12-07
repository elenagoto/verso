import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.scss", "resources/js/app.js"],
            refresh: true,
            fonts: [
                bunny("Literata", {
                    weights: [400, 600],
                    styles: ["normal", "italic"],
                }),
            ],
        }),
    ],
    server: {
        host: "0.0.0.0",
        port: 5173,
        strictPort: true,
        hmr: { host: "localhost" },
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
