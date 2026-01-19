<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\RouteStopController;

Route::middleware(['auth:sanctum'])->prefix("/",[
    Route::apiResource('customers', CustomerController::class),
    Route::apiResource('deliveries', DeliveryController::class),
    Route::apiResource('routes', RouteController::class),
    Route::apiResource('route-stops', RouteStopController::class),
]);