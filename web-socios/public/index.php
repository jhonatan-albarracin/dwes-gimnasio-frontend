<?php
// Único punto de entrada: mira la URL y llama al controlador que toca.

$ruta = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(js|css|img)/#', $ruta)) {
    return false; // ficheros estáticos: los sirve PHP tal cual
}

// Las cookies no distinguen puertos: cada web necesita su nombre de sesión
session_name('gym_socios');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

require __DIR__ . '/../app/ayudas.php';
require __DIR__ . '/../app/Models/Api.php';
require __DIR__ . '/../app/Controllers/AuthController.php';
require __DIR__ . '/../app/Controllers/EjercicioController.php';
require __DIR__ . '/../app/Controllers/RutinaController.php';
require __DIR__ . '/../app/Controllers/CuentaController.php';

$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Formulario caducado. Vuelve atrás y recarga la página.');
}

$rutas = [
    'GET /'                      => [EjercicioController::class, 'index'],
    'GET /login'                 => [AuthController::class, 'formulario'],
    'POST /login'                => [AuthController::class, 'entrar'],
    'POST /logout'               => [AuthController::class, 'salir'],
    'GET /mi-cuenta'             => [CuentaController::class, 'formulario'],
    'POST /mi-cuenta'            => [CuentaController::class, 'cambiar'],
    'GET /rutinas'               => [RutinaController::class, 'index'],
    'GET /rutinas/nueva'         => [RutinaController::class, 'nueva'],
    'POST /rutinas'              => [RutinaController::class, 'crear'],
    'GET /rutinas/{id}'          => [RutinaController::class, 'ver'],
    'GET /rutinas/{id}/editar'   => [RutinaController::class, 'editar'],
    'POST /rutinas/{id}'         => [RutinaController::class, 'cambiar'],
    'POST /rutinas/{id}/borrar'  => [RutinaController::class, 'borrar'],
];

try {
    foreach ($rutas as $patron => [$clase, $accion]) {
        $regex = '#^' . str_replace('{id}', '(\d+)', $patron) . '$#';
        if (preg_match($regex, "$metodo $ruta", $m)) {
            (new $clase)->$accion(...array_map('intval', array_slice($m, 1)));
            exit;
        }
    }
    http_response_code(404);
    echo 'Página no encontrada';
} catch (ApiError $e) {
    if ($e->codigo === 401) {
        unset($_SESSION['token'], $_SESSION['usuario']);
        redirigir('/login');
    }
    vista('estado/problema', ['error' => $e]);
}
