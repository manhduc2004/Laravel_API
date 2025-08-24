<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FaceDescriptorController;

Route::post('/login', [AuthController::class, 'login']);
// routes/api.php
Route::get('/health', fn() => response()->json(['ok'=>true]));

Route::post('/face-descriptors', [FaceDescriptorController::class, 'store']);
