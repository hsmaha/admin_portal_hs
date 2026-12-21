const mix = require('laravel-mix')
const tailwindcss = require('tailwindcss')
const path = require('path')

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

mix.js('resources/js/app.js', 'public/js')
  .webpackConfig({
    resolve: {
      extensions: ['.js', '.vue'],
      alias: {
        '@': path.resolve(__dirname, 'resources/js/src'),
        '@assets': path.resolve(__dirname, 'resources/assets'),
        '@sass': path.resolve(__dirname, 'resources/sass')
      }
    },
    output: {
      // contenthash in the file name => browser always loads the fresh chunk after a rebuild
      chunkFilename: 'js/chunks/[name].[contenthash:8].js',
      // delete stale chunk files on every build/rebuild; keep everything else in public/ untouched
      clean: {
        keep: (asset) => !asset.replace(/\\/g, '/').startsWith('js/chunks/')
      }
    }
  })
  .sass('resources/sass/app.scss', 'public/css').options({
    postCss:[require('autoprefixer')]
  }).vue()
  .postCss('resources/assets/css/main.css', 'public/css', [tailwindcss('tailwind.js')])
  .copy('node_modules/vuesax/dist/vuesax.css', 'public/css/vuesax.css') // Vuesax framework css
  .copy('resources/assets/css/iconfont.css', 'public/css/iconfont.css') // Feather Icon Font css
  .copyDirectory('resources/assets/fonts', 'public/fonts') // Feather Icon fonts
  .copyDirectory('node_modules/material-icons/iconfont', 'public/css/material-icons') // Material Icon fonts
  .copyDirectory('node_modules/material-icons/iconfont/material-icons.css', 'public/css/material-icons/material-icons.css') // Material Icon fonts css
  .copy('node_modules/prismjs/themes/prism-tomorrow.css', 'public/css/prism-tomorrow.css') // Prism Tomorrow theme css
  .copyDirectory('resources/assets/images', 'public/images') // Copy all images from resources to public folder
// version in every mode (watch/dev/prod) so mix('js/app.js') gets a new ?id= after each rebuild
mix.version()
mix.setPublicPath('public')
