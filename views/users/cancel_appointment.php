<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();
require_post();
csrf_require();

require_once __DIR__ . '/../../controllers/UserController.php';

$userController = new UserController();

if (!isset($_POST['id'])) {
    redirect('views/users/patient_appointment_history.php');
}

$appointment = $userController->getAppointmentByIddd((int) $_POST['id']);
$result = $userController->cancelAppointment((int) $_POST['id']);

$message = $result
    ? "Cita cancelada exitosamente."
    : "Error al cancelar la cita.";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelar cita | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/patient.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
    <?php $headerVariant = 'patient'; include __DIR__ . '/../cabecera/cabecera.php'; ?>
    <main id="contenido-principal" class="dashboard-main">
        <div class="container-narrow">
            <section class="detail-card">
                <h1><?= e($message) ?></h1>
                <p class="muted">Puedes revisar el estado actualizado en tu historial.</p>
                <a class="btn btn-secondary" href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>">Volver a mis citas</a>
            </section>
        </div>
    </main>
    <?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>