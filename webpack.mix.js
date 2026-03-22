const mix = require('laravel-mix');
require('laravel-mix-alias');
require('laravel-mix-purgecss');
const ExtractTextPlugin = require('extract-text-webpack-plugin');
/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */


mix.alias({
  '@': '/resources/js',
  '~': '/resources/sass',
});

mix.js('resources/js/app.js', 'public/js');
mix.sass('resources/sass/app.scss', 'public/css')
    .options({
          processCssUrls: false
           });
    // .purgeCss();

if (mix.inProduction()) {
  mix.version();
}
