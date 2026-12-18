<?php
// Dibuja el cuerpo (frente y espalda). Recibe $musculos: [['zona_svg' => 'chest', 'tipo' => 'principal'], ...]
static $dibujo = null;
$dibujo ??= json_decode(file_get_contents(__DIR__ . '/../../../datos/cuerpo.json'), true);

$tipos = [];   // zona => principal | secundario
$nombres = []; // zona => nombres de los músculos, para el texto al pasar el ratón
foreach ($musculos as $m) {
    if (($tipos[$m['zona_svg']] ?? null) !== 'principal') {
        $tipos[$m['zona_svg']] = $m['tipo'];
    }
    $nombres[$m['zona_svg']][] = $m['nombre'];
}

$noSonMusculos = ['head', 'hair', 'hands', 'feet', 'knees', 'ankles', 'neck'];
$caras = ['front' => ['Frente', '0 0 724 1448'], 'back' => ['Espalda', '724 0 724 1448']];
?>
<div class="cuerpo-fondo flex justify-center gap-1 px-2 pb-2 pt-3">
    <?php foreach ($caras as $cara => [$titulo, $caja]): ?>
        <figure class="min-w-0 flex-1">
            <svg viewBox="<?= $caja ?>" class="mx-auto h-64 w-full" role="img" aria-label="Cuerpo: <?= strtolower($titulo) ?>">
                <path d="<?= e($dibujo['contorno'][$cara]) ?>" class="cuerpo-contorno" stroke-width="1" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
                <?php foreach ($dibujo[$cara] as $zona):
                    $slug = $zona['slug'];
                    $tipo = $tipos[$slug] ?? null;
                    $clase = 'musculo' . ($tipo ? " musculo-$tipo" : (in_array($slug, $noSonMusculos) ? ' musculo-neutro' : ''));
                ?>
                    <g stroke-width="0.6" class="<?= $clase ?> transition-opacity <?= $tipo ? 'hover:opacity-70' : '' ?>">
                        <?php if ($tipo): ?><title><?= e(implode(', ', $nombres[$slug]) . " ($tipo)") ?></title><?php endif ?>
                        <?php foreach ($zona['path'] as $trazos): foreach ($trazos as $d): ?>
                            <path d="<?= e($d) ?>" vector-effect="non-scaling-stroke" />
                        <?php endforeach; endforeach ?>
                    </g>
                <?php endforeach ?>
            </svg>
            <figcaption class="mt-1 text-center text-[10px] font-medium uppercase tracking-widest texto-suave"><?= $titulo ?></figcaption>
        </figure>
    <?php endforeach ?>
</div>
