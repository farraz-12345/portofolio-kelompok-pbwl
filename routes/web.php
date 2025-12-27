<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/team', function () {
    return view('team');
});

Route::get('/project', function () {
    return view('project');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/orang1', function () {
    return view('orang1');
});

Route::get('/orang2', function () {
    return view('orang2');
});

Route::get('/orang3', function () {
    return view('orang3');
});

Route::get('/orang4', function () {
    return view('orang4');
});



use App\Http\Controllers\ProfileController;

Route::get('/profile', [ProfileController::class, 'index']);
Route::post('/profile', [ProfileController::class, 'store']);



