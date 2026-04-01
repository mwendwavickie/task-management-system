<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Task management endpoints
Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);           // List tasks
    Route::post('/', [TaskController::class, 'store']);          // Create task
    Route::patch('/{id}/status', [TaskController::class, 'updateStatus']); // Update status
    Route::delete('/{id}', [TaskController::class, 'destroy']);   // Delete task
    Route::get('/report', [TaskController::class, 'dailyReport']); // Daily report
});