<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/login', function () {
    return response()->json([
        'status' => false,
        'message' => 'The GET method is not supported for this route. Please send a POST request with email and password.'
    ], 405);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
