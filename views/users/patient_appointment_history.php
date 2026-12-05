<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();

require_once __DIR__ . '/../../controllers/UserController.php';

$userController = new UserController();
$appointments = $userController->getPatientAppointmentsByIdd($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Historial de citas del paciente en HappyDent.">
    <title>Mis citas | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/patient.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
<?php $headerVariant = 'patient'; include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal" class="dashboard-main">
    <div class="container">
        <div class="page-header">
            <div>
                <span class="eyebrow">Panel del paciente</span>
                <h1>Mis citas</h1>
                <p>Revisa el estado de tus solicitudes y cancela solo cuando el estado lo permita.</p>
            </div>
            <div class="cluster">
                <a class="btn btn-secondary" href="<?= e(app_url('views/users/patient_dashboard.php')) ?>"><?= hd_icon('arrow-left', 'icon-sm') ?> Volver al panel</a>
                <a class="btn btn-primary" href="<?= e(app_url('views/users/patient_request_form.php')) ?>"><?= hd_icon('calendar', 'icon-sm') ?> Reservar cita</a>
            </div>
        </div>

        <section class="section-panel" aria-labelledby="history-title">
            <div class="section-panel-head">
                <div>
                    <h2 id="history-title">Historial</h2>
                    <p><?= count($appointments) ?> <?= count($appointments) === 1 ? 'cita registrada' : 'citas registradas' ?>.</p>
                </div>
            </div>
            <?php
            $emptyTitle = 'Todavía no tienes citas';
            $emptyText = 'Elige un horario disponible y aparecerá aquí con su estado actual.';
            include __DIR__ . '/../partials/patient_appointments_list.php';
            ?>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../partials/confirm_modal.php'; ?>
<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
