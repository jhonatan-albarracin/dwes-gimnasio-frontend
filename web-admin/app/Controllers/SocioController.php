<?php

class SocioController
{
    public function __construct()
    {
        exigirSesion();
    }

    public function index(): void
    {
        vista('socios/index', ['socios' => Api::llamar('GET', '/admin/socios')]);
    }

    public function nuevo(): void
    {
        $this->formulario(['id' => null, 'usuario' => '', 'nombre' => '', 'rol' => 'socio', 'activo' => true]);
    }

    public function editar(int $id): void
    {
        $this->formulario(Api::llamar('GET', "/admin/socios/$id"));
    }

    public function crear(): void
    {
        $datos = [
            'usuario' => trim($_POST['usuario'] ?? ''),
            'nombre' => $_POST['nombre'] ?? '',
            'password' => $_POST['password'] ?? '',
            'rol' => $_POST['rol'] ?? 'socio',
        ];
        $this->guardar('POST', '/admin/socios', $datos, ['id' => null, 'activo' => true] + $datos, 'Usuario dado de alta');
    }

    public function cambiar(int $id): void
    {
        $datos = [
            'nombre' => $_POST['nombre'] ?? '',
            'rol' => $_POST['rol'] ?? 'socio',
            'activo' => isset($_POST['activo']),
            'password' => ($_POST['password'] ?? '') ?: null,
        ];
        $this->guardar('PUT', "/admin/socios/$id", $datos,
            ['id' => $id, 'usuario' => $_POST['usuario'] ?? ''] + $datos, 'Cambios guardados');
    }

    private function guardar(string $metodo, string $ruta, array $datos, array $socio, string $aviso): void
    {
        try {
            Api::llamar($metodo, $ruta, $datos);
        } catch (ApiError $e) {
            if (in_array($e->codigo, [409, 422])) {
                $this->formulario($socio, $e->detalle);
                return;
            }
            throw $e;
        }
        avisar($aviso);
        redirigir('/socios');
    }

    private function formulario(array $socio, ?string $error = null): void
    {
        vista('socios/formulario', ['socio' => $socio, 'error' => $error]);
    }
}
