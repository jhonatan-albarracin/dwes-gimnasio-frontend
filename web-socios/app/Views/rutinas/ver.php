<div class="mb-6 flex flex-wrap items-center gap-3">
    <h1 class="titulo app-nav-inicio mr-auto"><?= e($rutina['nombre']) ?></h1>
    <a href="/rutinas/<?= e($rutina['id']) ?>/editar" class="boton boton-principal px-4 py-2 text-sm font-semibold">Cambiar</a>
    <form method="post" action="/rutinas/<?= e($rutina['id']) ?>/borrar">
        <?= csrf() ?>
        <button class="boton boton-peligro px-4 py-2 text-sm">Borrar</button>
    </form>
</div>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($rutina['ejercicios'] as $ejercicio) parcial('ejercicio', ['ejercicio' => $ejercicio]) ?>
</div>
