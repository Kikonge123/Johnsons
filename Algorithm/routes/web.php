<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\BabytipsController;
use App\Http\Controllers\AboutusController;
use App\Http\Controllers\WheretobuyController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\FirstpageController;
use App\Http\Controllers\MainController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', function () {
    return view('welcome');
});

// User pages
Route::get('/home', [HomeController::class, 'display'])->name('home');
Route::get('/products', [ProductsController::class, 'displaypage'])->name('products.index');

// Admin page
Route::get('/admin', [AdminController::class, 'displayadmin'])->name('admin.home');

// Create Product
Route::post('/product/add', [AdminController::class, 'addProduct'])
    ->name('products.store');

// Edit Product (display edit form)
Route::get('/product/{id}/edit', [AdminController::class, 'edit'])
    ->name('products.edit');

// Update Product
Route::put('/product/{id}', [AdminController::class, 'update'])
    ->name('products.update');

// Delete Product
Route::delete('/product/{id}', [AdminController::class, 'destroy'])
    ->name('products.destroy');
    
Route::get('/babytips', [BabytipsController::class, 'displaypage'])->name('babytips.index');
Route::get('/aboutus', [AboutusController::class, 'displaypage'])->name('aboutus.index');
Route::get('/wheretobuy', [WheretobuyController::class, 'displaypage'])->name('wheretobuy.index');

Route::get('/impact', [ImpactController::class, 'displaypage'])->name('impact.index');

Route::get('/firstpage', [FirstpageController::class, 'displaypage'])->name('firstpage.index');



Route::get('/', [MainController::class, 'firstpage'])->name('home');

Route::get('/aboutus', [MainController::class, 'aboutus'])->name('aboutus');

Route::get('/babytips', [MainController::class, 'babytips'])->name('babytips');

Route::get('/impact', [MainController::class, 'impact'])->name('impact');

Route::get('/products', [MainController::class, 'products'])->name('products');

Route::get('/wheretobuy', [MainController::class, 'wheretobuy'])->name('wheretobuy');



    