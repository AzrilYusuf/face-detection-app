<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaceDetectionController;

Route::get('/face-detect', [FaceDetectionController::class, 'showForm']);
Route::post('/face-detect', [FaceDetectionController::class, 'detect'])->name('face.detect');
