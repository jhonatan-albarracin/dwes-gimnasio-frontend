<h1 class="titulo mb-2">Taller de diseño</h1>
<p class="texto-suave mb-6 text-sm">Aquí creas y pruebas un tema. Nada cambia en el gimnasio hasta que lo publicas. Los borradores son las carpetas de <code>temas/</code>.</p>

<?php if ($error): ?>
    <p class="aviso aviso-error mb-6 p-3 text-sm" role="alert"><?= e($error) ?></p>
<?php endif ?>

<form method="post" action="/taller" class="tarjeta mb-6 flex flex-wrap items-end gap-3 p-4">
    <?= csrf() ?>
    <label class="text-sm">Nombre (minúsculas y guiones)
        <input name="slug" required pattern="[a-z0-9][a-z0-9-]{1,30}" placeholder="mi-tema" class="campo mt-1 block px-3 py-2">
    </label>
    <label class="text-sm">Partir de
        <select name="base" class="campo mt-1 block px-3 py-2">
            <?php foreach ($temas as $t): ?>
                <option value="<?= e($t['slug']) ?>"><?= e($t['nombre']) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button class="boton boton-principal px-4 py-2 text-sm">Empezar</button>
</form>

<?php if (!$borradores): ?>
    <p class="texto-suave">Todavía no tienes borradores.</p>
<?php endif ?>
<ul class="grid gap-3 md:grid-cols-2">
    <?php foreach ($borradores as $b): ?>
        <li class="tarjeta flex items-center justify-between gap-3 p-4">
            <a href="/taller/<?= e($b['slug']) ?>" class="enlace font-semibold"><?= e($b['slug']) ?></a>
            <span class="text-sm <?= $b['valido'] ? 'aviso-bien' : 'aviso-error' ?>"><?= $b['valido'] ? '✓ Pasa las revisiones' : '✗ Tiene fallos' ?></span>
        </li>
    <?php endforeach ?>
</ul>
