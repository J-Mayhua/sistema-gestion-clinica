<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();

require_once __DIR__ . '/../../controllers/UserController.php';
require_once __DIR__ . '/../../controllers/DoctorController.php';
require_once __DIR__ . '/../../models/Disponibilidad.php';
require_once __DIR__ . '/../../models/Appointment.php';

$userController = new UserController();
$doctorController = new DoctorController();
$patient = $userController->getPatientInfo($_SESSION['usuario_id']);
$appointments = $userController->getAppointmentsByUserId($_SESSION['usuario_id']);

$disponibilidadModel = new Disponibilidad();
$horarios = $disponibilidadModel->getDisponiblesParaPacientes();

$especialidades = array_values(array_unique(array_column($horarios, 'especialidad')));
$patientName = trim((string) ($patient['nombre_completo'] ?? '')) ?: ($_SESSION['usuario_nombre'] ?? 'Paciente');
$patientEmail = trim((string) ($patient['correo_electronico'] ?? ''));
$headerVariant = 'patient';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel del paciente de HappyDent: horarios disponibles, reserva de citas e historial.">
    <title>Mi panel | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/patient.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal" class="dashboard-main">
    <div class="container">
        <div class="dashboard-header">
            <div>
                <span class="eyebrow"><?= hd_icon('smile', 'icon-sm') ?> Panel del paciente</span>
                <h1>Hola, <?= e($patientName) ?></h1>
                <p>Revisa los horarios disponibles y reserva tu próxima cita.</p>
            </div>
            <div class="cluster">
                <a class="btn btn-secondary" href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>">
                    <?= hd_icon('clipboard', 'icon-sm') ?> Mis citas
                </a>
                <a class="btn btn-primary" href="<?= e(app_url('views/users/patient_request_form.php')) ?>">
                    <?= hd_icon('calendar', 'icon-sm') ?> Reservar cita
                </a>
            </div>
        </div>

        <div class="dashboard-layout">
            <div>
                <section class="section-panel" aria-labelledby="mis-citas-title">
                    <div class="section-panel-head">
                        <div>
                            <h2 id="mis-citas-title">Mis citas</h2>
                            <p>Consulta el estado de tus solicitudes y cancela cuando corresponda.</p>
                        </div>
                        <a class="btn btn-ghost btn-sm" href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>">Ver historial completo</a>
                    </div>
                    <?php
                    $emptyTitle = 'Aún no tienes citas';
                    $emptyText = 'Reserva un horario disponible y aquí verás su estado y los detalles.';
                    include __DIR__ . '/../partials/patient_appointments_list.php';
                    ?>
                </section>

                <section class="section-panel" aria-labelledby="horarios-title">
                    <div class="section-panel-head">
                        <div>
                            <h2 id="horarios-title">Horarios disponibles</h2>
                            <p>Elige un horario y continúa con tus datos en el siguiente paso.</p>
                        </div>
                        <?php if (!empty($horarios)): ?>
                            <span class="pill" id="schedule-count"><?= count($horarios) ?> horarios</span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($horarios)): ?>
                        <div class="filter-bar" role="group" aria-label="Filtrar horarios por especialidad">
                            <button type="button" class="filter-chip is-active" data-specialty-filter="all" aria-pressed="true">Todas</button>
                            <?php foreach ($especialidades as $especialidad): ?>
                                <button type="button" class="filter-chip" data-specialty-filter="<?= e($especialidad) ?>" aria-pressed="false"><?= e($especialidad) ?></button>
                            <?php endforeach; ?>
                        </div>

                        <div class="schedule-grid" id="schedule-grid">
                            <?php foreach ($horarios as $horario): ?>
                                <?php $doctorName = trim(($horario['doctor_nombres'] ?? '') . ' ' . ($horario['doctor_apellidos'] ?? '')); ?>
                                <article class="schedule-card" data-specialty="<?= e($horario['especialidad']) ?>">
                                    <div class="schedule-top">
                                        <span class="schedule-date"><?= hd_icon('calendar', 'icon-sm') ?> <?= e(date('d/m/Y', strtotime($horario['fecha']))) ?></span>
                                        <span class="badge badge-free">Disponible</span>
                                    </div>
                                    <h3 class="schedule-doctor">Dr(a). <?= e($doctorName) ?></h3>
                                    <span class="schedule-specialty"><?= e($horario['especialidad']) ?></span>
                                    <span class="schedule-time"><?= hd_icon('clock', 'icon-sm') ?> <?= e(date('H:i', strtotime($horario['hora_inicio']))) ?> - <?= e(date('H:i', strtotime($horario['hora_fin']))) ?></span>
                                    <a class="btn btn-primary btn-sm" href="<?= e(app_url('views/users/patient_request_form.php?disponibilidad_id=' . (int) $horario['disponibilidad_id'])) ?>">
                                        Reservar este horario
                                    </a>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <div class="empty-state" id="filter-empty" hidden>
                            <span class="empty-icon"><?= hd_icon('search') ?></span>
                            <h3>No hay horarios para esa especialidad</h3>
                            <p>Prueba con otro filtro o vuelve a revisar más tarde.</p>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <span class="empty-icon"><?= hd_icon('calendar') ?></span>
                            <h3>No hay horarios disponibles</h3>
                            <p>En este momento no hay horarios publicados. Vuelve a intentarlo más tarde.</p>
                            <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver especialidades</a>
                        </div>
                    <?php endif; ?>
                </section>
            </div>

            <aside class="dashboard-aside" aria-label="Información de tu cuenta">
                <div class="profile-card">
                    <div>
                        <h2><?= e($patientName) ?></h2>
                        <p><?= e($patientEmail !== '' ? $patientEmail : 'Cuenta de paciente') ?></p>
                    </div>
                    <a class="btn btn-secondary btn-sm btn-block" href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>">
                        <?= hd_icon('clipboard', 'icon-sm') ?> Ver mi historial
                    </a>
                </div>

                <div class="help-card">
                    <h2>¿Necesitas ayuda?</h2>
                    <p>Si tienes dudas sobre tu cita, comunícate con la clínica en horario de atención.</p>
                    <ul class="info-list">
                        <li><?= hd_icon('phone', 'icon-sm') ?><a href="tel:+51900000000">925 857 041</a></li>
                        <li><?= hd_icon('clock', 'icon-sm') ?><span>Lun a vie 09:00–19:00</span></li>
                        <li><?= hd_icon('mail', 'icon-sm') ?><a href="mailto:contacto@happydent.example">contacto@happydent.example</a></li>
                    </ul>
                </div>

                <div class="help-card">
                    <h2>Reserva en 3 pasos</h2>
                    <ul class="info-list">
                        <li><?= hd_icon('check-circle', 'icon-sm') ?><span>Elige un horario disponible.</span></li>
                        <li><?= hd_icon('check-circle', 'icon-sm') ?><span>Completa tus datos personales.</span></li>
                        <li><?= hd_icon('check-circle', 'icon-sm') ?><span>Revisa y confirma tu solicitud.</span></li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../partials/confirm_modal.php'; ?>
<?php include __DIR__ . '/../cabecera/pie.php'; ?>
<script src="<?= e(app_url('assets/js/patient.js')) ?>" defer></script>
</body>
</html>
