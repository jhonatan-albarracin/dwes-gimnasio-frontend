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

// Subir un fichero necesita otro formato (multipart): lo hace cURL
function subirImagen(int $ejercicio, array $fichero): void
{
    $curl = curl_init(getenv('API_URL') . "/admin/ejercicios/$ejercicio/imagen");
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['imagen' => new CURLFile($fichero['tmp_name'], $fichero['type'], 'imagen')],
        CURLOPT_HTTPHEADER => ["Authorization: Bearer {$_SESSION['token']}"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    $cuerpo = curl_exec($curl);
    $codigo = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    if ($codigo >= 400 || $cuerpo === false) {
        $detalle = json_decode((string) $cuerpo, true)['detail'] ?? 'No se ha podido subir';
        throw new ApiError($codigo, 'POST imagen', is_string($detalle) ? $detalle : 'No se ha podido subir');
    }
}

// Subir un tema: igual que una imagen, es un fichero
function subirTema(array $fichero): array
{
    $curl = curl_init(getenv('API_URL') . '/admin/temas');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['fichero' => new CURLFile($fichero['tmp_name'], 'application/zip', $fichero['name'])],
        CURLOPT_HTTPHEADER => ["Authorization: Bearer {$_SESSION['token']}"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    $cuerpo = curl_exec($curl);
    $codigo = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $json = json_decode((string) $cuerpo, true);
    if ($codigo !== 201) {
        $detalle = $json['detail'] ?? 'No se ha podido subir';
        throw new ApiError($codigo, 'POST /admin/temas', is_string($detalle) ? $detalle : 'No se ha podido subir');
    }
    return $json;
}

function subirAlTaller(string $slug, string $cual, array $fichero): void
{
    $curl = curl_init(getenv('API_URL') . "/admin/taller/$slug/imagen/$cual");
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => ['fichero' => new CURLFile($fichero['tmp_name'], 'application/octet-stream', $cual)],
        CURLOPT_HTTPHEADER => ["Authorization: Bearer {$_SESSION['token']}"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
    ]);
    $cuerpo = curl_exec($curl);
    $codigo = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    if ($codigo !== 204) {
        $detalle = json_decode((string) $cuerpo, true)['detail'] ?? 'No se ha podido subir';
        throw new ApiError($codigo, "POST imagen $cual", is_string($detalle) ? $detalle : 'No se ha podido subir');
    }
}
