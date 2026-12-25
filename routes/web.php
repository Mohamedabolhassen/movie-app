<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ActorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReviewController;

// Route::get('/', function () {
//     return view('pages.home');
// })->name('home');


Route::get('/',[MovieController::class,'index'])->name('home');


Route::get('/actors', function () {
    return view('pages.actors');
})->name('actors');



Route::get('/my-reviews', function () {
    return view('pages.my-reviews');
})->name('my-reviews');



Route::middleware('guest')->group(function () {
Route::get('/login', [AuthController::class, 'showLogin',])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

});



Route::post('/review/{movie}', [ReviewController::class, 'store'])->middleware('auth')->name('review.movie');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');



Route::get('/actors/{actor}', [ActorController::class, 'show'])->name('actors.show');


Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::post('/movies', [MovieController::class, 'store'])->middleware('auth')->name('movies.store');


// Route::get('/')