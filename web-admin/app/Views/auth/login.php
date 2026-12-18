<div class="tarjeta mx-auto max-w-sm p-6">
    <h1 class="titulo mb-4">Acceso del personal</h1>
    <?php if ($error): ?>
        <p class="aviso aviso-error mb-4 p-3 text-sm" role="alert"><?= e($error) ?></p>
    <?php endif ?>
    <form method="post" action="/login" class="space-y-4">
        <?= csrf() ?>
        <label class="block text-sm font-medium">Usuario
            <input name="usuario" required class="campo mt-1 w-full px-3 py-2">
        </label>
        <label class="block text-sm font-medium">Contraseña
            <input name="password" type="password" required class="campo mt-1 w-full px-3 py-2">
        </label>
        <button class="boton boton-principal w-full py-2 font-semibold">Entrar</button>
    </form>
    <p class="texto-suave mt-4 text-xs">Usuario de prueba: admin. Contraseña: gimnasio</p>
</div>
