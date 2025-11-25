<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\TicketController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Users (admin checks enforced in controller)
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::patch('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Tickets (admin/ownership checks enforced in controller)
    Route::get('/showticket', [TicketController::class, 'index']);
    Route::get('/show/{id}', [TicketController::class, 'show']);
    Route::post('/createticket', [TicketController::class, 'store']);
    Route::patch('/updateticket/{id}', [TicketController::class, 'update']);
    Route::delete('/deleteticket/{id}', [TicketController::class, 'destroy']);
    Route::post('/assignticket', [TicketController::class, 'assign']);
});
