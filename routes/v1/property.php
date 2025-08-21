<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Property\PropertyController;

Route::resource('properties', PropertyController::class);
Route::get('feactuerimos', [PropertyController::class, 'getFeactureImo']);
Route::get('feactuerparcels', [PropertyController::class, 'getFeactureParcel']);

