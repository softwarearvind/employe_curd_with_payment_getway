<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ControllerEmploye;



Route::get('/', function () {
    return view('welcome');
});

// Route::get('posts', function () {
//     return view('posts');
// });

Route::get('/payment',[OrderController::class,'index']);
Route::get('/oders',[OrderController::class,'welcome']);
Route::get('/oders',[OrderController::class,'welcome']);
Route::get('/pament',[OrderController::class,'payment']);
Route::get('/posts',[OrderController::class,'post']);


Route::post('/salary-order',[ControllerEmploye::class,'salaryOrder'])->name('salary.order');
Route::post('/salary-success',[ControllerEmploye::class,'salarySuccess'])->name('salary.success');


Route::resource('/emp',ControllerEmploye::class);


