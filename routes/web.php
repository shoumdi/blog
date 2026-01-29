<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Route::resource('admin/categories',CategoryController::class);
// Route::resource('admin/posts',CategoryController::class);
// Route::resource('categories/category={category}',CategoryController::class);

Route::get('/admin/categories/create', [CategoryController::class, 'create']);
Route::put('/admin/categories/edit', [CategoryController::class, 'edit']);
Route::get('/admin/categories/', [CategoryController::class, 'index'])->name('admin.categories');;
Route::post('/admin/categories/', [CategoryController::class, 'store'])->name('admin.categories');;
Route::put('/admin/categories/', [CategoryController::class, 'update'])->name('admin.categories');;
Route::delete('/admin/categories/', [CategoryController::class, 'destroy'])->name('admin.categories');

Route::get('/admin/posts/create', [PostController::class, 'create']);
Route::put('/admin/posts/edit', [PostController::class, 'edit']);
Route::get('/admin/posts/', [PostController::class, 'index'])->name('admin.posts');;
Route::post('/admin/posts/', [PostController::class, 'store'])->name('admin.posts');;
Route::put('/admin/posts/', [PostController::class, 'update'])->name('admin.posts');;
Route::delete('/admin/posts/', [PostController::class, 'destroy'])->name('admin.posts');

Route::get('/user/posts',[PostController::class,'userIndex']);
// Route::get('/user/categories/{category}',[CategoryController::class,'show']);