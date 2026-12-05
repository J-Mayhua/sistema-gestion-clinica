<?php require_once __DIR__ . '/../../config/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HappyDent, clínica dental de ejemplo. Reserva tu cita y conoce nuestras especialidades.">
    <title>HappyDent | Clínica dental</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal">
    <section class="section">
        <div class="container">
            <div class="section-heading section-heading--center">
                <span class="eyebrow">Clínica dental</span>
                <h1>Una sonrisa saludable empieza aquí</h1>
                <p class="lead">Estamos preparando la nueva experiencia de HappyDent. El sistema de diseño y la estructura base ya están listos.</p>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
