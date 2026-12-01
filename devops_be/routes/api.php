<?php

use App\Http\Controllers\Api\V1\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/v1/status', StatusController::class)->name('api.v1.status');
