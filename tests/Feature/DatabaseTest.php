<?php

use Illuminate\Support\Facades\DB;

test('las pruebas usan PostgreSQL y la base de datos de pruebas', function () {
    expect(DB::connection()->getDriverName())->toBe('pgsql')
        ->and(DB::connection()->getDatabaseName())->toBe('binnitaxi_test')
        ->and(DB::selectOne('select version()')->version)->toContain('PostgreSQL 17.4');
});
