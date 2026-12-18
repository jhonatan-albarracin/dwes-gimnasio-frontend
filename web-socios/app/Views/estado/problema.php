<div class="tarjeta mx-auto max-w-xl p-6">
    <?php if ($error->codigo === 0): ?>
        <h1 class="titulo">No encuentro la API</h1>
        <p class="mt-3">La web funciona, pero nadie contesta en el backend. Comprueba que el contenedor <code>backend</code> está arrancado.</p>
    <?php elseif (in_array($error->detalle, ['Not Found', 'Method Not Allowed'])): ?>
        <h1 class="titulo">La API contesta, pero le falta algo</h1>
        <p class="mt-3">He llamado a esta ruta y la API dice que no la tiene:</p>
    <?php else: ?>
        <h1 class="titulo">La API ha contestado con un error</h1>
    <?php endif ?>
    <pre class="codigo mt-4 overflow-x-auto p-3 text-sm"><?= e($error->getMessage()) ?></pre>
</div>
