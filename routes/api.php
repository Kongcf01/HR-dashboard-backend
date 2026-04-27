<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SnapshotController;


Route::get('/dashboard/snapshot', [SnapshotController::class, 'index']);
Route::put('/dashboard/snapshot/{id}', [SnapshotController::class, 'update']);
