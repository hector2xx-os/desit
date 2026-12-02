<?php
$titulo = 'Quiénes somos';
$css = 'css/nosotros.css?v=3'; // ?v= obliga al navegador a recargar el CSS
include 'header.php';
?>

<!-- Intro: texto a la izquierda, foto a la derecha -->
<section class="intro-nos row align-items-center g-5 mb-5">
    <div class="col-lg-6">
        <h1>Quiénes somos</h1>
        <p class="lead mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
            incididunt ut labore et dolore magna aliqua.
        </p>
    </div>
    <div class="col-lg-6">
        <img src="fotos/imgtrabajo7.jpeg" class="foto-intro w-100" alt="Trabajo del estudio">
    </div>
</section>

<!-- Visión y misión: dos columnas de texto separadas por una línea -->
<section class="vm row g-0 mb-5">
    <div class="col-md-6 vm-item">
        <span class="etiqueta">Visión</span>
        <p class="mb-0">
            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere
            erat a ante venenatis dapibus posuere velit aliquet.
        </p>
    </div>
    <div class="col-md-6 vm-item">
        <span class="etiqueta">Misión</span>
        <p class="mb-0">
            Sed posuere consectetur est at lobortis. Cras mattis consectetur purus sit
            amet fermentum. Donec ullamcorper nulla non metus auctor fringilla.
        </p>
    </div>
</section>

<!-- Valores -->
<section class="valores mb-5">
    <h2>Nuestros valores</h2>
    <div class="lista-valores">
        <div class="valor">
            <h3>Lorem ipsum</h3>
            <p class="text-muted mb-0">Donec id elit non mi porta gravida at eget metus. Maecenas faucibus mollis interdum.</p>
        </div>
        <div class="valor">
            <h3>Dolor sit amet</h3>
            <p class="text-muted mb-0">Vestibulum id ligula porta felis euismod semper. Curabitur blandit tempus porttitor.</p>
        </div>
        <div class="valor">
            <h3>Consectetur elit</h3>
            <p class="text-muted mb-0">Nullam quis risus eget urna mollis ornare vel eu leo. Aenean lacinia bibendum nulla.</p>
        </div>
    </div>
</section>

<!-- Equipo: foto pequeña y texto lado a lado -->
<section class="equipo row align-items-center g-4">
    <div class="col-md-5">
        <img src="fotos/imgtrabajo5.jpeg" class="foto-equipo w-100" alt="Nuestro equipo">
    </div>
    <div class="col-md-7">
        <h2>Nuestro equipo</h2>
        <p class="mb-0">
            Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus,
            porta ac consectetur ac, vestibulum at eros.
        </p>
    </div>
</section>

<?php include 'footer.php'; ?>
