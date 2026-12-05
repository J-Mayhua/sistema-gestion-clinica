<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';

$headerVariant = $headerVariant ?? (is_doctor() ? 'doctor' : (is_patient() ? 'patient' : 'public'));
$scriptActual = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$activo = static function (string $fragmento) use ($scriptActual): bool {
    return $fragmento !== '' && strpos($scriptActual, $fragmento) !== false;
};
?>
<a class="skip-link" href="#contenido-principal">Saltar al contenido</a>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(app_url('index.php')) ?>" aria-label="HappyDent, ir al inicio">
            <span class="brand-mark"><?= hd_icon('tooth') ?></span>
            <span class="brand-text">Happy<strong>Dent</strong></span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Abrir menú">
            <span class="nav-toggle-open"><?= hd_icon('menu') ?></span>
            <span class="nav-toggle-close"><?= hd_icon('close') ?></span>
        </button>

        <nav class="site-nav" id="primary-nav" aria-label="Navegación principal">
            <?php if ($headerVariant === 'patient'): ?>
                <a href="<?= e(app_url('views/users/patient_dashboard.php')) ?>" <?= $activo('patient_dashboard.php') ? 'aria-current="page"' : '' ?>>Inicio</a>
                <a href="<?= e(app_url('views/users/patient_request_form.php')) ?>" <?= $activo('patient_request_form.php') ? 'aria-current="page"' : '' ?>>Reservar cita</a>
                <a href="<?= e(app_url('views/users/patient_appointment_history.php')) ?>" <?= $activo('patient_appointment_history.php') ? 'aria-current="page"' : '' ?>>Mis citas</a>
                <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Especialidades</a>
                <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/logout.php')) ?>"><?= hd_icon('log-out', 'icon-sm') ?> Salir</a>
            <?php elseif ($headerVariant === 'doctor'): ?>
                <a href="<?= e(app_url('views/doctor/dashboard.php')) ?>" <?= $activo('doctor/dashboard.php') ? 'aria-current="page"' : '' ?>>Panel</a>
                <a href="<?= e(app_url('views/doctor/doctor_appointments.php')) ?>" <?= $activo('doctor_appointments.php') ? 'aria-current="page"' : '' ?>>Citas</a>
                <a href="<?= e(app_url('controllers/DisponibilidadController.php')) ?>" <?= $activo('DisponibilidadController.php') ? 'aria-current="page"' : '' ?>>Disponibilidad</a>
                <a href="<?= e(app_url('views/doctor/doctor_patient_list.php')) ?>" <?= $activo('doctor_patient_list.php') ? 'aria-current="page"' : '' ?>>Pacientes</a>
                <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/doctor/logout.php')) ?>"><?= hd_icon('log-out', 'icon-sm') ?> Salir</a>
            <?php elseif ($headerVariant === 'auth'): ?>
                <a href="<?= e(app_url('index.php')) ?>">Inicio</a>
                <a href="<?= e(app_url('views/users/login_register.php')) ?>">Pacientes</a>
                <a href="<?= e(app_url('views/doctor/login.php')) ?>">Doctores</a>
            <?php else: ?>
                <a href="<?= e(app_url('index.php')) ?>" <?= $activo('index.php') ? 'aria-current="page"' : '' ?>>Inicio</a>
                <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>" <?= $activo('especialidades') ? 'aria-current="page"' : '' ?>>Especialidades</a>
                <a href="<?= e(app_url('views/nosotros/nosotros.php')) ?>" <?= $activo('nosotros') ? 'aria-current="page"' : '' ?>>Nosotros</a>
                <a href="<?= e(app_url('views/doctor/login.php')) ?>" <?= $activo('doctor/login.php') ? 'aria-current="page"' : '' ?>>Doctores</a>
                <a class="btn btn-primary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar cita</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
