<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SacaPecho &amp; GanaCulo</title>
    <link rel="icon" href="<?= e(imagenDelTema('favicon')) ?>">
    <script src="/js/modo.js"></script>
    <script src="/js/tailwind.js"></script>
    <link rel="stylesheet" href="/css/base.css">
    <style><?= tema()['css'] ?? '' /* la API solo entrega CSS ya comprobado */ ?></style>
    <script src="/js/animaciones.js" defer></script>
</head>
<body class="min-h-screen">
    <?php parcial('cabecera') ?>
    <main class="mx-auto max-w-6xl px-4 py-8"><?= $contenido ?></main>
    <footer class="texto-suave mx-auto max-w-6xl px-4 pb-8 text-xs">
        Ejercicio de clase. Ejercicios y animaciones: flow-exercise-dataset (MIT / CC0).
        Dibujos del cuerpo: react-native-body-highlighter (MIT), vía anatome.
    </footer>
</body>
</html>
