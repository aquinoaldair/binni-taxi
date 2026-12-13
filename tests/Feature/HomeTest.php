<?php

test('la página de inicio responde correctamente', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('BinniTaxi');
});
