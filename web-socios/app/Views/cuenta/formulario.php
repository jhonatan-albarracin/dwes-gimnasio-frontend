<div class="tarjeta mx-auto max-w-sm p-6">
    <h1 class="titulo mb-4">Cambiar contraseña</h1>
    <?php if ($error): ?>
        <p class="aviso aviso-error mb-4 p-3 text-sm" role="alert"><?= e($error) ?></p>
    <?php elseif ($hecho): ?>
        <p class="aviso aviso-bien mb-4 p-3 text-sm" role="status">Contraseña cambiada.</p>
    <?php endif ?>
    <form method="post" action="/mi-cuenta" class="space-y-4">
        <?= csrf() ?>
        <label class="block text-sm font-medium">Contraseña actual
            <input name="actual" type="password" required class="campo mt-1 w-full px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Contraseña nueva (8 caracteres o más)
            <input name="nueva" type="password" required minlength="8" class="campo mt-1 w-full px-3 py-2">
        </label>
        <button class="boton boton-principal w-full py-2 font-semibold">Guardar</button>
    </form>
</div>
