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

    <section class="section" id="servicios" aria-labelledby="services-title">
        <div class="container">
            <div class="section-heading section-heading--center">
                <span class="eyebrow">Servicios</span>
                <h2 id="services-title">Tratamientos para cada necesidad</h2>
                <p class="lead">Un equipo multidisciplinario y una atención explicada con claridad, desde la prevención hasta la rehabilitación.</p>
            </div>

            <div class="service-grid">
                <article class="service-card">
                    <span class="service-icon"><?= hd_icon('smile') ?></span>
                    <h3>Ortodoncia</h3>
                    <p>Alineamos tus dientes y cuidamos la mordida con opciones adaptadas a cada etapa.</p>
                    <a class="service-link" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Conocer más <?= hd_icon('arrow-right', 'icon-sm') ?></a>
                </article>

                <article class="service-card">
                    <span class="service-icon"><?= hd_icon('activity') ?></span>
                    <h3>Endodoncia</h3>
                    <p>Tratamos piezas dañadas para conservar tu diente y aliviar la molestia.</p>
                    <a class="service-link" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Conocer más <?= hd_icon('arrow-right', 'icon-sm') ?></a>
                </article>

                <article class="service-card">
                    <span class="service-icon"><?= hd_icon('sparkles') ?></span>
                    <h3>Profilaxis</h3>
                    <p>Limpieza profesional para prevenir caries y mantener encías saludables.</p>
                    <a class="service-link" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Conocer más <?= hd_icon('arrow-right', 'icon-sm') ?></a>
                </article>

                <article class="service-card">
                    <span class="service-icon"><?= hd_icon('plus-circle') ?></span>
                    <h3>Implantes</h3>
                    <p>Reemplazamos piezas ausentes con soluciones estables y de aspecto natural.</p>
                    <a class="service-link" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Conocer más <?= hd_icon('arrow-right', 'icon-sm') ?></a>
                </article>

                <article class="service-card">
                    <span class="service-icon"><?= hd_icon('award') ?></span>
                    <h3>Prótesis</h3>
                    <p>Recuperamos función y estética con prótesis fijas o removibles.</p>
                    <a class="service-link" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Conocer más <?= hd_icon('arrow-right', 'icon-sm') ?></a>
                </article>

                <article class="service-card">
                    <span class="service-icon"><?= hd_icon('shield') ?></span>
                    <h3>Exodoncia</h3>
                    <p>Extracciones cuidadosas con indicaciones claras para tu recuperación.</p>
                    <a class="service-link" href="<?= e(app_url('views/especialidades/especialidades.php')) ?>">Conocer más <?= hd_icon('arrow-right', 'icon-sm') ?></a>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--muted" id="equipo" aria-labelledby="team-title">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Equipo</span>
                <h2 id="team-title">Profesionales que te escuchan</h2>
                <p class="lead">Conoce al equipo de ejemplo de HappyDent. Cada especialista acompaña tu tratamiento con explicaciones sencillas y seguimiento cercano.</p>
            </div>

            <div class="team-grid">
                <article class="team-card">
                    <div class="team-media">
                        <img src="<?= e(app_url('assets/images/DOC1.jpg')) ?>" alt="Dra. Ana Demo, odontología general" loading="lazy" decoding="async">
                    </div>
                    <div class="team-body">
                        <span class="team-role">Odontología general</span>
                        <h3>Dra. Ana Demo</h3>
                        <p>Evaluación integral, prevención y tratamientos de cuidado diario.</p>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-media">
                        <img src="<?= e(app_url('assets/images/DOCTOR.jpg')) ?>" alt="Dr. Luis Muestra, ortodoncia" loading="lazy" decoding="async">
                    </div>
                    <div class="team-body">
                        <span class="team-role">Ortodoncia</span>
                        <h3>Dr. Luis Muestra</h3>
                        <p>Alineación dental y planificación de tratamientos con seguimiento.</p>
                    </div>
                </article>

                <article class="team-card">
                    <div class="team-media">
                        <img src="<?= e(app_url('assets/images/doc.jfif')) ?>" alt="Dra. Carla Ejemplo, endodoncia" loading="lazy" decoding="async">
                    </div>
                    <div class="team-body">
                        <span class="team-role">Endodoncia</span>
                        <h3>Dra. Carla Ejemplo</h3>
                        <p>Conservación de piezas dentales y manejo del dolor con enfoque cuidadoso.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="steps-title">
        <div class="container">
            <div class="section-heading section-heading--center">
                <span class="eyebrow">Reserva simple</span>
                <h2 id="steps-title">Tu cita en tres pasos</h2>
                <p class="lead">Sin llamadas ni complicaciones: elige un horario, completa tus datos y confirma.</p>
            </div>

            <div class="steps-grid">
                <article class="step-card">
                    <span class="step-number">1</span>
                    <h3>Elige tu horario</h3>
                    <p>Consulta los horarios disponibles y selecciona el que mejor se ajuste a ti.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">2</span>
                    <h3>Completa tus datos</h3>
                    <p>Ingresa tu información básica para que el equipo pueda atenderte.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">3</span>
                    <h3>Recibe confirmación</h3>
                    <p>Tu solicitud queda registrada y el consultorio gestiona la confirmación.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="cta-band" aria-labelledby="cta-title">
        <div class="container cta-inner">
            <div>
                <h2 id="cta-title">¿Listo para cuidar tu sonrisa?</h2>
                <p>Reserva tu evaluación y da el primer paso con tranquilidad.</p>
            </div>
            <a class="btn btn-light btn-lg" href="<?= e(app_url('views/users/login_register.php')) ?>">
                <?= hd_icon('calendar', 'icon-sm') ?> Reservar mi cita
            </a>
        </div>
    </section>

    <section class="section" id="contacto" aria-labelledby="contact-title">
        <div class="container contact-grid">
            <div>
                <span class="eyebrow">Contacto</span>
                <h2 id="contact-title">Estamos cerca de ti</h2>
                <p class="lead">Estos son datos de ejemplo para el portafolio. En un proyecto real se reemplazan por la dirección, teléfonos y correo de la clínica.</p>

                <div class="contact-list">
                    <div class="contact-item">
                        <span class="contact-icon"><?= hd_icon('map-pin') ?></span>
                        <div>
                            <strong>Dirección</strong>
                            <span>Av. Ejemplo 123, Ciudad Demo</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon"><?= hd_icon('phone') ?></span>
                        <div>
                            <strong>Teléfono</strong>
                            <a href="tel:+51900000000">900 000 000</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon"><?= hd_icon('mail') ?></span>
                        <div>
                            <strong>Correo</strong>
                            <a href="mailto:contacto@happydent.example">contacto@happydent.example</a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <span class="contact-icon"><?= hd_icon('clock') ?></span>
                        <div>
                            <strong>Horario</strong>
                            <span>Lun a vie 09:00–19:00 · Sáb 09:00–13:00</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="map-card" role="img" aria-label="Mapa de ejemplo con la ubicación de HappyDent en Av. Ejemplo 123">
                <div class="map-pin">
                    <span class="map-icon"><?= hd_icon('map-pin') ?></span>
                    <strong>HappyDent</strong>
                    <span>Av. Ejemplo 123 · Ciudad Demo</span>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
