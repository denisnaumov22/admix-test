const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const plumber = require('gulp-plumber');
const notify = require('gulp-notify');
const autoprefixer = require('gulp-autoprefixer');

const onError = function (err) {
    notify.onError({
        title: 'SASS Compile Error',
        message: err.messageOriginal || err.message,
        sound: 'Funk'
    })(err);
    this.emit('end');
};

gulp.task('styles-theme', function () {
    return gulp.src(['./scss/*.scss', './scss/pages/*.scss', './scss/blocks/*.scss'])
        .pipe(plumber({ errorHandler: onError }))
        .pipe(sass()) //
        .pipe(autoprefixer())
        .pipe(gulp.dest('./css/'));
});

gulp.task('watch', function () {
    gulp.watch('scss/**/*.+(scss|sass)', gulp.parallel('styles-theme'));
});

gulp.task('styles', gulp.series('styles-theme'));
gulp.task('default', gulp.parallel('watch', 'styles'));