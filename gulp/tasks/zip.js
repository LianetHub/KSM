import zipPlugin from "gulp-zip";
import { rm } from "node:fs/promises";
import { pipeline } from "node:stream/promises";

export async function zip() {
    const { archiveDir, rootFolder } = app.path;
    if (!archiveDir) throw new Error("Run npm run zip");
    try {
        await pipeline(
            app.gulp.src(archiveDir + "/**/*", { nodir: true }),
            zipPlugin(rootFolder + ".zip"),
            app.gulp.dest(".")
        );
    } finally {
        await rm(archiveDir, { recursive: true, force: true });
    }
}
