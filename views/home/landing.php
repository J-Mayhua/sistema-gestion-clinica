<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HappyDent, clínica dental de ejemplo. Reserva tu cita y conoce nuestras especialidades, equipo y horarios.">
    <title>HappyDent | Clínica dental</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/landing.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/inicio.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal">
    <section class="hd-hero" aria-labelledby="hero-title">
        <video class="hd-hero-video" autoplay muted loop playsinline preload="metadata" aria-hidden="true">
            <source src="<?= e(app_url('assets/video/inicio.mp4')) ?>" type="video/mp4">
        </video>

        <div class="hd-hero-content">
            <h1 id="hero-title">Tu sonrisa, <span>en buenas manos</span></h1>
            <p>Atención odontológica cercana y profesional. Reserva tu cita en línea, elige el horario que mejor te acomode y recibe orientación clara desde el primer momento.</p>

            <div class="hd-hero-actions">
                <a class="hd-btn hd-btn-primary" href="<?= e(app_url('views/users/login_register.php')) ?>">
                    <?= hd_icon('calendar', 'icon-sm') ?> Reservar cita
                </a>
                <a class="hd-btn hd-btn-light" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">
                    Ver especialidades <?= hd_icon('arrow-right', 'icon-sm') ?>
                </a>
            </div>
        </div>

        <svg class="hd-diente" viewBox="0 0 320 340" aria-hidden="true">
            <ellipse class="sombra" cx="160" cy="322" rx="82" ry="10"/>
            <g class="cuerpo">
                <g class="brazo-saluda">
                    <path class="brazo" d="M240 168 Q282 160 284 112"/>
                    <path class="guante" d="M268 112 C258 98 262 86 270 90 L274 98 L274 76 C274 68 285 68 285 76 L287 94 L291 78 C293 70 303 73 301 81 L297 100 C310 96 311 106 303 112 C298 126 276 128 268 112Z"/>
                </g>
                <path class="brazo" d="M80 180 Q44 190 48 228"/>
                <circle class="guante" cx="49" cy="238" r="17"/>
                <path class="muela" d="M160 62 C188 38 254 40 258 108 C262 158 236 178 230 220 C224 266 220 302 198 302 C176 302 184 232 160 232 C136 232 144 302 122 302 C100 302 96 266 90 220 C84 178 58 158 62 108 C66 40 132 38 160 62Z"/>
                <path class="brillo" d="M88 108 C90 82 106 70 124 70"/>
                <g class="ojos"><ellipse cx="132" cy="128" rx="9" ry="13"/><ellipse cx="188" cy="128" rx="9" ry="13"/></g>
                <circle class="mejilla" cx="108" cy="156" r="11"/><circle class="mejilla" cx="212" cy="156" r="11"/>
                <path class="boca" d="M134 158 Q160 190 186 158"/>
            </g>
        </svg>
    </section>

    <section class="section hd-tratamientos" aria-labelledby="treatments-title" data-carousel>
        <div class="container">
            <h2 id="treatments-title">Tratamientos</h2>

            <div class="hd-carrusel">
                <button type="button" class="hd-flecha" data-carousel-prev aria-label="Ver tratamientos anteriores"><?= hd_icon('chevron-left') ?></button>

                <div class="carousel-track" data-carousel-track tabindex="0" role="region" aria-label="Carrusel de tratamientos">
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#ortodoncia" aria-label="Ver Ortodoncia">
                        <img src="<?= e(app_url('assets/images/ortodoncia.jpg')) ?>" alt="Ortodoncia" loading="lazy" decoding="async">
                    </a>
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#endodoncia" aria-label="Ver Endodoncia">
                        <img src="<?= e(app_url('assets/images/endodoncia.jfif')) ?>" alt="Endodoncia" loading="lazy" decoding="async">
                    </a>
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#profilaxis" aria-label="Ver Profilaxis">
                        <img src="<?= e(app_url('assets/images/profilaxis.jfif')) ?>" alt="Profilaxis" loading="lazy" decoding="async">
                    </a>
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#restauracion" aria-label="Ver Restauración dental">
                        <img src="<?= e(app_url('assets/images/restauracion dental.png')) ?>" alt="Restauración dental" loading="lazy" decoding="async">
                    </a>
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#protesis" aria-label="Ver Prótesis dental">
                        <img src="<?= e(app_url('assets/images/protesis.png')) ?>" alt="Prótesis dental" loading="lazy" decoding="async">
                    </a>
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#implantes" aria-label="Ver Implantes dentales">
                        <img src="<?= e(app_url('assets/images/implante.jpg')) ?>" alt="Implantes dentales" loading="lazy" decoding="async">
                    </a>
                    <a class="treatment-card hd-card" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>#exodoncia" aria-label="Ver Exodoncia">
                        <img src="<?= e(app_url('assets/images/exodoncia.jpg')) ?>" alt="Exodoncia" loading="lazy" decoding="async">
                    </a>
                </div>

                <button type="button" class="hd-flecha" data-carousel-next aria-label="Ver siguientes tratamientos"><?= hd_icon('chevron-right') ?></button>
            </div>
        </div>
    </section>

    <section class="in-pasos" aria-labelledby="pasos-title">
        <div class="in-wrap">
            <div class="in-titulo in-revela">
                <h2 id="pasos-title">Reserva tu cita en tres pasos</h2>
                <p>Todo en línea y desde tu cuenta.</p>
            </div>
            <ol>
                <li class="in-revela">
                    <span class="in-icono"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></span>
                    <h3>Ingresa a tu cuenta</h3>
                    <p>Inicia sesión o regístrate desde el botón "Reservar cita".</p>
                </li>
                <li class="in-revela">
                    <span class="in-icono"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                    <h3>Elige tu horario</h3>
                    <p>Selecciona el día y la hora que mejor se acomoden a tu rutina.</p>
                </li>
                <li class="in-revela">
                    <span class="in-icono"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18M8 15l3 3 5-5"/></svg></span>
                    <h3>Confirma tu cita</h3>
                    <p>Revisa los datos y confirma tu reserva.</p>
                </li>
            </ol>
        </div>
    </section>

    <section class="in-faq" aria-labelledby="faq-title">
        <div class="in-wrap in-faq-grid">
            <aside class="in-revela">
                <h2 id="faq-title">Preguntas frecuentes</h2>
                <p>Lo que conviene saber antes de tu visita.</p>
                <div class="in-horario">
                    <h3>Horario de atención</h3>
                    <dl>
                        <div><dt>Lunes a viernes</dt><dd>9am – 7pm</dd></div>
                        <div><dt>Sábados</dt><dd>9am – 1pm</dd></div>
                    </dl>
                </div>
            </aside>
            <div class="in-revela">
                <details name="faq">
                    <summary>¿Cuál es el horario de atención?</summary>
                    <p>Lunes a viernes de 9am a 7pm y sábados de 9am a 1pm.</p>
                </details>
                <details name="faq">
                    <summary>¿Cada cuánto debo ir al dentista?</summary>
                    <p>En general, cada seis meses. Tu dentista puede indicar otra frecuencia según tu caso.</p>
                </details>
                <details name="faq">
                    <summary>¿Atienden a niños?</summary>
                    <p>Sí. Los menores deben venir acompañados de un adulto.</p>
                </details>
                <details name="faq">
                    <summary>¿Qué hago si no puedo asistir?</summary>
                    <p>Escríbenos por WhatsApp con anticipación para reprogramar tu cita.</p>
                </details>
                <details name="faq">
                    <summary>¿Qué debo llevar a mi primera consulta?</summary>
                    <p>Tu documento de identidad y, si los tienes, exámenes o radiografías anteriores.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="in-cierre" style="--foto: url('<?= e(app_url('assets/images/clini.jpg')) ?>')">
        <div class="in-wrap in-revela">
            <h2>Agenda tu próxima visita</h2>
            <p>Elige el horario que prefieras y reserva en línea.</p>
            <a href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar cita</a>
        </div>
    </section>
</main>

<?php $whatsapp = '51999999999'; // CAMBIA por tu número: 51 + 9 dígitos, sin espacios ?>
<a class="hd-whatsapp" href="https://wa.me/<?= e($whatsapp) ?>?text=<?= rawurlencode('Hola, quisiera información para una cita.') ?>" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3z"/></svg>
    <span>WhatsApp</span>
</a>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>

<script src="<?= e(app_url('assets/js/carousel.js')) ?>" defer></script>
<script>
if ('IntersectionObserver' in window) {
    const observador = new IntersectionObserver(function (entradas) {
        entradas.forEach(function (x) {
            if (x.isIntersecting) { x.target.classList.remove('in-oculto'); observador.unobserve(x.target); }
        });
    }, { threshold: 0.15 });
    document.querySelectorAll('.in-revela').forEach(function (el) { el.classList.add('in-oculto'); observador.observe(el); });
}
</script>
</body>
</html>