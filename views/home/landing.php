<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';

$videoFile = __DIR__ . '/../../assets/video/inicio.mp4';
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
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal">
    <section class="hero" aria-labelledby="hero-title">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow"><?= hd_icon('sparkles', 'icon-sm') ?> Clínica dental HappyDent</span>
                <h1 id="hero-title">Tu sonrisa, <span class="text-gradient">en buenas manos</span></h1>
                <p class="lead">Atención odontológica cercana y profesional. Reserva tu cita en línea, elige el horario que mejor te acomode y recibe orientación clara desde el primer momento.</p>

                <div class="cluster hero-actions">
                    <a class="btn btn-primary btn-lg" href="<?= e(app_url('views/users/login_register.php')) ?>">
                        <?= hd_icon('calendar', 'icon-sm') ?> Reservar cita
                    </a>
                    <a class="btn btn-secondary btn-lg" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">
                        Ver especialidades <?= hd_icon('arrow-right', 'icon-sm') ?>
                    </a>
                </div>

                <ul class="hero-points">
                    <li><?= hd_icon('check-circle', 'icon-sm') ?> Reserva en línea con horarios actualizados</li>
                    <li><?= hd_icon('shield', 'icon-sm') ?> Datos protegidos y confirmación clara</li>
                    <li><?= hd_icon('heart', 'icon-sm') ?> Trato cercano para toda la familia</li>
                </ul>
            </div>

            <div class="hero-media">
                <div class="hero-image-main">
                    <img src="<?= e(app_url('assets/images/clini.jpg')) ?>" alt="Equipo de la clínica dental HappyDent" decoding="async">
                </div>

                <div class="hero-float hero-float--top">
                    <span class="float-icon"><?= hd_icon('clock') ?></span>
                    <span>
                        <strong>Horario flexible</strong>
                        <span>Lun a vie · 09:00 a 19:00</span>
                    </span>
                </div>

                <div class="hero-float hero-float--bottom">
                    <span class="float-icon"><?= hd_icon('calendar', '') ?></span>
                    <span>
                        <strong>Agenda disponible</strong>
                        <span>Elige el horario que prefieras</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <?php if (is_file($videoFile)): ?>
        <section class="section section--tight video-section" aria-label="Presentación de la clínica">
            <div class="container">
                <video src="<?= e(app_url('assets/video/inicio.mp4')) ?>" autoplay muted loop playsinline preload="metadata" aria-label="Recorrido breve por la clínica HappyDent"></video>
            </div>
        </section>
    <?php else: ?>
        <!-- Falta assets/video/inicio.mp4. Copia allí el video corto en bucle; la sección se ocultará mientras no exista. -->
    <?php endif; ?>

    <section class="section" aria-labelledby="treatments-title" data-carousel>
        <div class="container">
            <div class="carousel-head">
                <div class="section-heading">
                    <span class="eyebrow">Tratamientos</span>
                    <h2 id="treatments-title">Tratamientos</h2>
                </div>
                <div class="carousel-controls">
                    <button type="button" class="carousel-control" data-carousel-prev aria-label="Ver tratamientos anteriores"><?= hd_icon('chevron-left') ?></button>
                    <button type="button" class="carousel-control" data-carousel-next aria-label="Ver siguientes tratamientos"><?= hd_icon('chevron-right') ?></button>
                </div>
            </div>

            <div class="carousel-track" data-carousel-track tabindex="0" role="region" aria-label="Carrusel de tratamientos">
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/ortodoncia.jpg')) ?>" alt="Ortodoncia" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Ortodoncia</h3>
                        <p>Alineamos tus dientes y cuidamos la mordida con opciones adaptadas a cada etapa.</p>
                    </div>
                </article>
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/endodoncia.jfif')) ?>" alt="Endodoncia" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Endodoncia</h3>
                        <p>Tratamos piezas dañadas para conservar tu diente y aliviar la molestia.</p>
                    </div>
                </article>
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/profilaxis.jfif')) ?>" alt="Profilaxis" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Profilaxis</h3>
                        <p>Limpieza profesional para prevenir caries y mantener encías saludables.</p>
                    </div>
                </article>
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/restauracion dental.png')) ?>" alt="Restauración dental" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Restauración dental</h3>
                        <p>Devolvemos al diente dañado la forma y la función perdida con materiales específicos.</p>
                    </div>
                </article>
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/protesis.png')) ?>" alt="Prótesis dental" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Prótesis</h3>
                        <p>Recuperamos función y estética con prótesis fijas o removibles.</p>
                    </div>
                </article>
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/implante.jpg')) ?>" alt="Implantes dentales" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Implantes</h3>
                        <p>Reemplazamos piezas ausentes con soluciones estables y de aspecto natural.</p>
                    </div>
                </article>
                <article class="treatment-card">
                    <img src="<?= e(app_url('assets/images/exodoncia.jpg')) ?>" alt="Exodoncia" loading="lazy" decoding="async">
                    <div class="treatment-body">
                        <h3>Exodoncia</h3>
                        <p>Extracciones cuidadosas con indicaciones claras para tu recuperación.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
<script>
(function () {
    var video = document.querySelector(".video-section video");
    var query = window.matchMedia("(prefers-reduced-motion: reduce)");

    if (!video || !query) {
        return;
    }

    var sync = function () {
        if (query.matches) {
            video.removeAttribute("autoplay");
            video.pause();
        } else {
            video.setAttribute("autoplay", "");
            video.play().catch(function () {});
        }
    };

    sync();

    if (query.addEventListener) {
        query.addEventListener("change", sync);
    }
})();
</script>
<script src="<?= e(app_url('assets/js/carousel.js')) ?>" defer></script>
</body>
</html>
