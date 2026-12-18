<div class="mb-6 flex items-center justify-between">
    <h1 class="titulo">Mis rutinas</h1>
    <a href="/rutinas/nueva" class="boton boton-principal px-4 py-2 text-sm font-semibold">Nueva rutina</a>
</div>
<?php if (!$rutinas): ?>
    <p class="texto-suave">Todavía no tienes ninguna rutina. Crea la primera.</p>
<?php endif ?>
<ul class="space-y-3">
    <?php foreach ($rutinas as $r): ?>
        <li><a href="/rutinas/<?= e($r['id']) ?>" class="tarjeta flex justify-between p-4">
            <span class="font-semibold"><?= e($r['nombre']) ?></span>
            <span class="texto-suave text-sm"><?= count($r['ejercicios']) ?> ejercicios</span>
        </a></li>
    <?php endforeach ?>
</ul>
