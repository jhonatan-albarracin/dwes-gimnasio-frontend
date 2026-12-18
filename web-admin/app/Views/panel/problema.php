<div class="tarjeta p-6">
    <h1 class="titulo"><?= $error->codigo === 0 ? 'No encuentro la API' : 'La API ha contestado con un error' ?></h1>
    <pre class="codigo mt-4 overflow-x-auto p-3 text-sm"><?= e($error->getMessage()) ?></pre>
</div>
