<?php

function e(string|int|null $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES);
}

function vista(string $nombre, array $datos = []): void
{
    extract($datos);
    ob_start();
    require __DIR__ . "/Views/$nombre.php";
    $contenido = ob_get_clean();
    require __DIR__ . '/Views/layout.php';
}

function parcial(string $nombre, array $datos = []): void
{
    extract($datos);
    require __DIR__ . "/Views/partials/$nombre.php";
}

function redirigir(string $a): never
{
    header("Location: $a");
    exit;
}

function exigirSesion(): void
{
    if (empty($_SESSION['token'])) {
        redirigir('/login');
    }
}

function media(string $ruta): string
{
    return getenv('API_PUBLIC_URL') . $ruta;
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

// Un aviso que se muestra una vez, en la página siguiente
function avisar(string $texto): void
{
    $_SESSION['aviso'] = $texto;
}

// El aspecto lo elige el gimnasio: la API dice qué tema usa esta web.
// Si no contesta, se queda el diseño de public/css y public/img.
function tema(): array
{
    static $tema = null;
    if ($tema === null) {
        try {
            $tema = Api::llamar('GET', '/temas/activo/admin');
        } catch (ApiError) {
            $tema = [];
        }
    }
    return $tema;
}

function imagenDelTema(string $cual): string
{
    return empty(tema()[$cual]) ? "/img/$cual.svg" : media(tema()[$cual]);
}
