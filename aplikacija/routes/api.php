<?php

use App\Http\Controllers\Api\KlubController;
use Illuminate\Support\Facades\Route;

Route::apiResource('klubovi', KlubController::class)
    ->parameters(['klubovi' => 'klub'])
    ->names('api.klubovi');
