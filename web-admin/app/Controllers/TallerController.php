<?php
// El taller: crear un tema, verlo en el escaparate, revisarlo y publicarlo.

class TallerController
{
    // Lo que ningún programa puede comprobar: lo mira la persona que diseña
    const A_MANO = [
        'He recorrido el escaparate con Tab y siempre veo dónde estoy',
        'Con el zoom al 200 % nada se monta ni se corta',
        'En vista móvil no tengo que desplazarme de lado',
        'He mirado el modo claro y el modo oscuro',
        'En cada pantalla se ve cuál es la acción principal',
        'Se entiende igual sin distinguir los colores',
    ];

    public function __construct()
    {
        exigirSesion();
    }

    public function index(?string $error = null): void
    {
        vista('taller/index', [
            'borradores' => Api::llamar('GET', '/admin/taller'),
            'temas' => Api::llamar('GET', '/admin/temas')['temas'],
            'error' => $error,
        ]);
    }

    public function crear(): void
    {
        try {
            $nuevo = Api::llamar('POST', '/admin/taller', ['slug' => $_POST['slug'] ?? '', 'base' => $_POST['base'] ?? 'basico']);
        } catch (ApiError $e) {
            if ($e->codigo !== 422) {
                throw $e;
            }
            $this->index($e->detalle);
            return;
        }
        redirigir('/taller/' . $nuevo['slug']);
    }

    public function editar(string $slug, ?string $error = null): void
    {
        vista('taller/editor', ['b' => Api::llamar('GET', "/admin/taller/$slug"), 'aMano' => self::A_MANO, 'error' => $error]);
    }

    public function guardar(string $slug): void
    {
        $this->intentar($slug, function () use ($slug) {
            Api::llamar('PUT', "/admin/taller/$slug", ['design' => $_POST['design'] ?? '', 'theme' => $_POST['theme'] ?? '']);
            foreach (['logo', 'favicon'] as $cual) {
                if (($_FILES[$cual]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                    subirAlTaller($slug, $cual, $_FILES[$cual]);
                }
            }
            avisar('Guardado y revisado');
        });
    }

    public function publicar(string $slug): void
    {
        $this->intentar($slug, function () use ($slug) {
            $revisado = count($_POST['revisado'] ?? []) === count(self::A_MANO);
            Api::llamar('POST', "/admin/taller/$slug/publicar", ['revisado' => $revisado]);
            avisar('Tema publicado. Elige en Temas en qué web usarlo.');
        });
    }

    // Todo tal como se verá en el gimnasio, con el tema del borrador
    public function muestra(string $slug): void
    {
        $borrador = Api::llamar('GET', "/admin/taller/$slug");
        $ejercicios = array_slice(array_values(array_filter(
            Api::llamar('GET', '/admin/ejercicios'), fn ($e) => $e['imagenes'])), 0, 2);
        $modo = ($_GET['modo'] ?? '') === 'oscuro' ? 'oscuro' : 'claro';
        require __DIR__ . '/../Views/taller/muestra.php';
    }

    public function descargar(string $slug): void
    {
        $zip = @file_get_contents(getenv('API_URL') . "/admin/taller/$slug/zip", false, stream_context_create([
            'http' => ['header' => "Authorization: Bearer {$_SESSION['token']}"],
        ]));
        if ($zip === false) {
            avisar('No se ha podido empaquetar');
            redirigir("/taller/$slug");
        }
        header('Content-Type: application/zip');
        header("Content-Disposition: attachment; filename=\"$slug.zip\"");
        echo $zip;
    }

    private function intentar(string $slug, callable $accion): void
    {
        try {
            $accion();
        } catch (ApiError $e) {
            if ($e->codigo !== 422) {
                throw $e;
            }
            $this->editar($slug, $e->detalle);
            return;
        }
        redirigir("/taller/$slug");
    }
}
