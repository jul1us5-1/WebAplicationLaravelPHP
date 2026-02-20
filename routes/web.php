<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
//PAGINA PRINCIPAL
Route::get('/', function () {
    return view('login'); // OJO: Tienes que tener el archivo login.blade.php
})->middleware('guest')->name('login');

// 2. EL PROCESO DE LOGIN (POST)
// Cambié la URL de '/login_backend' a '/login'. Es más limpio y estándar.
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.submit');
Route::post('/login/guest', [LoginController::class, 'loginAsGuest'])->name('login.guest');

//Activation process
Route::get('/register', function(){
    return view('register');
})->middleware('guest')->name('register.form');

Route::post('/register', [RegisterController::class, 'store'])->name('register.submit');

Route::view('/activation-sent', 'auth.verify-notice')->name('activation.notice');
Route::get('/activation/{token}', [RegisterController::class, 'activate'])->name('activation.process');




// GRUPO PRIVADO (Solo gente logueada, incluye al Invitado 9999)
Route::middleware(['auth'])->group(function () {

    // 1. DASHBOARD: Accesible para TODOS los logueados (Reales e Invitados)
    Route::get('/dashboard', [PostsController::class, 'show'])->name('dashboard');

    // 2. LOGOUT: Accesible para todos
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // 3. PERFIL: Accesible para usuarios, PERO con validación interna
    // El middleware 'auth' lo deja pasar, pero el Controlador lo detiene si es ID 9999
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');

    Route::get('/profile/edit',[ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/edit/update',[ProfileController::class, 'update'])->name('profile.update');

    //4. Procesar posts
    Route::post('/post/update',[PostsController::class, 'process'])->name('process.post');
    Route::delete('/post/{id}',[PostsController::class, 'destroy'])->name('posts.destroy');

    //5. Procesar comentarios
    Route::post('/post/comments/update',[CommentController::class, 'process'])->name('process.coments');

    //6. Procesar likes
    Route::post('/post/{id}/like',[LikeController::class, 'addOrRemove'])->name('likes.toggle');
});