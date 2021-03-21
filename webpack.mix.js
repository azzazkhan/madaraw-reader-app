const mix = require("laravel-mix");

mix
  .js("resources/js/app.js", "public/assets/js")
  .vue()
  .sass("resources/sass/app.scss", "public/assets/css");

mix
  .sass("resources/sass/bootstrap.scss", "public/assets/css")
  .sass("resources/sass/fontawesome.scss", "public/assets/css")
  .sass("resources/sass/animate.scss", "public/assets/css")
  .sass("resources/sass/owl.carousel.scss", "public/assets/css")
  .sass("resources/sass/owl.theme.default.scss", "public/assets/css")
  .sass("resources/sass/owl.theme.green.scss", "public/assets/css")

mix.postCss("resources/css/tailwind.css", "public/assets/css", [
  require("tailwindcss")
]);
