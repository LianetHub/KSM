import fs from "fs";
import fonter from "gulp-fonter";
import ttf2woff2 from "gulp-ttf2woff2";

export const otf2ttf = () => {
    return app.gulp
        .src(`${app.path.srcFolder}/fonts/*.otf`, {})
        .pipe(
            app.plugins.plumber(
                app.plugins.notify.onError({
                    title: "FONTS",
                    message: "Error: <%= error.message %>",
                })
            )
        )
        .pipe(
            fonter({
                formats: ["ttf"],
            })
        )
        .pipe(app.gulp.dest(`${app.path.srcFolder}/fonts/`));
};

export const ttfToWoff = () => {
    return app.gulp
        .src(`${app.path.srcFolder}/fonts/*.ttf`, {})
        .pipe(
            app.plugins.plumber(
                app.plugins.notify.onError({
                    title: "FONTS",
                    message: "Error: <%= error.message %>",
                })
            )
        )
        .pipe(
            fonter({
                formats: ["woff"],
            })
        )
        .pipe(app.gulp.dest(`${app.path.build.fonts}`))
        .pipe(app.gulp.src(`${app.path.srcFolder}/fonts/*.ttf`))
        .pipe(ttf2woff2())
        .pipe(app.gulp.dest(`${app.path.build.fonts}`));
};
export const copyWoff = () => {
    return app.gulp
        .src(`${app.path.srcFolder}/fonts/*.woff`)
        .pipe(app.gulp.dest(`${app.path.build.fonts}`))
        .pipe(app.gulp.src(`${app.path.srcFolder}/fonts/*.woff2`))
        .pipe(app.gulp.dest(`${app.path.build.fonts}`));
};

export async function fontsStyle() {
    const source = app.path.srcFolder + "/fonts";
    const names = (await fs.promises.readdir(source))
        .filter(file => /\.(ttf|woff2?)$/i.test(file))
        .map(file => file.replace(/\.[^.]+$/, ""));
    const order = ["icons", "KSM-Bold", "KSM-Regular", "KSM-Medium"];
    const weights = { thin: 100, extralight: 200, light: 300, book: 350,
        medium: 500, semibold: 600, demi: 600, bold: 700, extrabold: 800, heavy: 800, black: 900 };
    const priority = name => order.includes(name) ? order.indexOf(name) : order.length;
    const css = [...new Set(names)].sort((a,b) => priority(a) - priority(b) || a.localeCompare(b))
        .map(name => {
            const [family, weight = "regular"] = name.split("-");
            const urls = ["woff2", "woff"].filter(ext => fs.existsSync(app.path.build.fonts + name + "." + ext))
                .map(ext => `url("../fonts/${name}.${ext}") format("${ext}")`);
            return `@font-face {
    font-family: '${family}';
    font-display: swap;
    src: ${urls.join(", ")};
    font-weight: ${weights[weight.toLowerCase()] || 400};
    font-style: normal;
}
`;
        }).join("");
    const file = app.path.srcFolder + "/scss/fonts.scss";
    if (!fs.existsSync(file) || fs.readFileSync(file, "utf8") !== css) await fs.promises.writeFile(file, css);
}
