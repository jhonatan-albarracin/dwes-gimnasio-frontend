<h1 class="titulo mb-2">Temas</h1>
<p class="texto-suave mb-6 text-sm">El tema cambia el aspecto de una web, no lo que hace. Cada web puede usar uno distinto.</p>

<?php if ($error): ?>
    <p class="aviso aviso-error mb-6 p-3 text-sm" role="alert"><?= e($error) ?></p>
<?php endif ?>

<form method="post" action="/temas" enctype="multipart/form-data" class="tarjeta mb-6 flex flex-wrap items-end gap-3 p-4">
    <?= csrf() ?>
    <label class="text-sm">Subir un tema (ZIP de la carpeta)
        <input type="file" name="fichero" accept=".zip" required class="campo mt-1 block px-2 py-1">
    </label>
    <button class="boton boton-principal px-4 py-2 text-sm">Subir</button>
</form>

<div class="grid gap-4 md:grid-cols-2">
    <?php foreach ($temas as $t): ?>
        <article class="tarjeta p-4">
            <h2 class="mb-1 flex items-center gap-3 font-bold">
                <?php if ($t['logo']): ?><img src="<?= e(media($t['logo'])) ?>" alt="" class="logo"><?php endif ?>
                <?= e($t['nombre']) ?>
            </h2>
            <p class="texto-suave mb-4 text-sm"><?= e($t['descripcion']) ?></p>
            <div class="flex flex-wrap items-center gap-2">
                <?php foreach (['socios' => 'web de socios', 'admin' => 'web de gestión'] as $app => $nombre): ?>
                    <?php if ($activos[$app] === $t['slug']): ?>
                        <span class="etiqueta etiqueta-principal px-3 py-1 text-sm">En uso en la <?= e($nombre) ?></span>
                    <?php else: ?>
                        <form method="post" action="/temas/activo">
                            <?= csrf() ?>
                            <input type="hidden" name="app" value="<?= e($app) ?>">
                            <input type="hidden" name="slug" value="<?= e($t['slug']) ?>">
                            <button class="boton px-3 py-1 text-sm">Usar en la <?= e($nombre) ?></button>
                        </form>
                    <?php endif ?>
                <?php endforeach ?>
                <a href="/temas/<?= e($t['slug']) ?>/descargar" class="enlace text-sm">Descargar</a>
                <?php if (!$t['de_serie'] && !in_array($t['slug'], $activos)): ?>
                    <form method="post" action="/temas/<?= e($t['slug']) ?>/borrar">
                        <?= csrf() ?>
                        <button class="boton boton-peligro px-3 py-1 text-sm">Borrar</button>
                    </form>
                <?php endif ?>
            </div>
        </article>
    <?php endforeach ?>
</div>
