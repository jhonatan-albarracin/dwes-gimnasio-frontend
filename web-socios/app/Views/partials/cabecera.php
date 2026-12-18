<header class="app-header">
    <nav class="app-nav mx-auto flex max-w-6xl flex-wrap items-center gap-6 px-4 py-4">
        <a href="/" class="text-lg font-black uppercase tracking-tight"><img src="<?= e(imagenDelTema('logo')) ?>" alt="" class="logo mr-2 inline-block align-middle">SacaPecho <span class="">&amp; GanaCulo</span></a>
        <a href="/" class="text-sm">Ejercicios</a>
        <a href="/rutinas" class="text-sm">Mis rutinas</a>
        <div class="app-nav-fin">
            <?php if (!empty($_SESSION['token'])): ?>
                <form method="post" action="/logout" class="flex items-center gap-3">
                    <?= csrf() ?>
                    <a href="/mi-cuenta" class="text-sm"><?= e($_SESSION['usuario']) ?></a>
                    <button class="boton px-3 py-1 text-sm">Salir</button>
                </form>
            <?php else: ?>
                <a href="/login" class="boton boton-principal px-4 py-2 text-sm font-semibold">Área de socios</a>
            <?php endif ?>
        </div>
        <label class="text-sm"><span class="sr-only">Modo de color</span>
            <select data-elegir-modo class="campo px-2 py-1 text-sm"><option value="sistema">Sistema</option><option value="claro">Claro</option><option value="oscuro">Oscuro</option></select>
        </label>
    </nav>
</header>
