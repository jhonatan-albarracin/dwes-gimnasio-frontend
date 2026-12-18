<p class="mb-2 text-sm"><a href="/taller" class="enlace">← Todos los borradores</a></p>
<h1 class="titulo mb-4">Borrador: <?= e($b['slug']) ?></h1>
<?php if ($error): ?>
    <p class="aviso aviso-error mb-4 p-3 text-sm" role="alert"><?= e($error) ?></p>
<?php endif ?>

<h2 class="mb-2 font-bold">1. Escaparate</h2>
<?php if ($b['css'] === null): ?>
    <p class="aviso aviso-error mb-3 p-3 text-sm">DESIGN.md no se puede leer: se ve el diseño del gimnasio. Mira la revisión de formato.</p>
<?php endif ?>
<div class="mb-2 flex flex-wrap gap-2 text-sm">
    <a class="boton px-3 py-1" target="muestra" href="/taller/<?= e($b['slug']) ?>/muestra?modo=claro">Claro</a>
    <a class="boton px-3 py-1" target="muestra" href="/taller/<?= e($b['slug']) ?>/muestra?modo=oscuro">Oscuro</a>
    <button type="button" class="boton px-3 py-1" data-ancho="360px">Móvil</button>
    <button type="button" class="boton px-3 py-1" data-ancho="100%">Ordenador</button>
    <a class="enlace py-1" target="_blank" href="/taller/<?= e($b['slug']) ?>/muestra">Abrir en otra pestaña</a>
</div>
<iframe name="muestra" title="Escaparate del tema" src="/taller/<?= e($b['slug']) ?>/muestra" class="tarjeta mb-8 block w-full" style="height:36rem"></iframe>

<h2 class="mb-2 font-bold">2. Revisión WCAG y UI-UX</h2>
<p class="aviso mb-3 p-3 text-sm <?= $b['valido'] ? 'aviso-bien' : 'aviso-error' ?>" role="status"><?= $b['valido'] ? 'Pasa las revisiones automáticas.' : 'No se puede publicar: hay fallos.' ?></p>
<ul class="tarjeta mb-8 space-y-2 p-4 text-sm">
    <?php foreach ($b['informe'] as $r): ?>
        <li>
            <span class="<?= ['pasa' => 'aviso-bien', 'falla' => 'aviso-error', 'aviso' => ''][$r['estado']] ?> font-semibold"><?= ['pasa' => '✓ Pasa', 'falla' => '✗ Falla', 'aviso' => '! Aviso'][$r['estado']] ?></span>
            · <strong><?= e($r['id']) ?></strong> (<?= e($r['criterio']) ?>) · <?= e($r['titulo']) ?>
            <?php if ($r['problemas']): ?>
                <ul class="texto-suave ml-6 list-disc">
                    <?php foreach ($r['problemas'] as $p): ?><li><?= e($p) ?></li><?php endforeach ?>
                </ul>
            <?php endif ?>
        </li>
    <?php endforeach ?>
</ul>

<h2 class="mb-2 font-bold">3. Ficheros del tema</h2>
<form method="post" action="/taller/<?= e($b['slug']) ?>" enctype="multipart/form-data" class="tarjeta mb-8 space-y-4 p-4">
    <?= csrf() ?>
    <label class="block text-sm font-semibold">DESIGN.md: el sistema de diseño
        <textarea name="design" rows="20" spellcheck="false" class="campo mt-1 w-full p-2 font-mono text-xs"><?= "\n" . e($b['design']) ?></textarea>
    </label>
    <label class="block text-sm font-semibold">theme.css: las formas
        <textarea name="theme" rows="10" spellcheck="false" class="campo mt-1 w-full p-2 font-mono text-xs"><?= "\n" . e($b['theme']) ?></textarea>
    </label>
    <div class="flex flex-wrap gap-6">
        <?php foreach (['logo' => 'Logo', 'favicon' => 'Favicon'] as $cual => $nombre): ?>
            <label class="text-sm"><?= $nombre ?> (SVG o PNG)
                <?php if ($b[$cual]): ?><img src="<?= e($b[$cual]) ?>" alt="<?= $nombre ?> actual" class="logo my-1 block"><?php endif ?>
                <input type="file" name="<?= $cual ?>" accept=".svg,.png" class="campo mt-1 block px-2 py-1">
            </label>
        <?php endforeach ?>
    </div>
    <button class="boton boton-principal px-4 py-2 text-sm">Guardar y revisar</button>
    <p class="texto-suave text-xs">Si editas los ficheros con VS Code u OpenCode, recarga esta página antes de guardar.</p>
</form>

<h2 class="mb-2 font-bold">4. Empaquetar y publicar</h2>
<form method="post" action="/taller/<?= e($b['slug']) ?>/publicar" class="tarjeta space-y-2 p-4 text-sm">
    <?= csrf() ?>
    <p class="font-semibold">Revisión tuya (lo que un programa no ve):</p>
    <?php foreach ($aMano as $i => $punto): ?>
        <label class="flex gap-2"><input type="checkbox" name="revisado[]" value="<?= $i ?>" required> <?= e($punto) ?></label>
    <?php endforeach ?>
    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button class="boton boton-principal px-4 py-2" <?= $b['valido'] ? '' : 'disabled' ?>>Publicar en el gimnasio</button>
        <a href="/taller/<?= e($b['slug']) ?>/descargar" class="enlace">Descargar el ZIP</a>
    </div>
</form>
<script>
document.querySelectorAll('[data-ancho]').forEach(b => b.onclick = () => document.querySelector('iframe').style.width = b.dataset.ancho);
</script>
