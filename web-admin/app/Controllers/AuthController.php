<?php

class AuthController
{
    public function formulario(?string $error = null): void
    {
        vista('auth/login', ['error' => $error]);
    }

    public function entrar(): void
    {
        try {
            $sesion = Api::llamar('POST', '/login', [
                'usuario' => $_POST['usuario'] ?? '',
                'password' => $_POST['password'] ?? '',
            ]);
        } catch (ApiError $e) {
            if ($e->codigo === 401) {
                $this->formulario($e->detalle);
                return;
            }
            throw $e;
        }
        // La API protege de verdad cada ruta; esto solo evita enseñar pantallas inútiles
        if ($sesion['rol'] !== 'admin') {
            $this->formulario('Esta web es solo para el personal del gimnasio');
            return;
        }
        session_regenerate_id(true);
        $_SESSION['token'] = $sesion['token'];
        $_SESSION['usuario'] = $sesion['usuario'];
        redirigir('/');
    }

    public function salir(): void
    {
        try {
            Api::llamar('POST', '/logout');
        } finally {
            $_SESSION = [];
            session_destroy();
        }
        redirigir('/login');
    }
}
