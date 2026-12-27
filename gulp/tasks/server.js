export function server(done) {
    if (!process.env.BITRIX_URL) return done();
    app.plugins.browsersync.init({
        proxy: process.env.BITRIX_URL,
        notify: false,
        open: false,
        port: 3000
    }, err => done(err));
}
