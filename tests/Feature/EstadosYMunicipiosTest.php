<?php

use App\Models\Estado;
use App\Models\Municipio;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

function buscarEstado(string $nombre): Estado
{
    return Estado::where('nombre', $nombre)->firstOrFail();
}

test('#13 CA-1: la base recién migrada trae los 32 estados', function () {
    expect(Estado::orderBy('nombre')->pluck('nombre')->all())->toEqualCanonicalizing([
        'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas',
        'Chihuahua', 'Ciudad de México', 'Coahuila', 'Colima', 'Durango', 'Estado de México',
        'Guanajuato', 'Guerrero', 'Hidalgo', 'Jalisco', 'Michoacán', 'Morelos', 'Nayarit',
        'Nuevo León', 'Oaxaca', 'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí',
        'Sinaloa', 'Sonora', 'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz', 'Yucatán',
        'Zacatecas',
    ])->and(Estado::count())->toBe(32);
});

test('#13 CA-2: solo Oaxaca está activo', function () {
    expect(Estado::where('activo', true)->pluck('nombre')->all())->toBe(['Oaxaca']);
});

test('#13 CA-3: el nombre del municipio se guarda sin espacios en las orillas', function () {
    $municipio = Municipio::create(['estado_id' => buscarEstado('Oaxaca')->id, 'nombre' => ' Juchitán de Zaragoza ']);

    expect(DB::table('municipios')->where('id', $municipio->id)->value('nombre'))
        ->toBe('Juchitán de Zaragoza');
});

test('#13 CA-4: no se repite un nombre en el mismo estado, sin importar mayúsculas', function () {
    $oaxaca = buscarEstado('Oaxaca');
    Municipio::create(['estado_id' => $oaxaca->id, 'nombre' => 'Juchitán de Zaragoza']);

    expect(fn () => DB::transaction(fn () => Municipio::create([
        'estado_id' => $oaxaca->id,
        'nombre' => 'JUCHITÁN DE ZARAGOZA',
    ])))->toThrow(QueryException::class);

    expect($oaxaca->municipios()->count())->toBe(1);
});

test('#13 CA-5: el mismo nombre sí se permite en otro estado', function () {
    Municipio::create(['estado_id' => buscarEstado('Oaxaca')->id, 'nombre' => 'Juchitán de Zaragoza']);
    Municipio::create(['estado_id' => buscarEstado('Chiapas')->id, 'nombre' => 'Juchitán de Zaragoza']);

    $municipios = Municipio::with('estado')->where('nombre', 'Juchitán de Zaragoza')->get();

    expect($municipios)->toHaveCount(2)
        ->and($municipios->pluck('estado.nombre')->sort()->values()->all())->toBe(['Chiapas', 'Oaxaca']);
});

test('#13 CA-6: un municipio nuevo queda activo por defecto', function () {
    $municipio = Municipio::create(['estado_id' => buscarEstado('Oaxaca')->id, 'nombre' => 'Salina Cruz']);

    expect(Municipio::findOrFail($municipio->id)->activo)->toBeTrue();
});

test('#13 CA-7: un municipio sin estado no se guarda', function () {
    expect(fn () => DB::transaction(fn () => Municipio::create(['nombre' => 'Salina Cruz'])))
        ->toThrow(QueryException::class);

    expect(Municipio::count())->toBe(0);
});

test('#13 CA-8: un estado con municipios no se puede borrar', function () {
    $oaxaca = buscarEstado('Oaxaca');
    Municipio::create(['estado_id' => $oaxaca->id, 'nombre' => 'Salina Cruz']);

    expect(fn () => DB::transaction(fn () => $oaxaca->delete()))->toThrow(QueryException::class);

    expect(Estado::where('nombre', 'Oaxaca')->exists())->toBeTrue()
        ->and(Municipio::where('nombre', 'Salina Cruz')->where('estado_id', $oaxaca->id)->exists())->toBeTrue();
});
