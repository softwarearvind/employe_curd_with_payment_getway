<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ControllerEmploye;
use App\Http\Controllers\DogController;
use App\Http\Controllers\ChatController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {

    Route::get('/chat', [ChatController::class, 'index']);

    Route::post('/chat', [ChatController::class, 'store']);

});




Route::get('/payment',[OrderController::class,'index']);
Route::get('/oders',[OrderController::class,'welcome']);
Route::get('/oders',[OrderController::class,'welcome']);
Route::get('/pament',[OrderController::class,'payment']);
Route::get('/posts',[OrderController::class,'post']);
Route::post('/salary-order',[ControllerEmploye::class,'salaryOrder'])->name('salary.order');
Route::post('/salary-success',[ControllerEmploye::class,'salarySuccess'])->name('salary.success');
Route::resource('/emp',ControllerEmploye::class);
Route::get('/dog', [DogController::class, 'index']);

require __DIR__.'/auth.php';
