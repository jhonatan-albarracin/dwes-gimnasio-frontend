<?php

class EjercicioController
{
    public function __construct()
    {
        exigirSesion();
    }

    public function index(): void
    {
        vista('ejercicios/index', ['ejercicios' => Api::llamar('GET', '/admin/ejercicios')]);
    }

    public function nuevo(): void
    {
        $this->formulario(['id' => null, 'nombre' => '', 'equipamiento' => '', 'instrucciones' => '',
            'activo' => true, 'imagenes' => [], 'musculos' => []]);
    }

    public function editar(int $id): void
    {
        $e = Api::llamar('GET', "/admin/ejercicios/$id");
        $e['musculos'] = array_column($e['musculos'], 'tipo', 'id');
        $this->formulario($e);
    }

    public function crear(): void
    {
        $this->guardar(null);
    }

    public function cambiar(int $id): void
    {
        $this->guardar($id);
    }

    private function guardar(?int $id): void
    {
        $elegidos = array_filter($_POST['musculos'] ?? []); // [id => principal|secundario]
        $datos = [
            'nombre' => $_POST['nombre'] ?? '',
            'equipamiento' => $_POST['equipamiento'] ?? '',
            'instrucciones' => $_POST['instrucciones'] ?? '',
            'activo' => isset($_POST['activo']),
            'musculos' => array_map(
                fn ($musculo, $tipo) => ['musculo_id' => $musculo, 'tipo' => $tipo],
                array_keys($elegidos), $elegidos),
        ];
        try {
            $guardado = Api::llamar($id ? 'PUT' : 'POST', '/admin/ejercicios' . ($id ? "/$id" : ''), $datos);
        } catch (ApiError $e) {
            if ($e->codigo === 422) {
                $this->formulario(['id' => $id, 'imagenes' => [], 'musculos' => $elegidos] + $datos, $e->detalle);
                return;
            }
            throw $e;
        }

        $fichero = $_FILES['imagen'] ?? null;
        if ($fichero && $fichero['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                if ($fichero['error'] !== UPLOAD_ERR_OK) {
                    throw new ApiError(422, 'subida', 'La imagen pesa más de 2 MB');
                }
                subirImagen($guardado['id'], $fichero);
            } catch (ApiError $e) {
                avisar('Ejercicio guardado, pero la imagen no: ' . $e->detalle);
                redirigir('/ejercicios/' . $guardado['id']);
            }
        }
        avisar('Ejercicio guardado');
        redirigir('/ejercicios');
    }

    private function formulario(array $ejercicio, ?string $error = null): void
    {
        vista('ejercicios/formulario', [
            'ejercicio' => $ejercicio,
            'musculos' => Api::llamar('GET', '/musculos'),
            'error' => $error,
        ]);
    }
}
