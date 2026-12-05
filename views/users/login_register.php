<?php
require_once __DIR__ . '/../../config/bootstrap.php';
app_session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: patient_dashboard.php");
    exit();
}

$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['message_type'] ?? 'error';
unset($_SESSION['message'], $_SESSION['message_type']);

$headerVariant = 'auth';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Accede a HappyDent o crea tu cuenta de paciente para reservar una cita.">
    <title>Acceso de pacientes | HappyDent</title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/auth.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
<?php include __DIR__ . '/../cabecera/cabecera.php'; ?>

<main id="contenido-principal" class="auth-main">
    <div class="container auth-layout">
        <aside class="auth-aside" aria-label="Beneficios de tu cuenta HappyDent">
            <div>
                <span class="eyebrow"><?= hd_icon('heart', 'icon-sm') ?> Tu salud bucal</span>
                <h2>Reserva, revisa y gestiona tus citas en un solo lugar.</h2>
                <p>Tu cuenta de paciente te permite elegir un horario disponible, consultar el estado de tus citas y mantener tus datos listos para la próxima visita.</p>
                <ul class="auth-benefits">
                    <li><?= hd_icon('check-circle', 'icon-sm') ?> Horarios actualizados en tiempo real</li>
                    <li><?= hd_icon('shield', 'icon-sm') ?> Acceso protegido con sesión y token CSRF</li>
                    <li><?= hd_icon('calendar', 'icon-sm') ?> Historial de citas y cancelación cuando corresponda</li>
                </ul>
            </div>
            <span class="auth-aside-note"><?= hd_icon('info', 'icon-sm') ?> Proyecto de portafolio con datos demo</span>
        </aside>

        <section class="auth-card" aria-label="Acceso de pacientes">
            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType === 'success' ? 'alert-success' : 'alert-error' ?>" role="status" data-autohide="7000">
                    <?= hd_icon($messageType === 'success' ? 'check-circle' : 'alert-triangle', 'icon-sm') ?>
                    <span><?= e($message) ?></span>
                </div>
            <?php endif; ?>

            <div class="auth-tabs" role="tablist" aria-label="Iniciar sesión o crear cuenta">
                <button type="button" role="tab" id="tab-login" aria-controls="panel-login" aria-selected="true" data-auth-tab="login" class="is-active">Iniciar sesión</button>
                <button type="button" role="tab" id="tab-register" aria-controls="panel-register" aria-selected="false" tabindex="-1" data-auth-tab="register">Crear cuenta</button>
            </div>

            <div class="auth-panel is-active" id="panel-login" role="tabpanel" aria-labelledby="tab-login" data-auth-panel="login">
                <h2>Bienvenido de nuevo</h2>
                <p>Ingresa con tu usuario para ver tus citas y reservar un nuevo horario.</p>

                <form class="auth-form" action="../../public/index.php?controller=user&action=login" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="login-usuario">Usuario</label>
                        <input class="form-control" type="text" id="login-usuario" name="usuario" autocomplete="username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="login-contrasena">Contraseña</label>
                        <div class="password-field">
                            <input class="form-control" type="password" id="login-contrasena" name="contrasena" autocomplete="current-password" required>
                            <button class="password-toggle" type="button" data-toggle-password="login-contrasena" aria-label="Mostrar contraseña" aria-pressed="false">
                                <?= hd_icon('eye', 'icon-sm') ?>
                            </button>
                        </div>
                    </div>
                    <button class="btn btn-primary btn-block" type="submit">Entrar a mi cuenta</button>
                </form>

                <p class="auth-switch">¿Aún no tienes cuenta? <button type="button" data-auth-switch="register">Regístrate aquí</button></p>
            </div>

            <div class="auth-panel" id="panel-register" role="tabpanel" aria-labelledby="tab-register" data-auth-panel="register" hidden>
                <h2>Crea tu cuenta</h2>
                <p>Registra tus datos una vez y reserva tu primera cita en minutos.</p>

                <form class="auth-form" action="../../public/index.php?controller=user&action=create" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="register-nombre">Nombre completo</label>
                        <input class="form-control" type="text" id="register-nombre" name="nombre_completo" autocomplete="name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="register-correo">Correo electrónico</label>
                        <input class="form-control" type="email" id="register-correo" name="correo_electronico" autocomplete="email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="register-usuario">Usuario</label>
                        <input class="form-control" type="text" id="register-usuario" name="usuario" autocomplete="username" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="register-contrasena">Contraseña</label>
                        <div class="password-field">
                            <input class="form-control" type="password" id="register-contrasena" name="contrasena" autocomplete="new-password" minlength="8" required>
                            <button class="password-toggle" type="button" data-toggle-password="register-contrasena" aria-label="Mostrar contraseña" aria-pressed="false">
                                <?= hd_icon('eye', 'icon-sm') ?>
                            </button>
                        </div>
                        <span class="form-hint">Mínimo 8 caracteres.</span>
                    </div>
                    <button class="btn btn-primary btn-block" type="submit">Crear mi cuenta</button>
                </form>

                <p class="auth-switch">¿Ya tienes cuenta? <button type="button" data-auth-switch="login">Inicia sesión</button></p>
            </div>

            <p class="auth-alt">¿Eres odontólogo? <a href="<?= e(app_url('views/doctor/login.php')) ?>">Accede al panel de doctores</a></p>
        </section>
    </div>
</main>

<?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
