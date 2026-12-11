<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CatalogController;

use App\Http\Controllers\HomeController;

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/logout', function () {
    return view('logout');
});

Route::get('/catalog', [CatalogController::class, 'getIndex']);

Route::get('/catalog/show/{id}', [CatalogController::class, 'getShow']);

Route::get('/catalog/create', [CatalogController::class, 'getCreate']);

Route::get('/catalog/edit/{id}', [CatalogController::class, 'getEdit']);

Route::get('/', [HomeController::class, 'getHome']);