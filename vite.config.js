// vite.config.js
import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
	build: {
		outDir: "dist",
		emptyOutDir: true,
		manifest: true,
		rollupOptions: {
			input: {
				main_css: "resources/css/style.css",
				main_js: "resources/js/main.js",
			},
		},
	},
	plugins: [tailwindcss()],
});
