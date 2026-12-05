<?php require_once __DIR__ . '/../../config/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Especialidades odontológicas de HappyDent: ortodoncia, endodoncia, restauración, profilaxis, prótesis, implantes y exodoncia.">
    <title>Especialidades | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/tema.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/especialidades.css')) ?>">
</head>
<body class="hd-page">
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal">
    <section class="hd-encabezado">
        <div class="hd-wrap">
            <h1>Especialidades pensadas para tu salud bucal</h1>
            <p>Cada tratamiento se explica de forma clara para que puedas elegir con tranquilidad. Agenda tu cita y recibe orientación personalizada.</p>
        </div>
    </section>

    <nav class="hd-wrap esp-indice" aria-label="Lista de especialidades">
        <a href="#ortodoncia">Ortodoncia</a>
        <a href="#endodoncia">Endodoncia</a>
        <a href="#restauracion">Restauración</a>
        <a href="#profilaxis">Profilaxis</a>
        <a href="#protesis">Prótesis</a>
        <a href="#implantes">Implantes</a>
        <a href="#exodoncia">Exodoncia</a>
    </nav>

    <section class="hd-section">
        <div class="hd-wrap">
            <div class="esp-lista">
                <article class="hd-panel esp-item" id="ortodoncia">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/ortodoncia.jpg')) ?>" alt="Ortodoncia" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Alineación</span>
                        <h2>Ortodoncia</h2>
                        <p>Corrige la posición de los dientes y la mandíbula con tratamientos adaptados a cada etapa.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="hd-panel esp-item" id="endodoncia">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/endodoncia.jfif')) ?>" alt="Endodoncia" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Conservación</span>
                        <h2>Endodoncia</h2>
                        <p>Preservamos piezas dentales dañadas mediante técnicas que eliminan la infección y sellan el conducto.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="hd-panel esp-item" id="restauracion">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/restauracion dental.png')) ?>" alt="Restauración dental" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Función</span>
                        <h2>Restauración dental</h2>
                        <p>Devolvemos forma y función al diente con materiales estéticos y procedimientos precisos.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="hd-panel esp-item" id="profilaxis">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/profilaxis.jfif')) ?>" alt="Profilaxis" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Prevención</span>
                        <h2>Profilaxis</h2>
                        <p>Limpieza profesional para retirar sarro y bacterias, prevenir enfermedades y mantener tu sonrisa sana.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar limpieza</a>
                    </div>
                </article>

                <article class="hd-panel esp-item" id="protesis">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/protesis.png')) ?>" alt="Prótesis dental" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Rehabilitación</span>
                        <h2>Prótesis</h2>
                        <p>Reponemos piezas ausentes con soluciones fijas o removibles que recuperan estética y comodidad.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="hd-panel esp-item" id="implantes">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/implante.jpg')) ?>" alt="Implantes dentales" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Reemplazo</span>
                        <h2>Implantes</h2>
                        <p>Reemplazamos raíces dentales con implantes que devuelven estabilidad, aspecto y funcionalidad.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>

                <article class="hd-panel esp-item" id="exodoncia">
                    <div class="esp-foto">
                        <img src="<?= e(app_url('assets/images/exodoncia.jpg')) ?>" alt="Exodoncia" loading="lazy">
                    </div>
                    <div class="esp-texto">
                        <span class="esp-etiqueta">Extracción</span>
                        <h2>Exodoncia</h2>
                        <p>Extracción cuidadosa de piezas dañadas o sin espacio, con seguimiento y recomendaciones claras.</p>
                        <a class="hd-boton" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar evaluación</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>