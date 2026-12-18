<div class="mb-6 flex items-center justify-between">
    <h1 class="titulo">Usuarios</h1>
    <a href="/socios/nuevo" class="boton boton-principal px-4 py-2 text-sm font-semibold">Dar de alta</a>
</div>
<div class="tarjeta overflow-x-auto">
    <table class="tabla w-full text-left text-sm">
        <thead class="texto-suave border-b text-xs uppercase">
            <tr><th class="p-3">Nombre</th><th class="p-3">Usuario</th><th class="p-3">Rol</th><th class="p-3">Rutinas</th><th class="p-3">Estado</th><th class="p-3"><span class="sr-only">Acciones</span></th></tr>
        </thead>
        <tbody>
            <?php foreach ($socios as $s): ?>
                <tr class="last:border-0 <?= $s['activo'] ? '' : 'texto-suave' ?>">
                    <td class="p-3 font-medium"><?= e($s['nombre']) ?></td>
                    <td class="p-3"><?= e($s['usuario']) ?></td>
                    <td class="p-3"><?= $s['rol'] === 'admin' ? 'Personal' : 'Socio' ?></td>
                    <td class="p-3"><?= e($s['rutinas']) ?></td>
                    <td class="p-3"><?= $s['activo'] ? 'Activo' : 'De baja' ?></td>
                    <td class="p-3 text-right"><a href="/socios/<?= e($s['id']) ?>" class="enlace">Editar</a></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
