const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management (Laravel Mix 6 + Vue 2 + Tailwind CSS)
 |--------------------------------------------------------------------------
 */

mix.js('resources/js/app.js', 'public/js')
   .vue({ version: 2 })
   .postCss('resources/css/app.css', 'public/css', [
       require('tailwindcss'),
       require('autoprefixer'),
   ]);

if (mix.inProduction()) {
    mix.version();
}
