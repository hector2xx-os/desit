<?php
$titulo = 'Inicio';
$css = 'css/index.css?v=5'; // ?v= obliga al navegador a recargar el CSS
include 'header.php';
?>

<section class="hero text-center text-white rounded overflow-hidden mb-5">
    <video class="hero-video" autoplay muted loop playsinline
           poster="fotos/imgtrabajo1.jpeg">
        <source src="fotos/video.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>

    <div class="hero-contenido px-3">
        <h1 class="display-5 fw-bold">Capturamos tus momentos más importantes</h1>
        <p class="lead">Bodas, XV años, retratos y eventos corporativos.</p>
        <a href="cotizaciones.php" class="btn btn-dark btn-lg me-2 mb-2">Ver cotizaciones</a>
        <a href="reservar.php" class="btn btn-outline-dark btn-lg mb-2">Reservar una sesión</a>
    </div>
</section>

<img src="fotos/fotobienvenida1.jpg" class="img-fluid rounded w-100 mb-5"
     style="max-height: 400px; object-fit: cover;" alt="Trabajo destacado del estudio">

<div class="row g-4 text-center">
    <div class="col-md-4">
        <div class="card card-body h-100 card-foto" style="background-image: linear-gradient(rgba(11,11,11,.35), rgba(11,11,11,.75)), url('fotos/boda.jpg');">
            <h2 class="h5">Bodas</h2>
            <p class="mb-0">Cobertura de tu día especial, desde la preparación hasta la fiesta.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body h-100 card-foto" style="background-image: linear-gradient(rgba(11,11,11,.35), rgba(11,11,11,.75)), url('fotos/bautizo.jpg');">
            <h2 class="h5">Bautizos</h2>
            <p class="mb-0">Recuerdos llenos de ternura del primer gran día de tu familia.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-body h-100 card-foto" style="background-image: linear-gradient(rgba(11,11,11,.35), rgba(11,11,11,.75)), url('fotos/retrato.jpg');">
            <h2 class="h5">Retratos</h2>
            <p class="mb-0">Fotografías personales y familiares, con luz natural y buen ambiente.</p>
        </div>
    </div>
</div>

<div class="text-center mt-5">
    <p class="mb-2">¿Quieres saber lo que dicen nuestros clientes?</p>
    <a href="comunidad.php" class="btn btn-link">Ver la comunidad</a>
</div>

<?php include 'footer.php'; ?>