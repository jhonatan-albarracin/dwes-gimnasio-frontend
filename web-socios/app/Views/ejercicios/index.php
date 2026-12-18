<h1 class="titulo">Ejercicios</h1>
<p class="texto-suave mb-6 text-sm">Músculos: <span class="etiqueta etiqueta-principal px-2">principal</span> <span class="etiqueta etiqueta-secundaria px-2">ayudan</span></p>
<form method="get" action="/" class="tarjeta mb-6 flex flex-wrap items-end gap-3 p-4">
    <label class="texto-suave text-xs font-medium">Buscar
        <input name="buscar" value="<?= e($filtros['buscar'] ?? '') ?>" placeholder="Sentadilla" class="campo mt-1 block px-3 py-2 text-sm">
    </label>
    <label class="texto-suave text-xs font-medium">Músculo
        <select name="musculo" class="campo mt-1 block px-3 py-2 text-sm">
            <option value="">Todos</option>
            <?php foreach ($musculos as $m): ?>
                <option value="<?= e($m['id']) ?>" <?= ($filtros['musculo'] ?? 0) === $m['id'] ? 'selected' : '' ?>><?= e($m['nombre']) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <label class="texto-suave text-xs font-medium">Equipamiento
        <select name="equipamiento" class="campo mt-1 block px-3 py-2 text-sm">
            <option value="">Todo</option>
            <?php foreach ($equipamientos as $q): ?>
                <option <?= ($filtros['equipamiento'] ?? '') === $q ? 'selected' : '' ?>><?= e($q) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <button class="boton boton-principal px-4 py-2 text-sm font-semibold">Filtrar</button>
    <a href="/" class="enlace texto-suave py-2 text-sm">Quitar filtros</a>
</form>
<?php if (!$ejercicios): ?>
    <p class="texto-suave">No hay ejercicios con esos filtros.</p>
<?php endif ?>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($ejercicios as $ejercicio) parcial('ejercicio', ['ejercicio' => $ejercicio]) ?>
</div>
