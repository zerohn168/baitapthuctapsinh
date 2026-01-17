<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuthController;

// Home page
Route::get('/', function () {
    if (Auth::check()) {
        // Redirect dựa trên role
        return Auth::user()->role === 'admin' 
            ? redirect()->route('chat.admin.dashboard')
            : redirect()->route('chat.customer');
    }
    return view('home');
})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login.form');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register.form');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Set login route for auth redirect
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

route::get('product', [ProductController::class, 'index']);
route::get('product/{id}', [ProductController::class, 'index']);

// Chat Routes
Route::middleware(['auth'])->group(function () {
    // Test chat (simple mode without WebSocket)
    Route::get('/chat/test', [ChatController::class, 'testChat'])->name('chat.test');
    
    // View messages saved in DB
    Route::get('/chat/messages-db', [ChatController::class, 'viewMessagesDb'])->name('chat.messages-db');
    
    // Customer chat routes
    Route::get('/chat', [ChatController::class, 'customerChat'])->name('chat.customer');
    
    // Admin chat routes
    Route::get('/admin/chat', [ChatController::class, 'adminDashboard'])->name('chat.admin.dashboard');
    Route::get('/admin/chat/{conversationId}', [ChatController::class, 'adminChat'])->name('chat.admin');
    
    // API routes for chat
    Route::post('/chat/send/{conversationId}', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/messages/{conversationId}', [ChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/close/{conversationId}', [ChatController::class, 'closeConversation'])->name('chat.close');
    Route::get('/api/conversations', [ChatController::class, 'getConversations'])->name('chat.conversations');
});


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