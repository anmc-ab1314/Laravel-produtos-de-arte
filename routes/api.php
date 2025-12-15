<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProductController;


Route::prefix('v1')->group(function(){

    Route::get('/produtos',[ProductController::class, 'index']); //->middleware('auth:sanctum');
    Route::get('/produtos/{produto}',[ProductController::class,'show']);
    Route::get('/produtosAll/{produto}',[ProductController::class,'showAll']);

    Route::post('/produtos',[ProductController::class,'store']);
    Route::put('/produtos/{produto}',[ProductController::class,'update']);
    Route::delete('/produtos/{produto}',[ProductController::class,'destroy']);


});


