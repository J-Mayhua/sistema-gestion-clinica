<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();

require_once __DIR__ . '/../../models/Disponibilidad.php';

$disponibilidadModel = new Disponibilidad();
$horarios = $disponibilidadModel->getDisponiblesParaPacientes();
$selectedSlotId = isset($_GET['disponibilidad_id']) ? (int) $_GET['disponibilidad_id'] : 0;

$message = '';
$messageType = '';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $messageType = $_SESSION['message_type'] ?? 'error';
    unset($_SESSION['message'], $_SESSION['message_type']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Cita - HappyDent</title>
    <link rel="stylesheet" href="../../assets/css/formulario.css">
    <link rel="stylesheet" href="../../assets/css/patient_styles.css">
    <style>
        .message { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<header>
    <div class="logo">HappyDent</div>
    <div class="user-actions">
        <a href="logout.php">SALIR</a>
    </div>
</header>
<main>
    <div class="column left">
        <img src="<?= e($_SESSION['profile_image'] ?? '../../assets/images/tarjeta.jpg') ?>" alt="Foto de perfil" class="profile-image">
        <a href="patient_dashboard.php" class="action-button">INICIO</a>
        <a href="patient_appointment_history.php" class="action-button">MIS CITAS</a>
    </div>
    <form action="store_cita.php" method="post" class="appointment-form">
        <?= csrf_field() ?>
        <h2>Formulario de Solicitud de Cita</h2>

        <?php if ($message): ?>
            <div class="message <?= e($messageType) ?>"><?= e($message) ?></div>
        <?php endif; ?>

        <?php if (empty($horarios)): ?>
            <div class="message error">No hay horarios disponibles en este momento.</div>
        <?php endif; ?>

        <div class="form-group">
            <label for="nombre_completo">Nombre Completo:</label>
            <input type="text" id="nombre_completo" value="<?= e($_SESSION['usuario_nombre'] ?? '') ?>" readonly>
        </div>

        <div class="form-group">
            <label for="disponibilidad_id">Horario disponible:</label>
            <select id="disponibilidad_id" name="disponibilidad_id" required>
                <option value="">Selecciona fecha, hora y doctor</option>
                <?php foreach ($horarios as $horario): ?>
                    <option value="<?= (int) $horario['disponibilidad_id'] ?>" <?= (int) $horario['disponibilidad_id'] === $selectedSlotId ? 'selected' : '' ?>>
                        <?= e(date('d/m/Y', strtotime($horario['fecha']))) ?> ·
                        <?= e(substr($horario['hora_inicio'], 0, 5)) ?>-<?= e(substr($horario['hora_fin'], 0, 5)) ?> ·
                        Dr. <?= e(trim($horario['doctor_nombres'] . ' ' . $horario['doctor_apellidos'])) ?> ·
                        <?= e($horario['especialidad']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="dni">DNI:</label>
            <input type="text" id="dni" name="dni" inputmode="numeric" pattern="\d{8}" maxlength="8" required>
        </div>

        <div class="form-group">
            <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" max="<?= e(date('Y-m-d')) ?>" required>
        </div>

        <div class="form-group">
            <label for="sexo">Sexo:</label>
            <select id="sexo" name="sexo" required>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
            </select>
        </div>

        <div class="form-group">
            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" maxlength="255" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" inputmode="tel" maxlength="20" required>
        </div>

        <div class="form-group">
            <input type="submit" name="request_appointment" value="Solicitar Cita" class="submit-btn" <?= empty($horarios) ? 'disabled' : '' ?>>
        </div>
    </form>
</main>
</body>
</html>
