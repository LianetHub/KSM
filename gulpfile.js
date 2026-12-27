import gulp from "gulp";
import { path } from "./gulp/config/path.js";
import { plugins } from "./gulp/config/plugins.js";
import { server } from "./gulp/tasks/server.js";
import { scss, normalize, copyCssLibs } from "./gulp/tasks/scss.js";
import { js, copyJsLibs, jsChunks } from "./gulp/tasks/js.js";
import { images, favicon } from "./gulp/tasks/images.js";
import { otf2ttf, ttfToWoff, copyWoff, fontsStyle } from "./gulp/tasks/fonts.js";
import { zip } from "./gulp/tasks/zip.js";
import { copy } from "./gulp/tasks/copy.js";
import { json } from "./gulp/tasks/json.js";

const isBuild = process.argv.includes("--build");
global.app = { isBuild, isDev: !isBuild, path, gulp, plugins };

const fonts = gulp.series(otf2ttf, ttfToWoff, copyWoff, fontsStyle);
const scripts = gulp.parallel(js, copyJsLibs, jsChunks);
const styles = gulp.parallel(normalize, scss, copyCssLibs);

function watcher() {
    gulp.watch(path.watch.files, copy);
    gulp.watch(path.watch.scss, styles);
    gulp.watch(path.src.cssLibs, copyCssLibs);
    gulp.watch(path.watch.js, scripts);
    gulp.watch(path.watch.json, json);
    gulp.watch(path.watch.images, images);
    gulp.watch(path.src.favicon, favicon);
    gulp.watch(path.watch.fonts, gulp.series(fonts, styles));
    if (process.env.BITRIX_URL) {
        gulp.watch(path.watch.php).on("all", () => plugins.browsersync.reload());
    }
}

export const build = gulp.series(fonts, gulp.parallel(copy, styles, favicon, scripts, json, images));
export const dev = gulp.series(build, server, watcher);
export const deployZIP = gulp.series(build, zip);
export default dev;
