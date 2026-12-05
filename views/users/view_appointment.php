<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();

require_once  '../../controllers/UserController.php';

$userController = new UserController();

if (!isset($_GET['id'])) {
    header("Location: patient_appointment_history.php");
    exit();
}

$appointment = $userController->getAppointmentByIddd($_GET['id']);

// Verifica que la cita pertenezca al usuario actual
if ($appointment['usuario_id'] != $_SESSION['usuario_id']) {
    header("Location: patient_appointment_history.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Detalle de una cita del paciente en HappyDent.">
    <title>Detalle de cita | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/patient.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
<?php
$headerVariant = 'patient';
include __DIR__ . '/../cabecera/cabecera.php';
$estado = $appointment['estado'] ?? 'Pendiente';
$estadoKey = strtolower($estado);
$badgeClasses = [
    'pendiente' => 'badge-pending',
    'confirmada' => 'badge-confirmed',
    'completada' => 'badge-completed',
    'cancelada' => 'badge-cancelled',
];
$badgeClass = $badgeClasses[$estadoKey] ?? 'badge-neutral';
$sexo = ($appointment['sexo'] ?? '') === 'M' ? 'Masculino' : ((($appointment['sexo'] ?? '') === 'F') ? 'Femenino' : ($appointment['sexo'] ?? '—'));
$fechaNacimiento = !empty($appointment['fecha_nacimiento']) ? date('d/m/Y', strtotime($appointment['fecha_nacimiento'])) : '—';
?>

<main id="contenido-principal" class="dashboard-main">
    <div class="container-narrow">
        <div class="page-header">
            <div>
                <span class="eyebrow">Detalle de cita</span>
                <h1><?= e($appointment['especialidad'] ?? 'Consulta') ?></h1>
                <p>Solicitud registrada el <?= e($appointment['fecha_solicitud'] ?? '—') ?>.</p>
            </div>
            <span class="badge <?= e($badgeClass) ?>"><?= e($estado) ?></span>
        </div>

        <section class="detail-card" aria-labelledby="detail-title">
            <div class="detail-head">
                <div>
                    <h2 id="detail-title">Información de la cita</h2>
                    <p>Estos son los datos enviados al solicitar el horario.</p>
                </div>
            </div>

            <dl class="detail-grid">
                <div>
                    <dt>Especialidad</dt>
                    <dd><?= e($appointment['especialidad'] ?? '—') ?></dd>
                </div>
                <div>
                    <dt>Doctor</dt>
                    <dd><?= e($appointment['doctor_id'] ?? '—') ?></dd>
                </div>
                <div>
                    <dt>DNI</dt>
                    <dd><?= e($appointment['dni'] ?? '—') ?></dd>
                </div>
                <div>
                    <dt>Fecha de nacimiento</dt>
                    <dd><?= e($fechaNacimiento) ?></dd>
                </div>
                <div>
                    <dt>Sexo</dt>
                    <dd><?= e($sexo) ?></dd>
                </div>
                <div>
                    <dt>Teléfono</dt>
                    <dd><?= e($appointment['telefono'] ?? '—') ?></dd>
                </div>
                <div>
                    <dt>Dirección</dt>
                    <dd><?= e($appointment['direccion'] ?? '—') ?></dd>
                </div>
                <div>
                    <dt>Fecha de solicitud</dt>
                    <dd><?= e($appointment['fecha_solicitud'] ?? '—') ?></dd>
                </div>
            </dl>

            <div class="detail-actions">
                <a class="btn btn-secondary" href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>"><?= hd_icon('arrow-left', 'icon-sm') ?> Volver a mis citas</a>
                <?php if (Appointment::transicionValida($estado, 'Cancelada')): ?>
                    <form action="<?= e(app_url('views/users/cancel_appointment.php')) ?>" method="post" data-confirm="¿Cancelar esta cita? El horario volverá a quedar disponible." data-confirm-label="Sí, cancelar cita">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= e($appointment['cita_id']) ?>">
                        <button class="btn btn-danger" type="submit">Cancelar cita</button>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../partials/confirm_modal.php'; ?>
<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
