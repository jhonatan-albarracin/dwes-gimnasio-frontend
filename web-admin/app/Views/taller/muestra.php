<?php
// Escaparate: cada pieza del contrato, escrita igual que en las webs del gimnasio.
$logo = $borrador['logo'] ?? '/img/logo.svg';
?>
<!doctype html>
<html lang="es" data-modo="<?= $modo ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Escaparate de <?= e($borrador['slug']) ?></title>
    <script src="/js/tailwind.js"></script>
    <link rel="stylesheet" href="/css/base.css">
    <style><?= $borrador['css'] ?? '' /* la API solo entrega CSS dentro del contrato */ ?></style>
</head>
<body class="min-h-screen">
<header class="app-header">
    <nav class="app-nav flex flex-wrap items-center gap-4 px-4 py-4" aria-label="Ejemplo de menú">
        <span class="text-lg font-black uppercase"><img src="<?= e($logo) ?>" alt="" class="logo mr-2 inline-block align-middle">SacaPecho &amp; GanaCulo</span>
        <a href="#" class="text-sm">Ejercicios</a>
        <a href="#" class="text-sm">Mis rutinas</a>
        <div class="app-nav-fin flex items-center gap-3">
            <span class="text-sm">ana</span>
            <button type="button" class="boton px-3 py-1 text-sm">Salir</button>
        </div>
    </nav>
</header>
<main class="space-y-8 px-4 py-6">
    <section>
        <h1 class="titulo">Título de página</h1>
        <h2 class="font-bold">Título de apartado</h2>
        <p>Texto normal, como las instrucciones de un ejercicio. <a href="#" class="enlace">Un enlace</a>.</p>
        <p class="texto-suave text-sm">Texto secundario: equipamiento, ayudas y notas.</p>
    </section>

    <section class="flex flex-wrap items-center gap-3" aria-label="Botones">
        <button type="button" class="boton boton-principal px-4 py-2 text-sm">Crear rutina</button>
        <button type="button" class="boton px-4 py-2 text-sm">Cancelar</button>
        <button type="button" class="boton boton-peligro px-4 py-2 text-sm">Borrar</button>
        <span class="etiqueta px-2 py-1 text-xs">Etiqueta</span>
        <span class="etiqueta etiqueta-principal px-2 py-1 text-xs">Pectoral · principal</span>
        <span class="etiqueta etiqueta-secundaria px-2 py-1 text-xs">Tríceps · secundario</span>
    </section>

    <section class="space-y-2">
        <p class="aviso aviso-bien p-3 text-sm">✓ Rutina guardada</p>
        <p class="aviso aviso-error p-3 text-sm">✗ Falta el nombre de la rutina</p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2" aria-label="Tarjetas de ejercicio">
        <?php foreach ($ejercicios as $ej): ?>
            <article class="tarjeta p-4">
                <h3 class="font-semibold"><?= e($ej['nombre']) ?></h3>
                <p class="texto-suave text-xs"><?= e($ej['equipamiento']) ?></p>
                <p class="aviso aviso-bien mt-2 inline-block px-3 py-1 text-sm">4 series × 10 repeticiones</p>
                <div class="relative my-3">
                    <img class="zona-media h-40 w-full object-contain p-2" alt="<?= e($ej['nombre']) ?>" src="<?= e(media($ej['imagenes'][0])) ?>">
                    <button type="button" class="boton boton-principal absolute bottom-2 right-2 px-3 py-1 text-xs">▶ Play</button>
                </div>
                <?php parcial('cuerpo', ['musculos' => $ej['musculos']]) ?>
                <ul class="mt-3 flex flex-wrap gap-1 text-xs">
                    <?php foreach ($ej['musculos'] as $m): ?>
                        <li class="etiqueta px-2 py-1 <?= $m['tipo'] === 'principal' ? 'etiqueta-principal' : 'etiqueta-secundaria' ?>"><?= e($m['nombre']) ?> · <?= e($m['tipo']) ?></li>
                    <?php endforeach ?>
                </ul>
            </article>
        <?php endforeach ?>
    </section>

    <section class="tarjeta max-w-sm space-y-3 p-6" aria-label="Formulario">
        <h2 class="titulo">Área de socios</h2>
        <label class="block text-sm">Usuario <input class="campo mt-1 w-full px-3 py-2" placeholder="ana"></label>
        <label class="block text-sm">Músculo <select class="campo mt-1 w-full px-3 py-2"><option>Todos</option><option>Pectoral</option></select></label>
        <label class="block text-sm">Notas <textarea class="campo mt-1 w-full px-3 py-2" rows="2"></textarea></label>
        <label class="block text-sm">Solo lectura <input class="campo mt-1 w-full px-3 py-2" value="ana" readonly></label>
        <label class="flex gap-2 text-sm"><input type="checkbox" checked> Activo</label>
        <button type="button" class="boton boton-principal w-full py-2">Entrar</button>
    </section>

    <section class="tarjeta overflow-x-auto">
        <table class="tabla w-full text-left text-sm">
            <thead class="texto-suave border-b"><tr><th class="p-3">Usuario</th><th class="p-3">Rol</th><th class="p-3">Estado</th></tr></thead>
            <tbody>
                <tr><td class="p-3">ana</td><td class="p-3">socia</td><td class="p-3">Activa</td></tr>
                <tr class="texto-suave"><td class="p-3">rocky</td><td class="p-3">socio</td><td class="p-3">De baja</td></tr>
            </tbody>
        </table>
    </section>

    <pre class="codigo overflow-x-auto p-3 text-xs">GET /ejercicios → 200</pre>
    <p class="texto-suave">No hay ejercicios con esos filtros.</p>
</main>
</body>
</html>
