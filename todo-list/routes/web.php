<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
Route::get('/', function () {
    return view('welcome');
});
// Route::get('/home', function () {
//     return ('Bonjour Laravel');
// });
// Route::get('/acceuil', function () {
//     return view('acceuil');
// });
Route::get('/test', [TestController::class, 'index']);
Route::get('/accueil', function ($name='yasmine') {
    return('bienvenue ' . $name);
})->name('home');

Route::get('/controller/{name}', [TestController::class, 'greet'])->name('controller.greet');
Route::get('/profile/{id}/{age}', function ($id=12, $age=20) {
    return "l'utilisateur " . $id . " a " . $age;
})->where(['id'=>'[0-9]+', 'age'=>'[0-9]+']);
Route::get('/article/{id}', function ($id=1) {
    return "vous consultez l'article " . $id;
});
Route::get('/posts', [App\Http\Controllers\PostController::class, 'index']);