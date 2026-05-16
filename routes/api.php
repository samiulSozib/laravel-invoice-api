<?php


// public routes

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::post('/registration',[AuthController::class,'registration']);
Route::post('/login',[AuthController::class,'login']);


Route::middleware('auth:sanctum')->group(function(){
    Route::get('/categories',[ProductCategoryController::class,'index']);


    // shops
    Route::get('/shops',[ShopController::class,'index']);
    Route::post('/shops',[ShopController::class,'store']);
    Route::get('/shops/{id}',[ShopController::class,'show']);
    Route::put('/shops/{id}',[ShopController::class,'update']);
    Route::delete('/shops/{id}',[ShopController::class,'destroy']);


    // customers
    Route::get('/customers',[CustomerController::class,'index']);
    Route::post('/customers',[CustomerController::class,'store']);
    Route::get('/customers/{id}',[CustomerController::class,'show']);
    Route::put('/customers/{id}',[CustomerController::class,'update']);
    Route::delete('/customers/{id}',[CustomerController::class,'destroy']);


    // products
    Route::get('/products',[ProductController::class,'index']);
    Route::post('/products',[ProductController::class,'store']);
    Route::get('/products/{id}',[ProductController::class,'show']);
    Route::put('/products/{id}',[ProductController::class,'update']);
    Route::delete('/products/{id}',[ProductController::class,'destroy']);


    // invoices
    Route::get('/invoices',[InvoiceController::class,'index']);
    Route::post('/invoices',[InvoiceController::class,'store']);
    Route::get('/invoices/{id}',[InvoiceController::class,'show']);
    Route::put('/invoices/{id}/pay-due',[InvoiceController::class,'payDue']);
    Route::delete('/invoices/{id}',[InvoiceController::class,'destroy']);

});

