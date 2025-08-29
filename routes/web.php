<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    //--------- Routes of profile controller
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //---------

    //--------- Routes of post controller
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/add', [PostController::class, 'add'])->name('posts.add');
    Route::post('/posts/save', [PostController::class, 'save'])->name('posts.save');
    Route::get('/posts/{id}', [PostController::class, 'view'])->name('posts.view');
    Route::get('/posts/downloadFile/{id}', [PostController::class, 'downloadFile'])->name('posts.downloadFile');
    Route::get('/posts/edit/{id}', [PostController::class, 'edit'])->name('posts.edit');
    Route::get('/posts/delete/{id}', [PostController::class, 'delete'])->name('posts.delete');
    Route::put('/posts/update/{id}', [PostController::class, 'update'])->name('posts.update');
    //---------

    //---------Routes of category controller
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/add', [CategoryController::class, 'add'])->name('categories.add');
    Route::get('/categories/delete/{id}', [CategoryController::class, 'delete'])->name('categories.delete');
    Route::get('/categories/edit/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::get('/categories/{id}', [CategoryController::class, 'view'])->name('categories.view');
    Route::put('/categories/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/save', [CategoryController::class, 'save'])->name('categories.save');
    //---------
});


require __DIR__.'/auth.php';
