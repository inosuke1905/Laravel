<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/skibidi', function () {
    return 'Welkom bij mijn skibidi Laravel-applicatie';
});

Route::get('/welkom/{mateo}', function ($naam) {
    return 'Welkom '.$naam;
});

Route::get('/over-mij', function () {
    return view('over-mij');
});

Route::get('/home', function () {
    return view('homepagina');
});

Route::get('/profiel', function () {
    return view('profiel', [
        'naam' => 'Mateo',
        'opleiding' => 'Software Developer',
        'leerjaar' => 6,
        'beschikbaar' => false,
    ]);
});

Route::get('/projecten', [ProjectController::class, 'index']);

Route::get(
'/projecten/aanbevolen',
[ProjectController::class, 'aanbevolen']
);