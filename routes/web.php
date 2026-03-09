<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Sistem Informasi - Route";
});
Route::get('/well', function(){return view('welcom');});
Route::get('/posts',[PostController::class, 'index'])->name('post');