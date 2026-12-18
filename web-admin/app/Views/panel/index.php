<h1 class="titulo mb-6">Resumen</h1>
<div class="grid gap-4 sm:grid-cols-3">
    <?php foreach ([['Socios activos', $resumen['socios_activos'], '/socios'],
                    ['Ejercicios activos', $resumen['ejercicios_activos'], '/ejercicios'],
                    ['Rutinas creadas', $resumen['rutinas'], '/socios']] as [$titulo, $cifra, $enlace]): ?>
        <a href="<?= $enlace ?>" class="tarjeta p-6">
            <p class="texto-suave text-sm"><?= $titulo ?></p>
            <p class="text-4xl font-black"><?= e($cifra) ?></p>
        </a>
    <?php endforeach ?>
</div>
