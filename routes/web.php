<?php

use App\Http\Controllers\BannerController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->prefix('admin')->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
});

Route::middleware(['auth'])->prefix('admin')->group(function(){
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/edit/{category}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/category/edit/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::post('/category-delete', [CategoryController::class, 'destroy'])->name('category.delete');


    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product', [ProductController::class, 'store'])->name('product.store');
    Route::post('/product-delete', [ProductController::class, 'destroy'])->name('product.delete');
    Route::get('/product/edit/{product}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/edit/{product}', [ProductController::class, 'update'])->name('product.update');

    Route::post('/product/homepage', [ProductController::class, 'homepagecheck'])->name('product.homepagecheck');

    Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog', [BlogController::class, 'store'])->name('blog.store');
    Route::post('/blog-delete', [BlogController::class, 'destroy'])->name('blog.delete');
    Route::get('/blog/edit/{blog}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::post('/blog/edit/{blog}', [BlogController::class, 'update'])->name('blog.update');

    Route::get('/banner', [BannerController::class, 'index'])->name('banner.index');
    Route::get('/banner/create', [BannerController::class, 'create'])->name('banner.create');
    Route::post('/banner', [BannerController::class, 'store'])->name('banner.store');
    Route::post('/banner-delete', [BannerController::class, 'destroy'])->name('banner.delete');
    Route::get('/banner/edit/{banner}', [BannerController::class, 'edit'])->name('banner.edit');
    Route::post('/banner/edit/{banner}', [BannerController::class, 'update'])->name('banner.update');

    Route::get('/career', [CareerController::class, 'index'])->name('career');
    Route::post('/career/store', [CareerController::class, 'store'])->name('career.store');
    Route::get('/career/edit', [CareerController::class, 'edit'])->name('career.edit');
    Route::post('/career/delete', [CareerController::class, 'delete'])->name('career.delete');

    Route::get('/career/job-applications', [CareerController::class, 'job_applications'])->name('career.job_applications');
    Route::post('/career/job-applications/delete', [CareerController::class, 'delete_application'])->name('career.delete_application');

});

require __DIR__.'/auth.php';

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/products/{category?}', [HomeController::class, 'product'])->name('product');
Route::get('/product/{category?}/{slug?}', [HomeController::class, 'product_details'])->name('product_details');

Route::get('/blogs', [HomeController::class, 'blogs'])->name('blogs');
Route::get('/blog/{url?}', [HomeController::class, 'blogs_details'])->name('blogs_details');

Route::get('/careers', [CareerController::class, 'career_front'])->name('career_front');
Route::post('/careers/apply-job', [CareerController::class, 'applyJob'])->name('applyJob');
