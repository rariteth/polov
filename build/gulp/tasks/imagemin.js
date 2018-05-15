// es6 polyfill
require('babel-polyfill');

var gulp = require('gulp');
var plumber = require('gulp-plumber');
var imagemin = require('gulp-imagemin');

var config = require('../config');

gulp.task('imagemin', function() {
  console.log(config.images.path);
  return gulp.src(config.images.path + '*')
    .pipe(imagemin())
    .pipe(gulp.dest(config.images.path));
});
