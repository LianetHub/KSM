import webp from "gulp-webp";
import imagemin from "gulp-imagemin";

function originals() {
    let stream = app.gulp.src(app.path.src.images);
    if (app.isDev) stream = stream.pipe(app.plugins.newer(app.path.build.images));
    if (app.isBuild) stream = stream.pipe(imagemin());
    return stream.pipe(app.gulp.dest(app.path.build.images));
}

function variants() {
    let stream = app.gulp.src(app.path.src.raster);
    if (app.isDev) stream = stream.pipe(app.plugins.newer({ dest: app.path.build.images, ext: ".webp" }));
    return stream
        .pipe(webp())
        .pipe(app.gulp.dest(app.path.build.images));
}

function vectors() {
    return app.gulp.src(app.path.src.svg).pipe(app.gulp.dest(app.path.build.images));
}

export function images(done) {
    app.gulp.parallel(originals, variants, vectors)(done);
}

export const favicon = () => app.gulp.src(app.path.src.favicon)
    .pipe(app.gulp.dest(app.path.build.favicon));
