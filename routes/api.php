<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/batch-progress/{id}', [StudentController::class, 'batchProgress'])
    ->name('api.batch-progress');
