<?php

use App\Http\Controllers\Api\AttemptController;
use App\Http\Controllers\Api\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok', 'service' => 'ielts-simulator-api']));
Route::get('/tests', [TestController::class, 'index']);
Route::get('/tests/{test}', [TestController::class, 'show']);
Route::post('/attempts', [AttemptController::class, 'store']);
Route::get('/attempts/{attempt}', [AttemptController::class, 'show']);
Route::put('/attempts/{attempt}/answers', [AttemptController::class, 'saveAnswers']);
Route::post('/attempts/{attempt}/recording', [AttemptController::class, 'uploadRecording']);
Route::post('/attempts/{attempt}/submit', [AttemptController::class, 'submit']);
