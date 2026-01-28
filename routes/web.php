<?php

use App\Http\Controllers\CategoryController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::all();
    return view('categories_managment',compact('categories'));
});

Route::resource('/categories',CategoryController::class);
