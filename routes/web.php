<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\User\CommentController;
use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;


// user
Route::get('/', [HomeController::class, 'index'])->name('user.home');
Route::get('/blogs', [HomeController::class, 'blogs'])->name('user.blogs');
Route::get('/blog/{id}', [HomeController::class, 'blog'])->name('user.blog');

Route::post('/comment/store', [CommentController::class, 'store'])->name('user.comment_store')->middleware(['auth', 'verified']);
Route::get('/comment/destroy/{id}', [CommentController::class, 'destroy'])->name('user.comment_destroy')->middleware(['auth', 'verified']);
Route::post('/comment/update/{id}', [CommentController::class, 'update'])->name('user.comment_update')->middleware(['auth', 'verified']);
// admin
Route::get('/admin/blog/list', [BlogController::class, 'index'])->name('admin.blog_list')->middleware(['auth', 'verified']);
Route::get('/admin/get/blog/list', [BlogController::class, 'get_blog_list'])->name('admin.get_blog_list')->middleware(['auth', 'verified']);
Route::get('/admin/blog/new', [BlogController::class, 'create'])->name('admin.blog_create')->middleware(['auth', 'verified']);
Route::post('/admin/blog/store', [BlogController::class, 'store'])->name('admin.blog_store')->middleware(['auth', 'verified']);
Route::get('/admin/blog/edit/{id}', [BlogController::class, 'edit'])->name('admin.blog_edit')->middleware(['auth', 'verified']);
Route::post('/admin/blog/update/{id}', [BlogController::class, 'update'])->name('admin.blog_update')->middleware(['auth', 'verified']);
Route::get('/admin/blog/destroy/{id}', [BlogController::class, 'destroy'])->name('admin.blog_destroy')->middleware(['auth', 'verified']);


require __DIR__.'/auth.php';
