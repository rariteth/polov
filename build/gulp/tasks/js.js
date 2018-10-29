// es6 polyfill
require('babel-polyfill');

var gulp = require('gulp');
var plumber = require('gulp-plumber');
var gulpif = require('gulp-if');
var concat = require('gulp-concat');
var uglify = require('gulp-uglify');
var maps = require('gulp-sourcemaps');
var argv = require('yargs').argv;
var del = require('del');
var bro = require('gulp-bro');
var babelify = require('babelify');
var babel_preset_env = require('babel-preset-env');
var babel_preset_stage_0 = require('babel-preset-stage-0');

var config = require('../config');

gulp.task('js', function() {
  return gulp.src(config.js.src)
    .pipe(plumber())
    .pipe(maps.init())
    .pipe(gulpif(!argv['vendor'], bro({ transform: [babelify.configure({
      presets: [babel_preset_env, babel_preset_stage_0]
    })]})))
    .pipe(gulpif(!argv.debug, uglify()))
    .pipe(gulpif(argv['vendor'], concat('vendor.js')))
    .pipe(gulpif(!argv['vendor'], concat('common.js')))
    .pipe(maps.write('.'))
    .pipe(gulp.dest(config.js.dest));
});
