<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;

// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/{locale}', function (string $locale) {
//     if (! in_array($locale, ['en', 'es', 'fr'])) {
//         abort(400);
//     }

//     App::setLocale($locale);

//     return view('welcome');
// });


// Route::get('/home', function () {
//     return view('front.home');
// });

Route::get('/', function (Request $request) {

    return view('front.home');
});




// Route::get('/', function (Request $request) {

//     $lang = $request->language ?? 'en';  

//     if (!in_array($lang, ['en', 'es', 'fr'])) {
//         abort(400, 'Invalid language.');
//     }

//     App::setLocale($lang);

//     return view('welcome');
// })->name('site.home');

