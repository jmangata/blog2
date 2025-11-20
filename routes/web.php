<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('posts.index'); // Redirige vers les posts
});
Route::middleware('auth')->group(function () {
    
    // Dashboard optionnel
    Route::get('/dashboard', [PostController::class, 'index'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::post('/posts/{post}', [CommentController::class, 'store'])->name('comments.store');


    

});
// Page publique des posts
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
require __DIR__.'/auth.php';
