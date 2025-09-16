<?php

use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('welcome');
});

Route::get('/sarobidy-paiement', function () {
    return view('sarobidy-paiement');
});
Route::get('/sarobidy-reservation', function () {
    return view('sarobidy-completez-votre-reservation');
});