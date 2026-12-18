<?php

class RutinaController
{
    public function __construct()
    {
        exigirSesion();
    }

    public function index(): void
    {
        vista('rutinas/index', ['rutinas' => Api::llamar('GET', '/rutinas')]);
    }

    public function ver(int $id): void
    {
        vista('rutinas/ver', ['rutina' => Api::llamar('GET', "/rutinas/$id")]);
    }

    public function nueva(): void
    {
        $this->formulario(['id' => null, 'nombre' => '', 'ejercicios' => []]);
    }

    public function editar(int $id): void
    {
        $this->formulario(Api::llamar('GET', "/rutinas/$id"));
    }

    public function crear(): void
    {
        $rutina = Api::llamar('POST', '/rutinas', $this->datosDelFormulario());
        redirigir('/rutinas/' . $rutina['id']);
    }

    public function cambiar(int $id): void
    {
        Api::llamar('PUT', "/rutinas/$id", $this->datosDelFormulario());
        redirigir("/rutinas/$id");
    }

    public function borrar(int $id): void
    {
        Api::llamar('DELETE', "/rutinas/$id");
        redirigir('/rutinas');
    }

    private function formulario(array $rutina): void
    {
        $elegidos = array_column($rutina['ejercicios'], null, 'id');
        $catalogo = array_column(Api::llamar('GET', '/ejercicios'), null, 'id');
        vista('rutinas/formulario', [
            'rutina' => $rutina,
            'elegidos' => $elegidos,
            // + conserva los dados de baja que ya estaban en la rutina
            'ejercicios' => array_values($catalogo + $elegidos),
        ]);
    }

    private function datosDelFormulario(): array
    {
        $ejercicios = [];
        foreach ($_POST['elegidos'] ?? [] as $id) {
            $ejercicios[] = [
                'ejercicio_id' => (int) $id,
                'series' => (int) ($_POST['series'][$id] ?? 3),
                'repeticiones' => (int) ($_POST['repeticiones'][$id] ?? 10),
            ];
        }
        return ['nombre' => trim($_POST['nombre'] ?? ''), 'ejercicios' => $ejercicios];
    }
}
