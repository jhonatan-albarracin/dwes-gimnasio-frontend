<div class="mb-6 flex items-center justify-between">
    <h1 class="titulo">Ejercicios</h1>
    <a href="/ejercicios/nuevo" class="boton boton-principal px-4 py-2 text-sm font-semibold">Nuevo ejercicio</a>
</div>
<div class="tarjeta overflow-x-auto">
    <table class="tabla w-full text-left text-sm">
        <thead class="texto-suave border-b text-xs uppercase">
            <tr><th class="p-3">Imagen</th><th class="p-3">Nombre</th><th class="p-3">Equipamiento</th><th class="p-3">Músculo principal</th><th class="p-3">Estado</th><th class="p-3"><span class="sr-only">Acciones</span></th></tr>
        </thead>
        <tbody>
            <?php foreach ($ejercicios as $ej): ?>
                <tr class="last:border-0 <?= $ej['activo'] ? '' : 'texto-suave' ?>">
                    <td class="p-2">
                        <?php if ($ej['imagenes']): ?>
                            <img src="<?= e(media($ej['imagenes'][0])) ?>" alt="" loading="lazy" class="zona-media h-12 w-16 object-contain p-1">
                        <?php else: ?>—<?php endif ?>
                    </td>
                    <td class="p-3 font-medium"><?= e($ej['nombre']) ?></td>
                    <td class="p-3"><?= e($ej['equipamiento']) ?></td>
                    <td class="p-3"><?= e(implode(', ', array_column(array_filter($ej['musculos'], fn ($m) => $m['tipo'] === 'principal'), 'nombre'))) ?></td>
                    <td class="p-3"><?= $ej['activo'] ? 'Activo' : 'De baja' ?></td>
                    <td class="p-3 text-right"><a href="/ejercicios/<?= e($ej['id']) ?>" class="enlace">Editar</a></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
