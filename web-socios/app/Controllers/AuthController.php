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
        session_regenerate_id(true);
        $_SESSION['token'] = $sesion['token'];
        $_SESSION['usuario'] = $sesion['usuario'];
        redirigir('/rutinas');
    }

    public function salir(): void
    {
        try {
            Api::llamar('POST', '/logout');
        } finally {
            $_SESSION = [];
            session_destroy();
        }
        redirigir('/');
    }
}
