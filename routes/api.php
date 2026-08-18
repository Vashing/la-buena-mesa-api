<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuItemController;



Route::get('/menu-items/category/{category}', [MenuItemController::class, 'byCategory']);

Route::apiResource('menu-items', MenuItemController::class);