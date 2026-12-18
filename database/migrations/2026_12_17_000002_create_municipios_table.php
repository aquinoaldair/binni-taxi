<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estado_id')->constrained('estados')->restrictOnDelete();
            $table->string('nombre', 150);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // El nombre no se repite dentro de un estado, sin importar mayúsculas.
        DB::statement('CREATE UNIQUE INDEX municipios_estado_id_nombre_unique ON municipios (estado_id, lower(nombre))');
    }

    public function down(): void
    {
        Schema::dropIfExists('municipios');
    }
};
