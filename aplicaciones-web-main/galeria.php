<?php
$titulo = 'Trabajos previos';
$css = 'css/galeria.css?v=3'; // ?v= obliga al navegador a recargar el CSS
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

<div id="carruselTrabajos" class="carousel slide mx-auto"
     data-bs-ride="carousel" style="max-width: 1000px;">
    <!-- Puntos de navegación: uno por foto -->
    <div class="carousel-indicators">
        <?php foreach ($trabajos as $n => $t): ?>
            <button type="button" data-bs-target="#carruselTrabajos"
                    data-bs-slide-to="<?= $n ?>"
                    class="<?= $n === 0 ? 'active' : '' ?>"></button>
        <?php endforeach; ?>
    </div>

    <!-- Las diapositivas -->
     <div class="carousel-inner rounded">
    <?php foreach ($trabajos as $n => $t): ?>
       <div class="carousel-item <?= $n === 0 ? 'active' : '' ?>">
    <div class="marco-foto" style="--ar: <?= $t['ancho'] ?> / <?= $t['alto'] ?>; --arn: <?= round($t['ancho'] / $t['alto'], 4) ?>;">
        <img src="<?= $t['archivo'] ?>" alt="<?= $t['texto'] ?>"
             width="<?= $t['ancho'] ?>" height="<?= $t['alto'] ?>">
        <div class="carousel-caption d-none d-md-block">
            <h5><?= $t['texto'] ?></h5>
        </div>
    </div>
</div>
    <?php endforeach; ?>
</div>

    <!-- Flechas -->
    <button class="carousel-control-prev" type="button"
            data-bs-target="#carruselTrabajos" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button"
            data-bs-target="#carruselTrabajos" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
    </button>
</div>

<?php include 'footer.php'; ?>