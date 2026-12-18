<?php

use App\Models\Municipio;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => 'BinniTaxi');

Route::get('/inertia', fn () => Inertia::render('InertiaPrueba', [
    'mensaje' => 'Hola desde Laravel',
]));

Route::inertia('/dashboard', 'Dashboard/Inicio')->name('dashboard');

Route::get('/municipios', fn () => Inertia::render('Dashboard/Municipios', [
    'municipios' => Municipio::query()
        ->join('estados', 'estados.id', '=', 'municipios.estado_id')
        ->orderBy('estados.nombre')
        ->orderBy('municipios.nombre')
        ->get(['municipios.id', 'municipios.nombre', 'estados.nombre as estado_nombre', 'municipios.activo'])
        ->map(fn (Municipio $municipio) => [
            'id' => $municipio->id,
            'nombre' => $municipio->nombre,
            'estado' => $municipio->estado_nombre,
            'activo' => $municipio->activo,
        ]),
]))->name('municipios');
