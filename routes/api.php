<?php

use App\Http\Controllers\Api\User\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::controller(UserController::class)->group(function () {
    Route::get('/users', 'index');
    Route::post('/registerUser', 'registerUser');
});