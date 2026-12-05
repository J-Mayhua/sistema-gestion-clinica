<?php require_once __DIR__ . '/../../config/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Especialidades odontológicas de HappyDent: ortodoncia, endodoncia, restauración, profilaxis, prótesis, implantes y exodoncia.">
    <title>Especialidades | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/specialties.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal">
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Tratamientos</span>
            <h1>Especialidades pensadas para tu salud bucal</h1>
            <p class="lead">Cada tratamiento se explica de forma clara para que puedas elegir con tranquilidad. Agenda tu cita y recibe orientación personalizada.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="specialty-grid">
                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/ortodoncia.jpg')) ?>" alt="Ortodoncia" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Alineación</span>
                        <h2>Ortodoncia</h2>
                        <p>Corrige la posición de los dientes y la mandíbula con tratamientos adaptados a cada etapa.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/endodoncia.jfif')) ?>" alt="Endodoncia" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Conservación</span>
                        <h2>Endodoncia</h2>
                        <p>Preservamos piezas dentales dañadas mediante técnicas que eliminan la infección y sellan el conducto.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/restauracion dental.png')) ?>" alt="Restauración dental" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Función</span>
                        <h2>Restauración dental</h2>
                        <p>Devolvemos forma y función al diente con materiales estéticos y procedimientos precisos.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/profilaxis.jfif')) ?>" alt="Profilaxis" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Prevención</span>
                        <h2>Profilaxis</h2>
                        <p>Limpieza profesional para retirar sarro y bacterias, prevenir enfermedades y mantener tu sonrisa sana.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar limpieza</a>
                    </div>
                </article>

                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/protesis.png')) ?>" alt="Prótesis dental" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Rehabilitación</span>
                        <h2>Prótesis</h2>
                        <p>Reponemos piezas ausentes con soluciones fijas o removibles que recuperan estética y comodidad.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/implante.jpg')) ?>" alt="Implantes dentales" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Reemplazo</span>
                        <h2>Implantes</h2>
                        <p>Reemplazamos raíces dentales con implantes que devuelven estabilidad, aspecto y funcionalidad.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="specialty-card">
                    <div class="specialty-media">
                        <img src="<?= e(app_url('assets/images/exodoncia.jpg')) ?>" alt="Exodoncia" loading="lazy">
                    </div>
                    <div class="specialty-body">
                        <span class="pill">Extracción</span>
                        <h2>Exodoncia</h2>
                        <p>Extracción cuidadosa de piezas dañadas o sin espacio, con seguimiento y recomendaciones claras.</p>
                        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
