<?php

use App\Http\Controllers\Api\ClientController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/clients', [ClientController::class, 'index']);
Route::get('/clients/{client}/websites', [ClientController::class, 'websites']);
