<div class="tarjeta mx-auto max-w-2xl p-6">
    <h1 class="titulo mb-4"><?= $ejercicio['id'] ? 'Editar ejercicio' : 'Nuevo ejercicio' ?></h1>
    <?php if ($error): ?>
        <p class="aviso aviso-error mb-4 p-3 text-sm" role="alert"><?= e($error) ?></p>
    <?php endif ?>
    <form method="post" action="/ejercicios<?= $ejercicio['id'] ? '/' . e($ejercicio['id']) : '' ?>" enctype="multipart/form-data" class="space-y-4">
        <?= csrf() ?>
        <label class="block text-sm font-medium">Nombre
            <input name="nombre" required maxlength="100" value="<?= e($ejercicio['nombre']) ?>" class="campo mt-1 w-full px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Equipamiento
            <input name="equipamiento" required maxlength="50" list="equipos" value="<?= e($ejercicio['equipamiento']) ?>" class="campo mt-1 w-full px-3 py-2">
            <datalist id="equipos"><option>Peso corporal</option><option>Barra</option><option>Mancuernas</option><option>Polea</option><option>Máquina</option></datalist>
        </label>
        <label class="block text-sm font-medium">Cómo se hace
            <textarea name="instrucciones" required maxlength="1000" rows="3" class="campo mt-1 w-full px-3 py-2"><?= e($ejercicio['instrucciones']) ?></textarea>
        </label>
        <fieldset>
            <legend class="mb-2 text-sm font-medium">Músculos (al menos uno principal)</legend>
            <div class="grid gap-2 sm:grid-cols-2">
                <?php foreach ($musculos as $m): $tipo = $ejercicio['musculos'][$m['id']] ?? '' ?>
                    <label class="flex items-center justify-between gap-2 text-sm"><?= e($m['nombre']) ?>
                        <select name="musculos[<?= e($m['id']) ?>]" class="campo px-2 py-1">
                            <option value="">—</option>
                            <option value="principal" <?= $tipo === 'principal' ? 'selected' : '' ?>>Principal</option>
                            <option value="secundario" <?= $tipo === 'secundario' ? 'selected' : '' ?>>Secundario</option>
                        </select>
                    </label>
                <?php endforeach ?>
            </div>
        </fieldset>
        <?php if ($ejercicio['imagenes']): ?>
            <img src="<?= e(media($ejercicio['imagenes'][0])) ?>" alt="Imagen actual" class="zona-media h-32 p-2">
        <?php endif ?>
        <label class="block text-sm font-medium">Imagen o GIF (PNG, JPG, GIF o WEBP, hasta 2 MB)
            <input type="file" name="imagen" accept="image/png,image/jpeg,image/gif,image/webp" class="mt-1 block w-full text-sm">
        </label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="activo" <?= $ejercicio['activo'] ? 'checked' : '' ?> class="size-4"> Activo (visible para los socios)</label>
        <button class="boton boton-principal w-full py-2 font-semibold">Guardar</button>
    </form>
</div>
