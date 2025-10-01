'use strict';

var argv         = require('minimist')(process.argv.slice(2)),
    async        = require('async'),
    autoprefixer = require('gulp-autoprefixer'),
    concat       = require('gulp-concat'),
    consolidate  = require('gulp-consolidate'),
    cssmin       = require('gulp-cssnano'),
    del          = require('del'),
    fibers       = require('fibers'),
    flatten      = require('gulp-flatten'),
    gulp         = require('gulp'),
    gulpif       = require('gulp-if'),
    iconfont     = require('gulp-iconfont'),
    imagemin     = require('gulp-imagemin'),
    jshint       = require('gulp-jshint'),
    newer        = require('gulp-newer'),
    notify       = require('gulp-notify'),
    npmDist      = require('gulp-npm-dist'),
    plumber      = require('gulp-plumber'),
    rename       = require('gulp-rename'),
    sass         = require('gulp-sass'),
    sourcemaps   = require('gulp-sourcemaps'),
    uglify       = require('gulp-uglify');

var manifest = require('./assets/manifest.json');

// Paths
var paths = manifest.paths;

// Dependencies
var deps = manifest.dependencies;

// CLI options
var enabled = {
  // Disable source maps when `--production`
  maps: !argv.production,
  // Fail styles task on error when `--production`
  failStyleTask: !argv.production,
  // Fail due to JSHint warnings only when `--production`
  failJSHint: !argv.production,
  // Strip debug statments from javascript when `--production`
  stripJSDebug: argv.production
};

// Error notifies
var onError = function(err) {
  var errorTitle = 'Styles';
  if(err.plugin=='gulp-jshint'){
    errorTitle = 'Scripts';
  }
  notify.onError({
    title:    errorTitle,
    subtitle: "Failure!",
    message:  "Error: <%= error.message %>",
    sound:    "Basso"
  })(err);
  this.emit('end');
};

// ### Styles
// `gulp styles` - Compiles, combines, and optimizes project CSS.
// By default this task will only log a warning if a precompiler error is
// raised. If the `--production` flag is set: this task will fail outright.
sass.compiler = require('node-sass');
var sassOptions = {
  fiber: fibers
};
var prefixerOptions = {
  browsers: ['last 2 versions']
};
function styles() {
  if(deps.styles.files.length==0){
    return new Promise(function(resolve, reject) {
      resolve();
    });
  }
  return gulp.src(deps.styles.files)
    .pipe(concat(deps.styles.filename))
    .pipe(gulpif(enabled.failStyleTask,plumber({errorHandler: onError})))
    .pipe(gulpif(enabled.maps,sourcemaps.init()))
    .pipe(sass(sassOptions))
    .pipe(autoprefixer(prefixerOptions))
    .pipe(cssmin())
    .pipe(rename({suffix:'.min'}))
    .pipe(gulpif(enabled.maps,sourcemaps.write('.')))
    .pipe(gulp.dest(paths.dest+paths.styles.dest));
}

// ### Scripts
// `gulp scripts` - Runs JSHint then compiles, combines, and optimizes project JS.
function scripts() {
  //gulp.src(npmDist(), {base:'./node_modules'})
  //  .pipe(gulp.dest('./public'));
  if(deps.scripts.files.length==0){
    return new Promise(function(resolve, reject) {
      resolve();
    });
  }
  return gulp.src(deps.scripts.files)
    .pipe(concat(deps.scripts.filename))
    .pipe(gulpif(enabled.failJSHint,plumber({errorHandler: onError})))
    .pipe(gulpif(enabled.maps,sourcemaps.init()))
    .pipe(jshint())
    .pipe(jshint.reporter('jshint-stylish'))
    .pipe(gulpif(enabled.failJSHint, jshint.reporter('fail')))
    .pipe(uglify())
    .pipe(rename({suffix:'.min'}))
    .pipe(gulpif(enabled.maps,sourcemaps.write('.')))
    .pipe(gulp.dest(paths.dest+paths.scripts.dest));
}

// ### Images
// `gulp images` - Run lossless compression on all the images.
function images() {
  return gulp.src(paths.src+paths.images.src+'*')
    .pipe(newer(paths.dest+paths.images.src))
    .pipe(imagemin({
      progressive: true,
      interlaced: true,
      optimizationLevel: 5,
      svgoPlugins: [{removeUnknownsAndDefaults: false}, {cleanupIDs: false}]
    }))
    .pipe(gulp.dest(paths.dest+paths.images.dest));
}

// ### Fonts
// `gulp fonts` - Grabs all the fonts and outputs them in a flattened directory
// structure. See: https://github.com/armed/gulp-flatten
function fonts() {
  return gulp.src(paths.src+paths.fonts.src+'*')
    .pipe(flatten())
    .pipe(gulp.dest(paths.dest+paths.fonts.dest));
}

// ### Iconfont
// `gulp iconsfont --fontname` - Creates an iconfont from SVG icons.
function iconsfont() {
  var fontName = 'iconfont';
  if(process.argv[3]) {
    fontName = process.argv[3].replace('--','');
  }
  var iconStream = gulp.src([paths.src+paths.iconfont.src+'*.svg'])
    .pipe(iconfont({
      fontName: fontName,
      prependUnicode: false,
      formats: ['ttf', 'eot', 'woff', 'woff2', 'svg'],
      timestamp: Math.round(Date.now()/1000),
      normalize:true,
      fontHeight: 1001
    }));
 
  async.parallel([
    function handleGlyphs (cb) {
      iconStream.on('glyphs', function(glyphs, options) {
        gulp.src(paths.src+paths.iconfont.src+'template.scss')
          .pipe(consolidate('lodash', {
            glyphs: glyphs,
            fontName: fontName,
            fontPath: '../fonts/',
            className: fontName
          }))
          .pipe(rename("_iconsfont.scss"))
          .pipe(gulp.dest(paths.src+paths.styles.src+"common"))
          .on('finish', cb);
      });
    },
    function handleFonts (cb) {
      iconStream
        .pipe(gulp.dest(paths.src+paths.iconfont.dest))
        .on('finish', cb);
    }
  ], function(err, results) {
  });

  return new Promise(function(resolve, reject) {
    resolve();
  });
}

// ### Clean
// `gulp clean` - Deletes the build folder entirely.
function clean() {
  return del([ './dist' ]);
}

// ### Watch
// `gulp watch` - Watch for modified files
function watch() {
  gulp.watch([paths.src + 'styles/**/*'], styles);
  gulp.watch([paths.src + 'scripts/**/*'], scripts);
  gulp.watch([paths.src + 'fonts/**/*'], fonts);
  gulp.watch([paths.src + 'images/**/*'], images);
}

// ### Tasks declaration
exports.clean = clean;
exports.styles = styles;
exports.scripts = scripts;
exports.images = images;
exports.fonts = fonts;
exports.iconsfont = iconsfont;
exports.watch = watch;

// ### Build
// `gulp build` - Run all the build tasks but don't clean up beforehand.
// Generally you should be running `gulp` instead of `gulp build`.
var build = gulp.series(clean, gulp.parallel(styles, scripts, images, fonts));

// ### Gulp
// `gulp` - Run a complete build. To compile for production run `gulp --production`.
gulp.task('default', build);
