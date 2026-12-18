<h1 class="titulo mb-6"><?= $rutina['id'] ? 'Cambiar rutina' : 'Nueva rutina' ?></h1>
<form method="post" action="/rutinas<?= $rutina['id'] ? '/' . e($rutina['id']) : '' ?>" class="space-y-6">
    <?= csrf() ?>
    <label class="block max-w-md text-sm font-medium">Nombre de la rutina
        <input name="nombre" required maxlength="80" value="<?= e($rutina['nombre']) ?>" placeholder="Lunes de pierna"
               class="campo mt-1 w-full px-3 py-2">
    </label>
    <fieldset>
        <legend class="mb-2 text-sm font-medium">Marca los ejercicios y pon series y repeticiones</legend>
        <div class="grid gap-2 md:grid-cols-2">
            <?php foreach ($ejercicios as $ej): $ya = $elegidos[$ej['id']] ?? null ?>
                <div class="tarjeta flex items-center gap-3 p-3 has-checked:ring-2">
                    <label class="flex flex-1 items-center gap-3 text-sm">
                        <input type="checkbox" name="elegidos[]" value="<?= e($ej['id']) ?>" <?= $ya ? 'checked' : '' ?> class="size-5">
                        <?= e($ej['nombre']) ?>
                    </label>
                    <label class="texto-suave text-xs">Series
                        <input type="number" min="1" max="20" name="series[<?= e($ej['id']) ?>]" value="<?= e($ya['series'] ?? 3) ?>" class="campo block w-16 px-2 py-1">
                    </label>
                    <label class="texto-suave text-xs">Reps
                        <input type="number" min="1" max="200" name="repeticiones[<?= e($ej['id']) ?>]" value="<?= e($ya['repeticiones'] ?? 10) ?>" class="campo block w-16 px-2 py-1">
                    </label>
                </div>
            <?php endforeach ?>
        </div>
    </fieldset>
    <button class="boton boton-principal px-5 py-2 font-semibold">Guardar rutina</button>
</form>
