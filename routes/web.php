<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});


Route::get('/panel', function(){
    return view('admin.panel');
});

Route::get('/login', [userController::class , 'sing_page']);
Route::post('/user/store', [userController::class , 'store']);
Route::post('/user/sign_in', [userController::class , 'sign_in']);
Route::get('/user/logout', [userController::class , 'logout']);
Route::get('/user/check', [userController::class , 'check']);

Route::get('/user/create', [userController::class , 'create']);
Route::post('/user/insert_user', [userController::class , 'insert_user']);
Route::get('/user/list', [userController::class , 'list']);
Route::get('/user/delete/{id}', [userController::class , 'delete']);
Route::get('/user/edit/{id}', [userController::class , 'edit']);
Route::post('/user/update', [userController::class , 'update']);
Route::get('/user/back', [userController::class , 'back']);
Route::post('/user/search', [userController::class , 'search']);


Route::get('/category/create' , [CategoryController::class , 'create']);
Route::post('/category/store' , [CategoryController::class , 'store']);
Route::get('/category/list' , [CategoryController::class , 'list']);
Route::get('/category/delete/{id}' , [CategoryController::class , 'delete']);
Route::get('/category/edit/{id}' , [CategoryController::class , 'edit']);
Route::post('/category/update' , [CategoryController::class , 'update']);
Route::post('/category/search' , [CategoryController::class , 'search']);
Route::get('/category/back', [CategoryController::class , 'back']);


Route::get('/product/create' , [ProductController::class , 'create']);
Route::post('/product/store' , [productController::class , 'store']);
Route::get('/product/list' , [productController::class , 'list']);
Route::get('/product/delete/{id}' , [productController::class , 'delete']);
Route::get('/product/edit/{id}' , [productController::class , 'edit']);
Route::post('/product/update' , [productController::class , 'update']);
Route::post('/product/search' , [productController::class , 'search']);
Route::get('/product/back', [productController::class , 'back']);
Route::get('/product/single/{id}', [productController::class , 'single']);


// Route::get('/panel_create', function(){
//     return view('admin.create');
// });




