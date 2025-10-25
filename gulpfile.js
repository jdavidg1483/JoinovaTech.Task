import path from 'path';
import fs from 'fs';
import * as glob from 'glob';
import { src, dest, watch, series } from 'gulp';
import * as dartSass from 'sass';
import gulpSass from 'gulp-sass';
import terser from 'gulp-terser';
import sharp from 'sharp';

const sass = gulpSass(dartSass);

const paths = {
  scss: 'src/scss/**/*.scss',
  js: 'src/js/**/*.js'
};

// 🟢 Compilar SCSS
export function css(done) {
  src(paths.scss, { sourcemaps: true })
    .pipe(
      sass({
        outputStyle: 'compressed'
      }).on('error', sass.logError)
    )
    .pipe(dest('./public/build/css', { sourcemaps: '.' }));
  done();
}

// 🟢 Minificar JS
export function js(done) {
  src(paths.js)
    .pipe(terser())
    .pipe(dest('./public/build/js'));
  done();
}

// 🟢 Optimizar imágenes
export async function imagenes(done) {
  const srcDir = './src/img';
  const buildDir = './public/build/img';

  // glob v11 devuelve una promesa directamente
  const images = await glob('./src/img/**/*', { nodir: true });

  for (const file of images) {
    const relativePath = path.relative(srcDir, path.dirname(file));
    const outputSubDir = path.join(buildDir, relativePath);
    procesarImagenes(file, outputSubDir);
  }

  done();
}

function procesarImagenes(file, outputSubDir) {
  if (!fs.existsSync(outputSubDir)) {
    fs.mkdirSync(outputSubDir, { recursive: true });
  }

  const baseName = path.basename(file, path.extname(file));
  const extName = path.extname(file).toLowerCase();

  if (extName === '.svg') {
    const outputFile = path.join(outputSubDir, `${baseName}${extName}`);
    fs.copyFileSync(file, outputFile);
  } else {
    const options = { quality: 80 };
    const outputFileWebp = path.join(outputSubDir, `${baseName}.webp`);
    const outputFileAvif = path.join(outputSubDir, `${baseName}.avif`);

    sharp(file).webp(options).toFile(outputFileWebp);
    sharp(file).avif(options).toFile(outputFileAvif);
  }
}

// 🟢 Modo desarrollo
export function dev() {
  watch(paths.scss, css);
  watch(paths.js, js);
  watch('src/img/**/*', imagenes);
}

// 🟢 Tareas principales
export default series(js, css, imagenes, dev);
export const build = series(js, css, imagenes);
