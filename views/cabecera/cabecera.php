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

$esDoctor = is_doctor();
$esPaciente = !$esDoctor && is_patient();
$doctorUrl = $esDoctor ? app_url('views/doctor/dashboard.php') : app_url('views/doctor/login.php');
$reservarUrl = $esPaciente
    ? app_url('views/users/patient_request_form.php')
    : app_url('views/users/login_register.php');

$pacientePanelUrl = app_url('views/users/patient_dashboard.php');
$pacienteHistorialUrl = app_url('views/users/patient_appointment_history.php');
$pacienteLogoutUrl = app_url('views/users/logout.php');
$doctorPanelUrl = app_url('views/doctor/dashboard.php');
$doctorCitasUrl = app_url('views/doctor/doctor_appointments.php');
$doctorDisponibilidadUrl = app_url('controllers/DisponibilidadController.php');
$doctorPacientesUrl = app_url('views/doctor/doctor_patient_list.php');
$doctorLogoutUrl = app_url('views/doctor/logout.php');

$pacientePanelActivo = $activo('views/users/patient_dashboard.php')
    || $activo('views/users/view_appointment.php')
    || $activo('views/users/cancel_appointment.php');
$pacienteReservaActivo = $activo('views/users/patient_request_form.php')
    || $activo('views/users/disponibilidad/ver_horarios.php');
$pacienteHistorialActivo = $activo('views/users/patient_appointment_history.php');
$doctorPanelActivo = $activo('views/doctor/dashboard.php');
$doctorCitasActivo = $activo('views/doctor/doctor_appointments.php')
    || $activo('views/users/patient_appointments.php')
    || ($esDoctor && $activo('views/users/edit_appointment.php'));
$doctorDisponibilidadActivo = $activo('DisponibilidadController.php')
    || $activo('views/doctor/disponibilidad/');
$doctorPacientesActivo = $activo('views/doctor/doctor_patient_list.php');
?>
<header>
    <div class="hora">Lun a Vie 9am–7pm · Sáb 9am–1pm</div>

    <div class="header-content">
        <a href="<?= e(app_url('index.php')) ?>" class="logo" aria-label="HappyDent, ir al inicio">
            <img class="logo-img" src="<?= e(app_url('assets/images/tarjeta.jpg')) ?>" alt="" width="56" height="56">
            <h1>Happy<b>Dent</b></h1>
        </a>

        <button type="button" id="icon-menu" aria-label="Abrir menú" aria-expanded="false">
            <?= hd_icon('menu') ?>
        </button>

        <div class="menu">
            <nav aria-label="Navegación principal">
                <ul>
                    <?php if ($esDoctor): ?>
                        <li class="<?= $doctorPanelActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($doctorPanelUrl) ?>">Panel</a>
                        </li>
                        <li class="<?= $doctorCitasActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($doctorCitasUrl) ?>">Citas</a>
                        </li>
                        <li class="<?= $doctorDisponibilidadActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($doctorDisponibilidadUrl) ?>">Disponibilidad</a>
                        </li>
                        <li class="<?= $doctorPacientesActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($doctorPacientesUrl) ?>">Pacientes</a>
                        </li>
                        <li>
                            <a href="<?= e($doctorLogoutUrl) ?>">Cerrar sesión</a>
                        </li>
                    <?php elseif ($esPaciente): ?>
                        <li class="<?= $pacientePanelActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($pacientePanelUrl) ?>">Mi panel</a>
                        </li>
                        <li class="<?= $pacienteHistorialActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($pacienteHistorialUrl) ?>">Mis citas</a>
                        </li>
                        <li class="<?= $especialidadesActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Especialidades</a>
                        </li>
                        <li class="<?= $pacienteReservaActivo ? 'menu-selected' : '' ?>">
                            <a class="btn-reservar" href="<?= e($reservarUrl) ?>">Reservar cita</a>
                        </li>
                        <li>
                            <a href="<?= e($pacienteLogoutUrl) ?>">Cerrar sesión</a>
                        </li>
                    <?php else: ?>
                        <li class="<?= $inicioActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e(app_url('index.php')) ?>">Inicio</a>
                        </li>
                        <li class="<?= $especialidadesActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Especialidades</a>
                        </li>
                        <li class="<?= $nosotrosActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e(app_url('views/nosotros/nosotros.php')) ?>">Nosotros</a>
                        </li>
                        <li class="<?= $doctorActivo ? 'menu-selected' : '' ?>">
                            <a href="<?= e($doctorUrl) ?>">Doctor</a>
                        </li>
                        <li>
                            <a class="btn-reservar" href="<?= e($reservarUrl) ?>">Reservar cita</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>
</header>

<script>
(function () {
    const cabecera = document.querySelector('.menu').closest('header');
    const boton = document.getElementById('icon-menu');
    const menu = document.querySelector('.menu');
    let anterior = window.scrollY;

    boton.addEventListener('click', function () {
        const abierto = menu.classList.toggle('show-lateral');
        boton.setAttribute('aria-expanded', abierto);
    });

    // Se oculta al bajar y reaparece al subir
    window.addEventListener('scroll', function () {
        const actual = Math.max(window.scrollY, 0);
        if (Math.abs(actual - anterior) < 6) return;
        const ocultar = actual > anterior && actual > 130 && !menu.classList.contains('show-lateral');
        cabecera.classList.toggle('header-hidden', ocultar);
        anterior = actual;
    }, { passive: true });
})();
</script>