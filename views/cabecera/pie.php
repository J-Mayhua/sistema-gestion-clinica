<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';
?>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="<?= e(app_url('index.php')) ?>" aria-label="HappyDent, ir al inicio">
                <span class="brand-mark"><?= hd_icon('tooth') ?></span>
                <span class="brand-text">Happy<strong>Dent</strong></span>
            </a>
            <p>Odontología cercana, clara y profesional. Un proyecto de portafolio con datos y contacto de ejemplo.</p>
        </div>

        <div>
            <h2 class="footer-title">Clínica</h2>
            <ul class="footer-links">
                <li><a href="<?= e(app_url('index.php')) ?>">Inicio</a></li>
                <li><a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Especialidades</a></li>
                <li><a href="<?= e(app_url('views/nosotros/nosotros.php')) ?>">Nosotros</a></li>
                <li><a href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar cita</a></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-title">Contacto</h2>
            <ul class="footer-contact">
                <li><?= hd_icon('map-pin', 'icon-sm') ?><span>Av. Ejemplo 123, Ciudad Demo</span></li>
                <li><?= hd_icon('phone', 'icon-sm') ?><a href="tel:+51900000000">900 000 000</a></li>
                <li><?= hd_icon('mail', 'icon-sm') ?><a href="mailto:contacto@happydent.example">contacto@happydent.example</a></li>
                <li><?= hd_icon('whatsapp', 'icon-sm') ?><span>WhatsApp: 900 000 000</span></li>
            </ul>
        </div>

        <div>
            <h2 class="footer-title">Horario</h2>
            <ul class="footer-contact">
                <li><?= hd_icon('clock', 'icon-sm') ?><span>Lunes a viernes<br>09:00 a 19:00</span></li>
                <li><?= hd_icon('calendar', 'icon-sm') ?><span>Sábados<br>09:00 a 13:00</span></li>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <span id="current-year">2026</span> HappyDent. Todos los derechos reservados.</p>
        <p>Datos de contacto ficticios para fines de portafolio.</p>
    </div>
</footer>
<script src="<?= e(app_url('assets/js/ui.js')) ?>" defer></script>
