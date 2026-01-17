<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\EmailLogController;

route::get('product', [ProductController::class, 'index'])->name('product');
route::get('product/{id}', [ProductController::class, 'index'])->name('product.show');

// Routes đăng ký
route::get('/register', [RegisterController::class, 'create'])->name('register');
route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Routes đăng nhập
route::get('/login', [LoginController::class, 'create'])->name('login');
route::post('/login', [LoginController::class, 'store'])->name('login.store');
route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Routes email logs
route::get('/email-logs', [EmailLogController::class, 'index'])->name('email-logs.index');
route::get('/email-logs/dashboard', [EmailLogController::class, 'dashboard'])->name('email-logs.dashboard');
route::get('/email-logs/{emailLog}', [EmailLogController::class, 'show'])->name('email-logs.show');

// Routes home
route::get('/home', function () {
    return view('home');
})->name('home');

route::get('/', function () {
    return view('welcome');
})->name('welcome');






// Route::get('/', function () {
//     return view('welcome');
// });
// route::get('/user', function () {
//     return 'Hello, World!';
// });
// route::get('/ngu', function () {
//     return ['Hello, World!', 'Hello, Vietnam!', 'Hello, Laravel!'];
// });
// route::get('/something', function () {
//    return redirect('/user');
// });