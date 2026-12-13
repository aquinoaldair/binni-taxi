<?php

function leerJson(string $archivo): array
{
    return json_decode(file_get_contents(dirname(__DIR__, 2).'/'.$archivo), true);
}

test('#3 CA-1: package.json tiene el nombre binnitaxi', function () {
    expect(leerJson('package.json')['name'])->toBe('binnitaxi');
});

test('#3 CA-2: package-lock.json tiene el nombre binnitaxi en la raíz', function () {
    expect(leerJson('package-lock.json')['name'])->toBe('binnitaxi');
});

test('#3 CA-3: package-lock.json tiene el nombre binnitaxi en packages[""]', function () {
    expect(leerJson('package-lock.json')['packages']['']['name'])->toBe('binnitaxi');
});
