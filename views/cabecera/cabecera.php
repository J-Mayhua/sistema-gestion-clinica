<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';

$scriptActual = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$activo = static function (string $fragmento) use ($scriptActual): bool {
    return $fragmento !== '' && strpos($scriptActual, $fragmento) !== false;
};

$inicioActivo = basename($scriptActual) === 'index.php' || $scriptActual === '/';
$especialidadesActivo = $activo('especialidades');
$nosotrosActivo = $activo('nosotros');
$doctorActivo = $activo('views/doctor/') || $activo('DisponibilidadController.php');

$conSesion = is_patient() || is_doctor();
$esDoctor = is_doctor();
$nombreUsuario = $esDoctor
    ? trim((string) ($_SESSION['doctor_name'] ?? ''))
    : trim((string) ($_SESSION['usuario_nombre'] ?? ''));
$nombreUsuario = $nombreUsuario !== '' ? $nombreUsuario : 'Mi cuenta';
$panelUrl = $esDoctor ? app_url('views/doctor/dashboard.php') : app_url('views/users/patient_dashboard.php');
$logoutUrl = $esDoctor ? app_url('views/doctor/logout.php') : app_url('views/users/logout.php');
$doctorUrl = $esDoctor ? app_url('views/doctor/dashboard.php') : app_url('views/doctor/login.php');
$accesoUrl = app_url('views/users/login_register.php');
?>
<a class="skip-link" href="#contenido-principal">Saltar al contenido</a>
<div class="hours-bar">
    <div class="container hours-bar-inner">
        <span>Lun a Vie 9am–7pm · Sáb 9am–1pm</span>
    </div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(app_url('index.php')) ?>" aria-label="HappyDent, ir al inicio">
            <img class="brand-logo" src="<?= e(app_url('assets/images/tarjeta.jpg')) ?>" alt="" width="40" height="40">
            <span class="brand-text">Happy<strong>Dent</strong></span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Abrir menú">
            <span class="nav-toggle-open"><?= hd_icon('menu') ?></span>
            <span class="nav-toggle-close"><?= hd_icon('close') ?></span>
        </button>

        <div class="header-menu" id="primary-nav">
            <nav class="site-nav" aria-label="Navegación principal">
                <a href="<?= e(app_url('index.php')) ?>" <?= $inicioActivo ? 'aria-current="page"' : '' ?>>Inicio</a>
                <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>" <?= $especialidadesActivo ? 'aria-current="page"' : '' ?>>Especialidades</a>
                <a href="<?= e(app_url('views/nosotros/nosotros.php')) ?>" <?= $nosotrosActivo ? 'aria-current="page"' : '' ?>>Nosotros</a>
                <a href="<?= e($doctorUrl) ?>" <?= $doctorActivo ? 'aria-current="page"' : '' ?>>Doctor</a>
            </nav>

            <div class="header-actions">
                <?php if ($conSesion): ?>
                    <div class="user-menu" data-user-menu>
                        <button class="user-menu-toggle" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="user-menu-list">
                            <span class="user-menu-name"><?= e(($esDoctor ? 'Dr(a). ' : '') . $nombreUsuario) ?></span>
                            <span class="user-menu-chevron" aria-hidden="true"></span>
                        </button>
                        <div class="user-menu-list" id="user-menu-list">
                            <a href="<?= e($panelUrl) ?>">Mi panel</a>
                            <a href="<?= e($logoutUrl) ?>">Cerrar sesión</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a class="site-login" href="<?= e($accesoUrl) ?>">Acceder</a>
                    <a class="btn site-cta" href="<?= e($accesoUrl) ?>">Reservar cita</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
