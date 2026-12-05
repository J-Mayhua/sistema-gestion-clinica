<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../partials/icons.php';

$videoId = '';
$videoTitle = 'Presentación de HappyDent';
$videoPoster = app_url('assets/images/clini.jpg');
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

    <section class="section section--tight" aria-labelledby="video-title">
        <div class="container video-layout">
            <div>
                <span class="eyebrow">Presentación</span>
                <h2 id="video-title">Conoce HappyDent en un minuto</h2>
                <p class="lead">Un recorrido breve por la clínica, la forma de atención y lo que puedes esperar antes de tu primera cita.</p>
            </div>
            <div class="video-media">
                <!-- Para activar el video, asigna el ID de YouTube a $videoId. El iframe usa youtube-nocookie y carga diferida. -->
                <img src="<?= e($videoPoster) ?>" alt="<?= e($videoTitle) ?>" loading="lazy" decoding="async">
                <?php if ($videoId !== ''): ?>
                    <iframe src="https://www.youtube-nocookie.com/embed/<?= e($videoId) ?>?rel=0" title="<?= e($videoTitle) ?>" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                <?php else: ?>
                    <div class="video-placeholder">
                        <strong>Video pendiente</strong>
                        <span>Asigna el ID en <code>$videoId</code> para mostrar el reproductor.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section" id="servicios" aria-labelledby="services-title">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Servicios</span>
                <h2 id="services-title">Tratamientos que cubrimos</h2>
                <p class="lead">Cada servicio se explica en una línea para que sepas qué esperar antes de reservar.</p>
            </div>

            <ul class="service-list">
                <li>
                    <div>
                        <h3>Ortodoncia</h3>
                        <p>Corrección de la posición dental y la mordida con seguimiento periódico.</p>
                    </div>
                    <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver detalle</a>
                </li>
                <li>
                    <div>
                        <h3>Endodoncia</h3>
                        <p>Tratamiento del conducto para conservar una pieza dental dañada.</p>
                    </div>
                    <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver detalle</a>
                </li>
                <li>
                    <div>
                        <h3>Profilaxis</h3>
                        <p>Limpieza profesional para retirar sarro y prevenir caries.</p>
                    </div>
                    <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver detalle</a>
                </li>
                <li>
                    <div>
                        <h3>Implantes</h3>
                        <p>Reemplazo de piezas ausentes con una solución fija y estable.</p>
                    </div>
                    <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver detalle</a>
                </li>
                <li>
                    <div>
                        <h3>Prótesis</h3>
                        <p>Rehabilitación de la función y la estética con prótesis fijas o removibles.</p>
                    </div>
                    <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver detalle</a>
                </li>
                <li>
                    <div>
                        <h3>Exodoncia</h3>
                        <p>Extracción de piezas dañadas con indicaciones de cuidado posterior.</p>
                    </div>
                    <a href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Ver detalle</a>
                </li>
            </ul>
        </div>
    </section>

    <section class="section" aria-labelledby="steps-title">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Reserva</span>
                <h2 id="steps-title">Cómo reservar tu cita</h2>
                <p class="lead">El proceso es el mismo que verás en tu panel de paciente.</p>
            </div>

            <ol class="booking-steps">
                <li>
                    <span class="step-number">1</span>
                    <div>
                        <h3>Elige un horario disponible</h3>
                        <p>Filtra por especialidad y selecciona la fecha y hora que prefieras.</p>
                    </div>
                </li>
                <li>
                    <span class="step-number">2</span>
                    <div>
                        <h3>Completa tus datos</h3>
                        <p>Ingresa DNI, fecha de nacimiento, dirección y un teléfono de contacto.</p>
                    </div>
                </li>
                <li>
                    <span class="step-number">3</span>
                    <div>
                        <h3>Revisa y confirma</h3>
                        <p>Verifica el resumen. La cita queda pendiente hasta que el consultorio la confirme.</p>
                    </div>
                </li>
            </ol>
        </div>
    </section>

    <section class="section" aria-labelledby="faq-title">
        <div class="container faq-layout">
            <div class="section-heading">
                <span class="eyebrow">Dudas frecuentes</span>
                <h2 id="faq-title">Preguntas frecuentes</h2>
                <p class="lead">Respuestas breves sobre el uso del sistema de citas.</p>
            </div>

            <div class="faq-list">
                <details>
                    <summary>¿Necesito crear una cuenta para reservar?</summary>
                    <p>Sí. El registro de paciente permite guardar tus datos y consultar el estado de tus citas.</p>
                </details>
                <details>
                    <summary>¿Qué significa que mi cita esté pendiente?</summary>
                    <p>La solicitud ya ocupa el horario, pero el consultorio todavía debe confirmarla.</p>
                </details>
                <details>
                    <summary>¿Puedo cancelar una cita?</summary>
                    <p>Sí, desde “Mis citas” mientras el estado permita la cancelación. El horario vuelve a quedar libre.</p>
                </details>
                <details>
                    <summary>¿Los datos de contacto son reales?</summary>
                    <p>No. Este es un proyecto de portafolio y los datos de la clínica son de ejemplo.</p>
                </details>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
