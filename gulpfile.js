const { src, dest, watch, series, parallel } = require('gulp');

// html
const htmlBeautify = require("gulp-html-beautify"); // html整形

// scss
const sass = require('gulp-sass')(require('sass'));
const plumber = require("gulp-plumber");    // エラーが発生しても強制終了させない
const notify = require("gulp-notify");      // エラー発生時のアラート出力
const postcss = require("gulp-postcss");    // PostCSS利用
const cssnext = require("postcss-cssnext")  // CSSNext利用
const cleanCSS = require("gulp-clean-css"); // 圧縮
const rename = require("gulp-rename");      // ファイル名変更
const sourcemaps = require("gulp-sourcemaps");  // ソースマップ作成
const mqpacker = require('css-mqpacker');     //メディアクエリをまとめる

// js
const babel = require("gulp-babel");
const uglify = require("gulp-uglify");
const concat = require("gulp-concat");
const eslint = require("gulp-eslint");

// 画像圧縮
const imagemin = require("gulp-imagemin");
const mozjpeg = require("imagemin-mozjpeg");
const pngquant = require("imagemin-pngquant");

// ファイル監視
const browserSync = require("browser-sync").create();;
const connectSSI = require('connect-ssi');

// ファイル削除
const del = require("del");

//postcss-cssnext ブラウザ対応条件 prefix 自動付与
const browsers = [
    'last 2 versions',
    '> 5%',
    'ie >= 11',
    'ios >= 8',
    'and_chr >= 5',
    'Android >= 5',
];

//参照元パス
const srcPath = {
    html: 'src/**/*.html',
    css: 'src/assets/scss/**/**.scss',
    js: 'src/assets/js/**/**.js',
    img: 'src/assets/img/**/*',
    jsVendor: [
        'node_modules/jquery/dist/jquery.min.js',
        'node_modules/slick-carousel/slick/slick.min.js',
        'node_modules/velocity-animate/velocity.min.js',
        'node_modules/jquery-match-height/jquery.matchHeight.js',
        'node_modules/sticky-sidebar/dist/jquery.sticky-sidebar.min.js'
    ],
    copy: [
        'src/**/*',
        'src/**/.htaccess',
        '!src/**/scss/**',
        '!src/**/wp/**'
    ]
}

//出力先パス
const destPath = {
    css: 'dist/assets/css/',
    js: 'dist/assets/js/',
    img: 'dist/assets/img/',
    html: 'dist/',
    copy: 'dist/'
}

//削除対象パス
const delPath = [
    'dist/**/*',
    '!dist/.git/**',
    '!dist/wp/**'
];

// distの中を削除
const clean = (done) => {
    del(delPath);
    done();
}

// copy
const copy = () => {
    return src(srcPath.copy) //コンパイル元
        .pipe(dest(destPath.copy)) //コンパイル先
}

// html
const html = () => {
    return src(srcPath.html) //コンパイル元
        .pipe(htmlBeautify({
            indent_size: 2,
            indent_with_tabs: true,
        }))
        .pipe(dest(destPath.html)) //コンパイル先
}

// sass
const cssSass = () => {
    return src(srcPath.css) //コンパイル元
        .pipe(sourcemaps.init())//gulp-sourcemapsを初期化
        .pipe(
            plumber(  //エラーが出ても処理を止めない
                {
                    errorHandler: notify.onError('Error:<%= error.message %>')
                    //エラー出力設定
                }
            )
        )
        .pipe(sass({ outputStyle: 'expanded' }))
        //.pipe(postcss([mqpacker()])) // メディアクエリを圧縮
        .pipe(postcss([cssnext({
            browsers: browsers,
            features: {
                customProperties: {
                    warnings: false
                }
            }
        })
        ]))//cssnext
        .pipe(sourcemaps.write('/maps'))  //ソースマップの出力
        .pipe(dest(destPath.css))         //コンパイル先
        .pipe(browserSync.stream())
        .pipe(cleanCSS()) // CSS圧縮
        .pipe(
            rename({
                extname: '.min.css' //.min.cssの拡張子にする
            })
        )
}

//画像圧縮（デフォルトの設定）
const imgImagemin = () => {
    return src(srcPath.img)
        .pipe(
            imagemin(
                [
                    pngquant({
                        quality: [0.6, 0.7]
                    }),
                    mozjpeg({
                        quality: 80
                    })
                ],
                {
                    verbose: true
                }
            )
        )
        .pipe(dest(destPath.img))
}

// js vendor
const jsVendor = () => {
    return src(srcPath.jsVendor)
        .pipe(concat('vendor.js'))
        .pipe(uglify()) // js圧縮
        .pipe(dest(destPath.js))
}

// js esLint
const esLint = () => {
    return src(srcPath.js)
        .pipe(
            plumber(//エラーが出ても処理を止めない
                {
                    errorHandler: notify.onError('Error: <%= error.message %>')
                }
            )
        )
        .pipe(eslint())
        .pipe(eslint.format())
        .pipe(eslint.failOnError())
        .pipe(uglify())
        .pipe(dest(destPath.js))
}

// babelのトランスパイル、jsの圧縮
const jsBabel = () => {
    return src(srcPath.js)
        .pipe(
            plumber(//エラーが出ても処理を止めない
                {
                    errorHandler: notify.onError('Error: <%= error.message %>')
                }
            )
        )
        .pipe(babel({
            presets: ['@babel/preset-env']  // gulp-babelでトランスパイル
        }))
        .pipe(dest(destPath.js))
        .pipe(uglify()) // js圧縮
        .pipe(
            rename(
                { extname: '.min.js' }
            )
        )
        .pipe(dest(destPath.js))
}

// ローカルサーバー立ち上げ、ファイル監視と自動リロード
const browserSyncFunc = () => {
    browserSync.init(browserSyncOption);
}
const browserSyncOption = {
    server: {
        baseDir: "./dist/",
        index: "index.html",
        middleware: [
            connectSSI({
                ext: '.html',
                baseDir: "./dist/"
            })
        ]
    },
    open: true,
    reloadOnRestart: true,
}

// リロード
const browserSyncReload = (done) => {
    browserSync.reload();
    done();
}

// ファイル監視
const watchFiles = () => {
    watch(srcPath.copy, series(copy, browserSyncReload))
    watch(srcPath.html, series(html, browserSyncReload))
    watch(srcPath.css, series(cssSass))
    watch(srcPath.img, series(imgImagemin, browserSyncReload))
    watch(srcPath.jsVendor, series(jsVendor, browserSyncReload))
    watch(srcPath.js, series(esLint, browserSyncReload))
    watch(srcPath.js, series(jsBabel, browserSyncReload))
}

// build & watch command: gulp
exports.default = series(series(clean, copy, html, cssSass, jsVendor, esLint, jsBabel), parallel(watchFiles, browserSyncFunc));

// build command: gulp build
exports.build = series(clean, copy, html, cssSass, jsVendor, esLint, jsBabel);

// build command: gulp prod
exports.prod = series(clean, copy, html, cssSass, jsVendor, esLint, jsBabel, imgImagemin);

// clean command: gulp clean
exports.clean = series(clean);

// watch command: gulp watch
exports.watch = series(parallel(watchFiles, browserSyncFunc));
