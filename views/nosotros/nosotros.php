<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../models/Doctor.php';

$doctor = null;

try {
    $doctorModel = new Doctor();
    $doctor = $doctorModel->getDoctorById(1);
} catch (Throwable $ex) {
    $doctor = null;
}

$doctor = $doctor ?: [
    'nombres' => 'Ana',
    'apellidos' => 'Demo',
    'especialidad' => 'Odontología General',
    'horario' => 'Lun-Vie 09:00-18:00',
];

$doctorName = trim(($doctor['nombres'] ?? '') . ' ' . ($doctor['apellidos'] ?? ''));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Conoce HappyDent: nuestra forma de trabajo, misión, visión y el doctor de ejemplo de la clínica.">
    <title>Nosotros | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/nosotros.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal">
    <div class="container">
        <section class="about-header" aria-labelledby="about-title">
            <nav class="breadcrumbs" aria-label="Migas de pan">
                <a href="<?= e(app_url('index.php')) ?>">Inicio</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Nosotros</span>
            </nav>
            <h1 id="about-title">Nosotros</h1>
            <p>Una clínica dental de ejemplo con atención cercana, información clara y reserva de citas en línea.</p>
        </section>

        <section class="about-intro" aria-labelledby="quienes-somos">
            <div class="about-copy">
                <h2 id="quienes-somos">Quiénes somos</h2>
                <p>HappyDent es un proyecto de portafolio que muestra cómo una clínica dental puede organizar sus especialidades, horarios y citas desde un mismo sistema.</p>
                <p>La atención se plantea desde la escucha y la explicación sencilla. El paciente elige un horario disponible, completa sus datos y puede revisar el estado de su solicitud desde su panel.</p>
            </div>
            <figure class="about-figure">
                <img src="<?= e(app_url('assets/images/fondo_atencion.jpg')) ?>" alt="Sala de atención de la clínica dental HappyDent" loading="lazy" decoding="async">
            </figure>
        </section>

        <section class="about-pillars" aria-label="Misión y visión">
            <article class="about-pillar">
                <h2>Misión</h2>
                <p>Ofrecer atención dental clara y cercana, con explicaciones sencillas y un proceso de reserva que permita al paciente elegir su horario con tranquilidad.</p>
            </article>
            <article class="about-pillar">
                <h2>Visión</h2>
                <p>Ser una clínica de referencia en la experiencia de reserva y seguimiento de citas, manteniendo una comunicación transparente con cada paciente.</p>
            </article>
        </section>

        <section class="about-how" aria-labelledby="como-trabajamos">
            <h2 id="como-trabajamos">Cómo trabajamos</h2>
            <ol class="about-steps">
                <li>
                    <span class="about-step-number" aria-hidden="true">01</span>
                    <div>
                        <h3>Escuchamos</h3>
                        <p>Conocemos la necesidad del paciente y revisamos la disponibilidad de horarios.</p>
                    </div>
                </li>
                <li>
                    <span class="about-step-number" aria-hidden="true">02</span>
                    <div>
                        <h3>Evaluamos</h3>
                        <p>El especialista revisa el caso y explica las opciones de tratamiento.</p>
                    </div>
                </li>
                <li>
                    <span class="about-step-number" aria-hidden="true">03</span>
                    <div>
                        <h3>Coordinamos</h3>
                        <p>El paciente elige el horario que mejor se adapta a su rutina.</p>
                    </div>
                </li>
                <li>
                    <span class="about-step-number" aria-hidden="true">04</span>
                    <div>
                        <h3>Acompañamos</h3>
                        <p>Damos seguimiento a la cita y a las indicaciones posteriores.</p>
                    </div>
                </li>
            </ol>
        </section>

        <section class="about-doctor-section" aria-labelledby="doctor-demo">
            <h2 id="doctor-demo">El doctor</h2>
            <div class="about-doctor">
                <div>
                    <h3>Dr(a). <?= e($doctorName) ?></h3>
                    <p class="about-doctor-meta">Especialidad: <?= e($doctor['especialidad'] ?? '—') ?></p>
                    <p class="about-doctor-meta">Horario: <?= e($doctor['horario'] ?? '—') ?></p>
                </div>
                <p class="about-doctor-note">Datos de ejemplo del doctor demo de la clínica.</p>
            </div>
        </section>
    </div>

    <section class="about-cta" aria-labelledby="cta-nosotros">
        <div class="container about-cta-inner">
            <div>
                <h2 id="cta-nosotros">¿Quieres reservar tu cita?</h2>
                <p>Elige un horario disponible y completa tus datos en el panel de paciente.</p>
            </div>
            <a class="btn btn-primary" href="<?= e(app_url('views/users/login_register.php')) ?>">Reservar cita</a>
        </div>
    </section>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
