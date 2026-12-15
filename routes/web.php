<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => 'BinniTaxi');

Route::get('/inertia', fn () => Inertia::render('InertiaPrueba', [
    'mensaje' => 'Hola desde Laravel',
]));

Route::inertia('/dashboard', 'Dashboard/Inicio')->name('dashboard');
