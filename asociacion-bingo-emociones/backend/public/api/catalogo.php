<?php
declare(strict_types=1);

require __DIR__ . '/../../lib/bootstrap.php';

ejecutar_api(function (): void {

    exigir_metodo('GET');

    $canciones = array_slice(canciones_prueba(), 0, 9);

    responder_json([
        'ok' => true,
        'data' => $canciones
    ]);

});
