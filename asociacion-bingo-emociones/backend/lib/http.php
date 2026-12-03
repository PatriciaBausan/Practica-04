<?php
declare(strict_types=1);

class ErrorApi extends RuntimeException
{
    private int $status;

    public function __construct(string $mensaje, int $status)
    {
        parent::__construct($mensaje);
        $this->status = $status;
    }

    public function getStatus(): int
    {
        return $this->status;
    }
}

function responder_json(array $datos, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $datos,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

function responder_error(string $mensaje, int $status): void
{
    responder_json([
        'ok' => false,
        'error' => $mensaje
    ], $status);
}

function exigir_metodo(string $metodo): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $metodo) {
        header('Allow: ' . $metodo);
        throw new ErrorApi('Método no permitido', 405);
    }
}

function leer_json(): array
{
    $contenido = file_get_contents('php://input');

    $datos = json_decode($contenido, true);

    if (!is_array($datos)) {
        throw new ErrorApi('JSON no válido', 400);
    }

    return $datos;
}

function ejecutar_api(callable $accion): void
{
    try {
        $accion();
    } catch (ErrorApi $e) {
        responder_error($e->getMessage(), $e->getStatus());
    } catch (Throwable $e) {
        error_log($e);
        responder_error('Error interno del servidor', 500);
    }
}
