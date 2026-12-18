<?php
// El "modelo" de esta web no toca la base de datos: se lo pide todo a la API.

class ApiError extends Exception
{
    public function __construct(
        public int $codigo,
        public string $llamada,
        public string $detalle,
    ) {
        parent::__construct("$llamada → $codigo $detalle");
    }
}

class Api
{
    public static function llamar(string $metodo, string $ruta, ?array $datos = null): mixed
    {
        $cabeceras = "Content-Type: application/json\r\n";
        if (!empty($_SESSION['token'])) {
            $cabeceras .= "Authorization: Bearer {$_SESSION['token']}\r\n";
        }
        $contexto = stream_context_create(['http' => [
            'method' => $metodo,
            'header' => $cabeceras,
            'content' => $datos === null ? '' : json_encode($datos),
            'ignore_errors' => true,
            'timeout' => 5,
        ]]);
        $cuerpo = @file_get_contents(getenv('API_URL') . $ruta, false, $contexto);
        if ($cuerpo === false) {
            throw new ApiError(0, "$metodo $ruta", 'No hay respuesta');
        }
        preg_match('#^HTTP/\S+ (\d+)#', $http_response_header[0], $m);
        $codigo = (int) $m[1];
        $json = json_decode($cuerpo, true);
        if ($codigo >= 400) {
            $detalle = $json['detail'] ?? $cuerpo;
            throw new ApiError($codigo, "$metodo $ruta", is_string($detalle) ? $detalle : implode('. ', array_map(
                fn ($e) => implode(' ', array_slice($e['loc'], 1)) . ': ' . $e['msg'], $detalle)));
        }
        return $json;
    }
}
