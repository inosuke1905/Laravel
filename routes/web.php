<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);

Route::get('/home', [PageController::class, 'home']);

Route::get('/over-mij', [PageController::class, 'overMij']);

Route::get('/skibidi', [PageController::class, 'skibidi']);

Route::get('/welkom/{naam}', [PageController::class, 'welkom']);

Route::get('/profiel', [ProfileController::class, 'index']);

Route::get('/projecten/create', [ProjectController::class, 'create']);

Route::get('/projecten', [ProjectController::class, 'index']);

Route::get('/projecten/aanbevolen', [ProjectController::class, 'aanbevolen']);

Route::post('/projecten', [ProjectController::class, 'store']);


