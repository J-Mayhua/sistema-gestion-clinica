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
$doctorUrl = $esDoctor ? app_url('views/doctor/dashboard.php') : app_url('views/doctor/login.php');
// Paciente con sesión: va a su panel. Sin sesión: va al acceso.
$reservarUrl = is_patient()
    ? app_url('views/users/patient_dashboard.php')
    : app_url('views/users/login_register.php');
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