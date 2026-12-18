<article class="tarjeta p-4">
    <h3 class="font-semibold"><?= e($ejercicio['nombre']) ?></h3>
    <p class="texto-suave text-xs"><?= e($ejercicio['equipamiento']) ?></p>
    <?php if (isset($ejercicio['series'])): ?>
        <p class="aviso aviso-bien mt-2 inline-block px-3 py-1 text-sm font-medium"><?= e($ejercicio['series']) ?> series × <?= e($ejercicio['repeticiones']) ?> repeticiones</p>
    <?php endif ?>
    <?php $imagenes = array_map('media', $ejercicio['imagenes']) ?>
    <div class="relative my-3">
        <?php if ($imagenes): ?>
            <img class="zona-media h-40 w-full object-contain p-2" alt="<?= e($ejercicio['nombre']) ?>"
                 src="<?= e($imagenes[0]) ?>" data-imagenes="<?= e(json_encode($imagenes)) ?>">
        <?php else: ?>
            <p class="zona-media grid h-40 place-items-center text-sm">Sin imagen</p>
        <?php endif ?>
        <?php if (count($imagenes) > 1): ?>
            <button type="button" data-play
                    class="boton boton-principal absolute bottom-2 right-2 px-3 py-1 text-xs font-semibold">▶ Play</button>
        <?php endif ?>
    </div>
    <?php parcial('cuerpo', ['musculos' => $ejercicio['musculos']]) ?>
    <ul class="mt-3 flex flex-wrap gap-1 text-xs">
        <?php foreach ($ejercicio['musculos'] as $m): ?>
            <li class="etiqueta px-2 py-1 <?= $m['tipo'] === 'principal' ? 'etiqueta-principal' : 'etiqueta-secundaria' ?>"><?= e($m['nombre']) ?> · <?= e($m['tipo']) ?></li>
        <?php endforeach ?>
    </ul>
    <details class="mt-3 text-sm">
        <summary class="texto-suave cursor-pointer">Cómo se hace</summary>
        <p class="mt-2"><?= e($ejercicio['instrucciones']) ?></p>
    </details>
</article>
