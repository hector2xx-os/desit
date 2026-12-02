<?php
$titulo = 'Trabajos previos';
$css = 'css/galeria.css';
$scripts = '<script src="js/galeria.js"></script>';
include 'header.php';

// Lista de trabajos: arma la ruta de imgtrabajo1.jpeg a imgtrabajo8.jpeg
$trabajos = [];
// y lee el tamaño real (ancho x alto) de cada foto para darle un marco a su medida
for ($i = 1; $i <= 8; $i++) {
    $archivo = "fotos/imgtrabajo$i.jpeg";
    [$ancho, $alto] = @getimagesize(__DIR__ . "/$archivo") ?: [4, 3];
    $trabajos[] = [
        'archivo' => $archivo,
        'texto'   => "Trabajo $i",
        'ancho'   => $ancho,
        'alto'    => $alto,
    ];
}
?>

<h1 class="text-center mb-4">Trabajos previos</h1>

<!-- Carrusel tipo "coverflow": la foto activa al centro y las demás apiladas a los lados -->
<div id="carruselTrabajos" class="coverflow">
    <div class="cf-fondo" style="background-image: url('<?= $trabajos[0]['archivo'] ?>');"></div>

    <div class="cf-escena">
        <?php foreach ($trabajos as $n => $t): ?>
            <figure class="cf-item" data-indice="<?= $n ?>" data-texto="<?= $t['texto'] ?>"
                    style="--ar: <?= $t['ancho'] ?> / <?= $t['alto'] ?>; --arn: <?= round($t['ancho'] / $t['alto'], 4) ?>;">
                <img src="<?= $t['archivo'] ?>" alt="<?= $t['texto'] ?>"
                     width="<?= $t['ancho'] ?>" height="<?= $t['alto'] ?>" draggable="false">
            </figure>
        <?php endforeach; ?>
    </div>

    <div class="cf-texto">
        <span class="contador">01 / <?= sprintf('%02d', count($trabajos)) ?></span>
        <h2><?= $trabajos[0]['texto'] ?></h2>
    </div>

    <!-- Flechas -->
    <button class="cf-flecha cf-anterior" type="button" aria-label="Anterior"></button>
    <button class="cf-flecha cf-siguiente" type="button" aria-label="Siguiente"></button>

    <!-- Miniaturas -->
    <div class="miniaturas">
        <?php foreach ($trabajos as $n => $t): ?>
            <button type="button" data-indice="<?= $n ?>"
                    style="background-image: url('<?= $t['archivo'] ?>');"
                    aria-label="Ver <?= $t['texto'] ?>"></button>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>