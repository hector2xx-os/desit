<?php
$titulo = 'Cotizaciones';
$css = 'css/cotizaciones.css?v=3'; // ?v= obliga al navegador a recargar el CSS

// Única fuente de los precios del sitio
$paquetes = [
    ['video' => 'basico', 'nombre' => 'Básico',      'precio' => 1500, 'descripcion' => '1 hora de sesión y 10 fotos digitales.'],
    ['video' => 'premium', 'nombre' => 'Premium',     'precio' => 3000, 'descripcion' => '3 horas de sesión y 30 fotos digitales.'],
    ['video' => 'boda', 'nombre' => 'Boda',        'precio' => 8000, 'descripcion' => '6 horas de cobertura y 300 fotos editadas.'],
    ['video' => 'xv', 'nombre' => 'XV años',     'precio' => 6000, 'descripcion' => '4 horas de sesión y 150 fotos editadas.'],
    ['video' => 'corporativo', 'nombre' => 'Corporativo', 'precio' => 4500, 'descripcion' => '3 horas de evento y 100 fotos editadas.'],
];

$scripts = '<script src="js/cotizaciones.js"></script>';
include 'header.php';
?>

<h1 class="text-center mb-4">Paquetes y cotizaciones</h1>

<!-- Tarjetas de paquetes con video de fondo -->
<div class="row g-4 justify-content-center mb-5">
    <?php foreach ($paquetes as $p): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card tarjeta-video h-100">
                <video autoplay muted loop playsinline preload="metadata"
                       poster="fotos/paquetes/<?= $p['video'] ?>.jpg">
                    <source src="fotos/paquetes/<?= $p['video'] ?>.mp4" type="video/mp4">
                </video>
                <div class="tarjeta-texto">
                    <h2><?= htmlspecialchars($p['nombre']) ?></h2>
                    <p class="descripcion"><?= htmlspecialchars($p['descripcion']) ?></p>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="precio">$<?= number_format($p['precio']) ?></span>
                        <a href="reservar.php" class="btn btn-outline-dark btn-sm">Reservar</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Calculadora: opciones a la izquierda, resumen a la derecha -->
<h2 class="titulo-calc text-center">Calcula tu cotización</h2>
<div class="calculadora row g-0">
    <div class="col-md-7 opciones">
        <div class="mb-4">
            <label for="paqueteCot" class="form-label">Paquete</label>
            <select id="paqueteCot" class="form-select">
                <option value="0">Selecciona un paquete</option>
                <?php foreach ($paquetes as $p): ?>
                    <option value="<?= $p['precio'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label for="horas" class="form-label">Horas extra (cada una $500)</label>
            <input type="number" id="horas" class="form-control" min="0" max="10" value="0">
        </div>

        <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" id="album" value="1200">
            <label class="form-check-label" for="album">Álbum impreso (+$1,200)</label>
        </div>
    </div>

    <div class="col-md-5 resumen">
        <span class="etiqueta">Tu cotización</span>
        <p class="fila">Subtotal <span id="subtotal">$0.00</span></p>
        <p class="fila">IVA (16%) <span id="iva">$0.00</span></p>
        <p class="total-txt">Total</p>
        <p id="total">$0.00</p>
        <a href="reservar.php" class="btn btn-dark w-100">Reservar ahora</a>
    </div>
</div>

<?php include 'footer.php'; ?>