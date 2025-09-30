<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('pages.home');
});

// single route with controller
// Route::post('/view-product',[ProductController::class,'view']);
// Route::post('/update-product',[ProductController::class,'update']);
// Route::post('/delete-product',[ProductController::class,'delete']);
// Route::post('/search-product',[ProductController::class,'search']);
// Route::post('/detail-product',[ProductController::class,'detail']);

// route group with controller
// Route::controller(ProductController::class)->group(function () {
//     Route::get('/view-product','view');
//     Route::get('/update-product','update');
//     Route::get('/delete-product','delete');
//     Route::get('/search-product','search');
//     Route::get('/detail-product','detail');
// });


Route::controller(ProductController::class)->group(function(){
    Route::get('/view-product','viewProduct')->name('view');
    Route::get('/show-form-product','showForm')->name('showForm');
    Route::post('/add-product','addProduct')->name('addProduct');
    Route::get('/delete-product/{id}','deleteProduct');
    Route::get('/show-form-edit-product/{product}','showFormEdit')->name('showEdit');
});
// Route::resource('products', ProductController::class);