<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';
?>
<link rel="stylesheet" href="<?= e(app_url('assets/css/pie.css')) ?>">
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="<?= e(app_url('index.php')) ?>" aria-label="HappyDent, ir al inicio">
                <span class="brand-mark"><?= hd_icon('tooth') ?></span>
                <span class="brand-text">Happy<strong>Dent</strong></span>
            </a>
            <p>Clínica dental enfocada en prevención, tratamientos claros y reserva de citas en línea.</p>
        </div>

        <div>
            <h2 class="footer-title">Enlaces</h2>
            <ul class="footer-links">
                <li><a href="<?= e(app_url('index.php')) ?>">Inicio</a></li>
                <li><a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Especialidades</a></li>
                <li><a href="<?= e(app_url('views/nosotros/nosotros.php')) ?>">Nosotros</a></li>
                <li><a href="<?= e(app_url('views/doctor/login.php')) ?>">Doctor</a></li>
                <li><a href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar cita</a></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-title">Horario</h2>
            <ul class="footer-contact">
                <li><?= hd_icon('clock', 'icon-sm') ?><span>Lunes a viernes<br>9am–7pm</span></li>
                <li><?= hd_icon('calendar', 'icon-sm') ?><span>Sábados<br>9am–1pm</span></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-title">Contacto</h2>
            <ul class="footer-contact">
                <li><?= hd_icon('map-pin', 'icon-sm') ?><span>Av. Ejemplo 123, Ciudad Demo</span></li>
                <li><?= hd_icon('phone', 'icon-sm') ?><a href="tel:+51900000000">900 000 000</a></li>
                <li><?= hd_icon('mail', 'icon-sm') ?><a href="mailto:contacto@happydent.example">contacto@happydent.example</a></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <span id="current-year">2026</span> HappyDent. Todos los derechos reservados.</p>
    </div>
</footer>
<script src="<?= e(app_url('assets/js/ui.js')) ?>" defer></script>