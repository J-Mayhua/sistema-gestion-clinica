<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_doctor();

$doctor_name = $_SESSION['doctor_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/docestilos.css">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
    <?php $headerVariant = 'doctor'; include __DIR__ . '/../cabecera/cabecera.php'; ?>
    <main>
        <section class="welcome-section">
            <h2>Especialidades Médicas</h2>
            <div class="specialties-grid">
                <div class="specialty">
                    <img src="../../assets/images/protesis.png" alt="Especialidad 1">
                    <h3>Protesis</h3>
                </div>
                <div class="specialty">
                    <img src="../../assets/images/ortodoncia.jpg" alt="Especialidad 2">
                    <h3>Ortodoncia</h3>
                </div>
                <div class="specialty">
                    <img src="../../assets/images/exodoncia.jpg" alt="Especialidad 3">
                    <h3>Exodoncia</h3>
                </div>
                <div class="specialty">
                    <img src="../../assets/images/endodoncia.jfif" alt="Especialidad 4">
                    <h3>Endodoncia</h3>
                </div>
            </div>
        </section>
    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
