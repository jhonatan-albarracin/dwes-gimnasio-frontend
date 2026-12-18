<?php

class TemaController
{
    public function __construct()
    {
        exigirSesion();
    }

    public function index(?string $error = null): void
    {
        vista('temas/index', Api::llamar('GET', '/admin/temas') + ['error' => $error]);
    }

    public function subir(): void
    {
        $fichero = $_FILES['fichero'] ?? null;
        if (!$fichero || $fichero['error'] !== UPLOAD_ERR_OK) {
            $this->index('Elige un fichero ZIP de menos de 600 KB');
            return;
        }
        try {
            $tema = subirTema($fichero);
        } catch (ApiError $e) {
            if ($e->codigo !== 422) {
                throw $e;
            }
            $this->index($e->detalle);
            return;
        }
        avisar("Tema «{$tema['nombre']}» instalado. Ahora elige en qué web usarlo.");
        redirigir('/temas');
    }

    public function elegir(): void
    {
        Api::llamar('PUT', '/admin/temas/activo', ['app' => $_POST['app'] ?? '', 'slug' => $_POST['slug'] ?? '']);
        avisar('Tema cambiado');
        redirigir('/temas');
    }

    public function descargar(string $slug): void
    {
        $zip = @file_get_contents(getenv('API_URL') . "/admin/temas/$slug/descargar", false, stream_context_create([
            'http' => ['header' => "Authorization: Bearer {$_SESSION['token']}"],
        ]));
        if ($zip === false) {
            avisar('No se ha podido descargar el tema');
            redirigir('/temas');
        }
        header('Content-Type: application/zip');
        header("Content-Disposition: attachment; filename=\"$slug.zip\"");
        echo $zip;
    }

    public function borrar(string $slug): void
    {
        Api::llamar('DELETE', "/admin/temas/$slug");
        avisar('Tema borrado');
        redirigir('/temas');
    }
}
