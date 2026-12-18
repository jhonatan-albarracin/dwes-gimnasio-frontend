<?php
// Único punto de entrada de la web de gestión.

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(js|css|img)/#', $ruta)) {
    return false;
}

session_name('gym_admin');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

require __DIR__ . '/../app/ayudas.php';
require __DIR__ . '/../app/Models/Api.php';
foreach (glob(__DIR__ . '/../app/Controllers/*.php') as $controlador) {
    require $controlador;
}

$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Formulario caducado (¿fichero demasiado grande?). Vuelve atrás y recarga la página.');
}

$rutas = [
    'GET /login'                    => [AuthController::class, 'formulario'],
    'POST /login'                   => [AuthController::class, 'entrar'],
    'POST /logout'                  => [AuthController::class, 'salir'],
    'GET /'                         => [PanelController::class, 'index'],
    'GET /socios'                   => [SocioController::class, 'index'],
    'GET /socios/nuevo'             => [SocioController::class, 'nuevo'],
    'POST /socios'                  => [SocioController::class, 'crear'],
    'GET /socios/{id}'              => [SocioController::class, 'editar'],
    'POST /socios/{id}'             => [SocioController::class, 'cambiar'],
    'GET /ejercicios'               => [EjercicioController::class, 'index'],
    'GET /ejercicios/nuevo'         => [EjercicioController::class, 'nuevo'],
    'POST /ejercicios'              => [EjercicioController::class, 'crear'],
    'GET /ejercicios/{id}'          => [EjercicioController::class, 'editar'],
    'POST /ejercicios/{id}'         => [EjercicioController::class, 'cambiar'],
    'GET /taller'                   => [TallerController::class, 'index'],
    'POST /taller'                  => [TallerController::class, 'crear'],
    'GET /taller/{slug}'            => [TallerController::class, 'editar'],
    'POST /taller/{slug}'           => [TallerController::class, 'guardar'],
    'GET /taller/{slug}/muestra'    => [TallerController::class, 'muestra'],
    'GET /taller/{slug}/descargar'  => [TallerController::class, 'descargar'],
    'POST /taller/{slug}/publicar'  => [TallerController::class, 'publicar'],
    'GET /temas'                    => [TemaController::class, 'index'],
    'POST /temas'                   => [TemaController::class, 'subir'],
    'POST /temas/activo'            => [TemaController::class, 'elegir'],
    'GET /temas/{slug}/descargar'   => [TemaController::class, 'descargar'],
    'POST /temas/{slug}/borrar'     => [TemaController::class, 'borrar'],
];

try {
    foreach ($rutas as $patron => [$clase, $accion]) {
        $regex = '#^' . str_replace(['{id}', '{slug}'], ['(\d+)', '([a-z0-9-]+)'], $patron) . '$#';
        if (preg_match($regex, "$metodo $ruta", $m)) {
            (new $clase)->$accion(...array_slice($m, 1));
            exit;
        }
    }
    http_response_code(404);
    echo 'Página no encontrada';
} catch (ApiError $e) {
    if (in_array($e->codigo, [401, 403])) {
        unset($_SESSION['token'], $_SESSION['usuario']);
        redirigir('/login');
    }
    vista('panel/problema', ['error' => $e]);
}
