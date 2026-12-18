<?php

namespace Database\Seeders;

use App\Models\Estado;
use Illuminate\Database\Seeder;

/**
 * Cinco municipios de Oaxaca para ver la lista con datos mientras no existe el alta.
 * Solo se cargan a mano (php artisan db:seed); se puede correr más de una vez.
 */
class MunicipiosDeEjemploSeeder extends Seeder
{
    public function run(): void
    {
        $oaxaca = Estado::where('nombre', 'Oaxaca')->firstOrFail();

        foreach ([
            'Juchitán de Zaragoza',
            'Santo Domingo Tehuantepec',
            'Salina Cruz',
            'Matías Romero Avendaño',
            'Oaxaca de Juárez',
        ] as $nombre) {
            $oaxaca->municipios()->firstOrCreate(['nombre' => $nombre], ['activo' => true]);
        }
    }
}
