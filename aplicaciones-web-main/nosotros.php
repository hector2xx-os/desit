<?php
$titulo = 'Quiénes somos';
include 'header.php';
?>

<h1 class="text-center fw-bold mb-2">Quiénes somos</h1>
<p class="text-center text-muted col-lg-8 mx-auto mb-5">
    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
    incididunt ut labore et dolore magna aliqua.
</p>

<!-- Visión y misión -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card h-100 shadow-sm" style="border-top: 4px solid #212529;">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold">Visión</h2>
                <p class="mb-0">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer posuere
                    erat a ante venenatis dapibus posuere velit aliquet.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 shadow-sm" style="border-top: 4px solid #212529;">
            <div class="card-body p-4">
                <h2 class="h4 fw-bold">Misión</h2>
                <p class="mb-0">
                    Sed posuere consectetur est at lobortis. Cras mattis consectetur purus sit
                    amet fermentum. Donec ullamcorper nulla non metus auctor fringilla.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Valores -->
<section class="bg-light rounded p-4 p-md-5">
    <h2 class="h3 text-center fw-bold mb-4">Nuestros valores</h2>

    <div class="row g-4 text-center">
        <div class="col-md-4">
            <h3 class="h5 fw-bold">Lorem ipsum</h3>
            <p class="text-muted mb-0">
                Donec id elit non mi porta gravida at eget metus. Maecenas faucibus mollis interdum.
            </p>
        </div>
        <div class="col-md-4">
            <h3 class="h5 fw-bold">Dolor sit amet</h3>
            <p class="text-muted mb-0">
                Vestibulum id ligula porta felis euismod semper. Curabitur blandit tempus porttitor.
            </p>
        </div>
        <div class="col-md-4">
            <h3 class="h5 fw-bold">Consectetur elit</h3>
            <p class="text-muted mb-0">
                Nullam quis risus eget urna mollis ornare vel eu leo. Aenean lacinia bibendum nulla.
            </p>
        </div>
    </div>
</section>

<!-- Equipo -->
<div class="text-center mt-5">
    <h2 class="h3 fw-bold mb-3">Nuestro equipo</h2>
    <p class="col-lg-8 mx-auto text-muted">
        Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus,
        porta ac consectetur ac, vestibulum at eros.
    </p>
</div>

<?php include 'footer.php'; ?>