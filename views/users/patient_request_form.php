<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();

require_once __DIR__ . '/../../models/Disponibilidad.php';

$disponibilidadModel = new Disponibilidad();
$horarios = $disponibilidadModel->getDisponiblesParaPacientes();
$selectedSlotId = isset($_GET['disponibilidad_id']) ? (int) $_GET['disponibilidad_id'] : 0;

$message = '';
$messageType = '';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'] ?? 'error';
    unset($_SESSION['message'], $_SESSION['message_type']);
}

$startStep = 1;
if ($message !== '' && $messageType === 'error') {
    $startStep = 1;
} elseif ($selectedSlotId > 0 && !empty($horarios)) {
    $startStep = 2;
}

$headerVariant = 'patient';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Reserva una cita en HappyDent en tres pasos: horario, datos y confirmación.">
    <title>Reservar cita | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/patient.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal" class="dashboard-main">
    <div class="container">
        <div class="page-header">
            <div>
                <span class="eyebrow"><?= hd_icon('calendar', 'icon-sm') ?> Nueva cita</span>
                <h1>Reserva tu cita</h1>
                <p>Completa los tres pasos. Antes de confirmar podrás revisar el horario y tus datos.</p>
            </div>
            <a class="btn btn-ghost" href="<?= e(app_url('views/users/patient_dashboard.php')) ?>">
                <?= hd_icon('arrow-left', 'icon-sm') ?> Volver al panel
            </a>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert <?= $messageType === 'success' ? 'alert-success' : 'alert-error' ?>" role="alert">
                <?= hd_icon($messageType === 'success' ? 'check-circle' : 'alert-triangle', 'icon-sm') ?>
                <span><?= e($message) ?></span>
            </div>
        <?php endif; ?>

        <?php if (empty($horarios)): ?>
            <div class="alert alert-warning" role="status">
                <?= hd_icon('alert-triangle', 'icon-sm') ?>
                <span>No hay horarios disponibles en este momento. Vuelve a intentarlo más tarde.</span>
            </div>
        <?php endif; ?>

        <form class="booking-layout" id="booking-form" action="store_cita.php" method="post" data-start-step="<?= (int) $startStep ?>">
            <?= csrf_field() ?>

            <div class="booking-main">
                <div class="booking-progress" aria-label="Progreso de la reserva">
                    <span class="is-active" data-step-indicator="1">1. Horario</span>
                    <span data-step-indicator="2">2. Tus datos</span>
                    <span data-step-indicator="3">3. Confirmar</span>
                </div>

                <fieldset class="booking-step is-active" data-step="1">
                    <legend>Elige tu horario</legend>
                    <div class="form-group">
                        <label class="form-label" for="disponibilidad_id">Horario disponible</label>
                        <select class="form-control" id="disponibilidad_id" name="disponibilidad_id" required>
                            <option value="">Selecciona fecha, hora y doctor</option>
                            <?php foreach ($horarios as $horario): ?>
                                <option value="<?= (int) $horario['disponibilidad_id'] ?>" <?= (int) $horario['disponibilidad_id'] === $selectedSlotId ? 'selected' : '' ?>>
                                    <?= e(date('d/m/Y', strtotime($horario['fecha']))) ?> ·
                                    <?= e(substr($horario['hora_inicio'], 0, 5)) ?>-<?= e(substr($horario['hora_fin'], 0, 5)) ?> ·
                                    Dr(a). <?= e(trim($horario['doctor_nombres'] . ' ' . $horario['doctor_apellidos'])) ?> ·
                                    <?= e($horario['especialidad']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-hint">Solo se muestran horarios libres. Al confirmar, el horario quedará reservado para ti.</span>
                    </div>

                    <div class="slot-preview" id="slot-preview" aria-live="polite" hidden></div>

                    <div class="step-actions">
                        <a class="btn btn-ghost" href="<?= e(app_url('views/users/patient_dashboard.php')) ?>">Cancelar</a>
                        <button class="btn btn-primary" type="button" data-step-next>Continuar <?= hd_icon('arrow-right', 'icon-sm') ?></button>
                    </div>
                </fieldset>

                <fieldset class="booking-step" data-step="2">
                    <legend>Completa tus datos</legend>
                    <div class="form-grid">
                        <div class="form-group span-2">
                            <label class="form-label" for="nombre_completo">Nombre completo</label>
                            <input class="form-control" type="text" id="nombre_completo" value="<?= e($_SESSION['usuario_nombre'] ?? '') ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="dni">DNI</label>
                            <input class="form-control" type="text" id="dni" name="dni" inputmode="numeric" pattern="\d{8}" maxlength="8" autocomplete="off" required>
                            <span class="form-hint">8 dígitos, sin espacios.</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="fecha_nacimiento">Fecha de nacimiento</label>
                            <input class="form-control" type="date" id="fecha_nacimiento" name="fecha_nacimiento" max="<?= e(date('Y-m-d')) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="sexo">Sexo</label>
                            <select class="form-control" id="sexo" name="sexo" required>
                                <option value="">Selecciona una opción</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="telefono">Teléfono</label>
                            <input class="form-control" type="text" id="telefono" name="telefono" inputmode="tel" maxlength="20" autocomplete="tel" required>
                            <span class="form-hint">Entre 6 y 15 dígitos.</span>
                        </div>

                        <div class="form-group span-2">
                            <label class="form-label" for="direccion">Dirección</label>
                            <input class="form-control" type="text" id="direccion" name="direccion" maxlength="255" autocomplete="street-address" required>
                        </div>
                    </div>

                    <div class="step-actions">
                        <button class="btn btn-secondary" type="button" data-step-prev><?= hd_icon('arrow-left', 'icon-sm') ?> Volver</button>
                        <button class="btn btn-primary" type="button" data-step-next>Revisar <?= hd_icon('arrow-right', 'icon-sm') ?></button>
                    </div>
                </fieldset>

                <fieldset class="booking-step" data-step="3">
                    <legend>Confirma tu solicitud</legend>
                    <p class="muted">Revisa la información antes de enviar. Podrás gestionar la cita desde tu historial.</p>

                    <div class="booking-summary">
                        <dl class="summary-list">
                            <dt>Horario</dt>
                            <dd id="summary-slot">Sin completar</dd>
                            <dt>Paciente</dt>
                            <dd id="summary-name">Sin completar</dd>
                            <dt>DNI</dt>
                            <dd id="summary-dni">Sin completar</dd>
                            <dt>Nacimiento</dt>
                            <dd id="summary-birth">Sin completar</dd>
                            <dt>Teléfono</dt>
                            <dd id="summary-phone">Sin completar</dd>
                            <dt>Dirección</dt>
                            <dd id="summary-address">Sin completar</dd>
                        </dl>
                    </div>

                    <div class="step-actions">
                        <button class="btn btn-secondary" type="button" data-step-prev><?= hd_icon('arrow-left', 'icon-sm') ?> Volver</button>
                        <button class="btn btn-primary" type="submit" name="request_appointment" value="Solicitar Cita" <?= empty($horarios) ? 'disabled' : '' ?>>
                            <?= hd_icon('check-circle', 'icon-sm') ?> Confirmar solicitud
                        </button>
                    </div>
                </fieldset>
            </div>

            <aside class="booking-aside" aria-label="Información antes de reservar">
                <div class="booking-note">
                    <h2>Antes de reservar</h2>
                    <ul>
                        <li><?= hd_icon('check-circle', 'icon-sm') ?><span>Revisa que la fecha y hora sean correctas.</span></li>
                        <li><?= hd_icon('check-circle', 'icon-sm') ?><span>Usa un teléfono de contacto válido.</span></li>
                        <li><?= hd_icon('check-circle', 'icon-sm') ?><span>El horario se bloquea al confirmar la solicitud.</span></li>
                    </ul>
                </div>

                <div class="booking-note">
                    <h2>¿Qué pasa después?</h2>
                    <p>La cita quedará en estado <strong>Pendiente</strong> hasta que el consultorio la confirme. Puedes revisar el estado en “Mis citas”.</p>
                    <a class="btn btn-secondary btn-sm btn-block" href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>">Ir a mis citas</a>
                </div>

                <div class="booking-note">
                    <h2>¿Necesitas ayuda?</h2>
                    <ul>
                        <li><?= hd_icon('phone', 'icon-sm') ?><a href="tel:+51900000000">900 000 000</a></li>
                        <li><?= hd_icon('clock', 'icon-sm') ?><span>Lun a vie 09:00–19:00</span></li>
                    </ul>
                </div>
            </aside>
        </form>
    </div>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
<script src="<?= e(app_url('assets/js/booking.js')) ?>" defer></script>
</body>
</html>
