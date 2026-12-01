<?php

use App\Http\Controllers\Api\V1\StatusController;
use Illuminate\Support\Facades\Route;

//this is test route
Route::get('/v1/status', StatusController::class)->name('api.v1.status');
