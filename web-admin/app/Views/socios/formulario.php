<div class="tarjeta mx-auto max-w-md p-6">
    <h1 class="titulo mb-4"><?= $socio['id'] ? 'Editar usuario' : 'Dar de alta' ?></h1>
    <?php if ($error): ?>
        <p class="aviso aviso-error mb-4 p-3 text-sm" role="alert"><?= e($error) ?></p>
    <?php endif ?>
    <form method="post" action="/socios<?= $socio['id'] ? '/' . e($socio['id']) : '' ?>" class="space-y-4">
        <?= csrf() ?>
        <label class="block text-sm font-medium">Usuario (minúsculas, sin espacios)
            <input name="usuario" required minlength="3" maxlength="30" value="<?= e($socio['usuario']) ?>" <?= $socio['id'] ? 'readonly' : '' ?>
                   class="campo mt-1 w-full px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Nombre
            <input name="nombre" required maxlength="100" value="<?= e($socio['nombre']) ?>" class="campo mt-1 w-full px-3 py-2">
        </label>
        <label class="block text-sm font-medium"><?= $socio['id'] ? 'Contraseña nueva (déjala vacía para no cambiarla)' : 'Contraseña inicial (8 caracteres o más)' ?>
            <input name="password" type="password" minlength="8" autocomplete="new-password" <?= $socio['id'] ? '' : 'required' ?> class="campo mt-1 w-full px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Rol
            <select name="rol" class="campo mt-1 w-full px-3 py-2">
                <option value="socio">Socio</option>
                <option value="admin" <?= $socio['rol'] === 'admin' ? 'selected' : '' ?>>Personal del gimnasio</option>
            </select>
        </label>
        <?php if ($socio['id']): ?>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="activo" <?= $socio['activo'] ? 'checked' : '' ?> class="size-4"> Activo (si lo desmarcas, no puede entrar)</label>
        <?php endif ?>
        <button class="boton boton-principal w-full py-2 font-semibold">Guardar</button>
    </form>
</div>
