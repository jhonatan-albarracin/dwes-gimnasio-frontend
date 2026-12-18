<?php

class EjercicioController
{
    public function index(): void
    {
        $filtros = array_filter([
            'buscar' => trim($_GET['buscar'] ?? ''),
            'musculo' => (int) ($_GET['musculo'] ?? 0),
            'equipamiento' => $_GET['equipamiento'] ?? '',
        ]);
        vista('ejercicios/index', [
            'ejercicios' => Api::llamar('GET', '/ejercicios' . ($filtros ? '?' . http_build_query($filtros) : '')),
            'musculos' => Api::llamar('GET', '/musculos'),
            'equipamientos' => Api::llamar('GET', '/equipamientos'),
            'filtros' => $filtros,
        ]);
    }
}
