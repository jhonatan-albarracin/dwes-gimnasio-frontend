<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión · SacaPecho &amp; GanaCulo</title>
    <link rel="icon" href="<?= e(imagenDelTema('favicon')) ?>">
    <script src="/js/modo.js"></script>
    <script src="/js/tailwind.js"></script>
    <link rel="stylesheet" href="/css/base.css">
    <style><?= tema()['css'] ?? '' /* la API solo entrega CSS ya comprobado */ ?></style>
</head>
<body class="min-h-screen">
    <header class="app-header">
        <nav class="app-nav mx-auto flex max-w-5xl flex-wrap items-center gap-6 px-4 py-4">
            <a href="/" class="text-lg font-black uppercase"><img src="<?= e(imagenDelTema('logo')) ?>" alt="" class="logo mr-2 inline-block align-middle">SacaPecho &amp; GanaCulo <span class="ml-1 rounded px-2 py-0.5 text-xs">Gestión</span></a>
            <?php if (!empty($_SESSION['token'])): ?>
                <a href="/socios" class="text-sm">Usuarios</a>
                <a href="/ejercicios" class="text-sm">Ejercicios</a>
                <a href="/temas" class="text-sm">Temas</a>
                <a href="/taller" class="text-sm">Taller</a>
                <form method="post" action="/logout" class="app-nav-fin flex items-center gap-3">
                    <?= csrf() ?>
                    <span class="text-sm"><?= e($_SESSION['usuario']) ?></span>
                    <button class="boton px-3 py-1 text-sm">Salir</button>
                </form>
            <?php endif ?>
            <label class="text-sm"><span class="sr-only">Modo de color</span>
                <select data-elegir-modo class="campo px-2 py-1 text-sm"><option value="sistema">Sistema</option><option value="claro">Claro</option><option value="oscuro">Oscuro</option></select>
            </label>
        </nav>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-8">
        <?php if (!empty($_SESSION['aviso'])): ?>
            <p class="aviso aviso-bien mb-6 p-3 text-sm" role="status"><?= e($_SESSION['aviso']) ?></p>
            <?php unset($_SESSION['aviso']) ?>
        <?php endif ?>
        <?= $contenido ?>
    </main>
</body>
</html>
