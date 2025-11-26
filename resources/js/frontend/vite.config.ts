import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";

import tailwindcss from "@tailwindcss/vite";

// https://vite.dev/config/
export default defineConfig({
    plugins: [react(), tailwindcss()],

    build: {
        outDir: "../../public/frontend", // Laravel will serve from public/frontend
        emptyOutDir: true,
    },
    server: {
        port: 3000,
        proxy: {
            "/api": "http://localhost:8000", // Laravel backend
        },
    },
});
