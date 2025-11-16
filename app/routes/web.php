<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BienController;
use App\Http\Controllers\LocataireController;
use App\Http\Controllers\ProprietaireController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/accueil', function () {
    return view('accueil');
});
route::get('/proprietaire/create',[ProprietaireController::class, 'create']);

route::get('/bien/create',[BienController::class, 'create']);

route::get('/locataire/create',[LocataireController::class, 'create']);