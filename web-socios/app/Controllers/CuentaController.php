<?php

class CuentaController
{
    public function __construct()
    {
        exigirSesion();
    }

    public function formulario(?string $error = null, bool $hecho = false): void
    {
        vista('cuenta/formulario', ['error' => $error, 'hecho' => $hecho]);
    }

    public function cambiar(): void
    {
        try {
            Api::llamar('PUT', '/yo/password', [
                'actual' => $_POST['actual'] ?? '',
                'nueva' => $_POST['nueva'] ?? '',
            ]);
        } catch (ApiError $e) {
            if (in_array($e->codigo, [400, 422])) {
                $this->formulario($e->detalle);
                return;
            }
            throw $e;
        }
        $this->formulario(hecho: true);
    }
}
