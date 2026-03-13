<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\ChatController;

Route::get('/', [FotoController::class, 'index']);

Route::get('/login', [AuthController::class,'login']);
Route::post('/login', [AuthController::class,'proses_login']);
Route::get('/register', [AuthController::class,'register']);
Route::post('/register', [AuthController::class,'store']);
Route::get('/logout', [AuthController::class,'logout']);

Route::get('/foto', [FotoController::class,'index']);
Route::get('/foto/create', [FotoController::class,'create']);
Route::post('/foto/store', [FotoController::class,'store']);
Route::get('/foto/edit/{id}', [FotoController::class,'edit']);
Route::post('/foto/update/{id}', [FotoController::class,'update']);
Route::get('/foto/delete/{id}', [FotoController::class,'delete']);
Route::get('/foto/{id}', [FotoController::class,'detail'])->name('foto.detail');

Route::post('/chat/send', [ChatController::class,'send']);