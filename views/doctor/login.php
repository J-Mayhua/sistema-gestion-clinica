<?php
require_once __DIR__ . '/../../config/bootstrap.php';
$message = $message ?? '';
$headerVariant = 'auth';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acceso al panel de doctores de HappyDent.">
    <title>Acceso de doctores | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal" class="auth-main">
    <div class="container auth-layout doctor-auth">
        <aside class="auth-aside" aria-label="Acceso al panel clínico">
            <div>
                <span class="eyebrow"><?= hd_icon('stethoscope', 'icon-sm') ?> Panel clínico</span>
                <h2>Organiza tu agenda y acompaña cada tratamiento.</h2>
                <p>Desde el panel del doctor puedes revisar solicitudes, gestionar tus horarios y dar seguimiento a las citas de tus pacientes.</p>
                <ul class="auth-benefits">
                    <li><?= hd_icon('calendar', 'icon-sm') ?> Resumen de solicitudes del día</li>
                    <li><?= hd_icon('clock', 'icon-sm') ?> Disponibilidad sin solapamientos</li>
                    <li><?= hd_icon('users', 'icon-sm') ?> Seguimiento de pacientes y estados</li>
                </ul>
            </div>
            <span class="auth-aside-note"><?= hd_icon('shield', 'icon-sm') ?> Acceso exclusivo para personal autorizado</span>
        </aside>

        <section class="auth-card" aria-label="Inicio de sesión de doctores">
            <?php if ($message !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <?= hd_icon('alert-triangle', 'icon-sm') ?>
                    <span><?= e($message) ?></span>
                </div>
            <?php endif; ?>

            <h1>Acceso de doctores</h1>
            <p>Ingresa con tu correo profesional para gestionar tu agenda.</p>

            <form class="auth-form" action="../../public/index.php?controller=doctor&action=login" method="POST">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="doctor-correo">Correo electrónico</label>
                    <input class="form-control" type="email" id="doctor-correo" name="correo" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="doctor-contrasena">Contraseña</label>
                    <div class="password-field">
                        <input class="form-control" type="password" id="doctor-contrasena" name="contrasena" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" data-toggle-password="doctor-contrasena" aria-label="Mostrar contraseña" aria-pressed="false">
                            <?= hd_icon('eye', 'icon-sm') ?>
                        </button>
                    </div>
                </div>
                <button class="btn btn-primary btn-block" type="submit">Entrar al panel</button>
            </form>

            <p class="auth-alt">¿Eres paciente? <a href="<?= e(app_url('views/users/login_register.php')) ?>">Accede a tu cuenta de paciente</a></p>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
