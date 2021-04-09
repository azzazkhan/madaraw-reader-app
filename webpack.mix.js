const mix = require('laravel-mix')

// For Owl Carousel
mix.webpackConfig(webpack => {
  return {
    plugins: [
      new webpack.ProvidePlugin({
        $: 'jquery',
        jQuery: 'jquery',
        'window.jQuery': 'jquery'
      })
    ]
  }
})

mix
  .js('resources/js/app.js', 'public/assets/js')
  .vue()
  .sass('resources/sass/app.scss', 'public/assets/css')

mix
  .sass('resources/sass/bootstrap.scss', 'public/assets/css')
  .sass('resources/sass/fontawesome.scss', 'public/assets/css')
  .sass('resources/sass/animate.scss', 'public/assets/css')

mix.postCss('resources/css/tailwind.css', 'public/assets/css', [
  require('@tailwindcss/jit'),
  require('autoprefixer')
])
