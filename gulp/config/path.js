import * as nodePath from 'path';
const rootFolder = nodePath.basename(nodePath.resolve());
import { mkdtempSync } from "node:fs";
import { tmpdir } from "node:os";
const archiveDir = process.argv.includes("deployZIP")
    ? mkdtempSync(nodePath.join(tmpdir(), "ksm-assets-")).replaceAll("\\", "/")
    : null;
const buildFolder = archiveDir || ".";
const srcFolder = `./src`;
export const path = {
	build: {
		files: `${buildFolder}/files/`,
		css: `${buildFolder}/css/`,
		cssLibs: `${buildFolder}/css/libs/`,
		normalize: `${buildFolder}/css/`,
		js: `${buildFolder}/js/`,
		jsLibs: `${buildFolder}/js/libs/`,
		jsChunks: `${buildFolder}/js/`,
		images: `${buildFolder}/img/`,
		favicon: `${buildFolder}/`,
		fonts: `${buildFolder}/fonts/`,
		json: `${buildFolder}/json/`,
	},
	src: {
		files: `${srcFolder}/files/**/*.*`,
		scss: `${srcFolder}/scss/style.scss`,
		cssLibs: `${srcFolder}/scss/libs/**/*.*`,
		normalize: `${srcFolder}/scss/reset.scss`,
		favicon: `${srcFolder}/fav/**/*`,
		js: `${srcFolder}/js/app.js`,
		jsLibs: `${srcFolder}/js/libs/**/*.*`,
		jsChunks: `${srcFolder}/js/chunks/**/*.*`,
		images: `${srcFolder}/img/**/*.{jpg,jpeg,png,gif,webp}`,
		raster: `${srcFolder}/img/**/*.{jpg,jpeg,png,gif}`,
        svg: `${srcFolder}/img/**/*.svg`,
		json: `${srcFolder}/json/*.*`,
	},
	watch: {
        php: ["**/*.php", "!{node_modules,vendor,bitrix,upload,tfpdf}/**"],
		files: `${srcFolder}/files/**/*.*`,
		scss: `${srcFolder}/scss/**/*.scss`,
		normalize: `${srcFolder}/scss/reset.scss`,
		js: `${srcFolder}/js/**/*.*`,
		images: `${srcFolder}/img/**/*.{jpg,jpeg,png,svg,gif,ico,webp}`,
		json: `${srcFolder}/json/*.*`,
		fonts: `${srcFolder}/fonts/*.{ttf,otf,woff,woff2}`,
	},
	srcFolder: srcFolder,
	rootFolder, archiveDir,
}
