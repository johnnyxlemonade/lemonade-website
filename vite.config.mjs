import { cpSync, readdirSync } from "node:fs";
import { defineConfig } from "vite";
import autoprefixer from "autoprefixer";

const source = "source/frontend";
const outDir = "public/assets/frontend";
const directories = ["images", "favicon", "download", "licenses"];
const entries = readdirSync(source + "/js/entries").filter((file) =>
    file.endsWith(".js"),
);

export default defineConfig({
    base: "/assets/frontend/",
    publicDir: false,
    css: {
        postcss: { plugins: [autoprefixer()] },
        preprocessorOptions: {
            scss: { loadPaths: ["node_modules"], quietDeps: true },
        },
    },
    build: {
        outDir,
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: [
                source + "/scss/entries/vendor.scss",
                source + "/scss/entries/site.scss",
                ...entries.map((file) => source + "/js/entries/" + file),
            ],
            output: {
                entryFileNames: "js/[name]-[hash].js",
                chunkFileNames: "js/[name]-[hash].js",
                assetFileNames(asset) {
                    const name = asset.names[0];
                    if (name.endsWith(".woff2")) {
                        const folder = asset.originalFileNames[0]
                            .split("/")
                            .at(-2);
                        return "fonts/" + folder + "/[name]-[hash][extname]";
                    }

                    return "css/[name]-[hash][extname]";
                },
            },
        },
    },
    plugins: [
        {
            name: "frontend-static",
            buildStart() {
                for (const dir of directories)
                    this.addWatchFile(source + "/" + dir);
            },
            writeBundle() {
                cpSync(source + "/fonts", outDir + "/fonts", {
                    recursive: true,
                    filter: (file) => !file.endsWith(".woff2"),
                });
                for (const dir of directories)
                    cpSync(source + "/" + dir, outDir + "/" + dir, {
                        recursive: true,
                    });
            },
        },
    ],
});
