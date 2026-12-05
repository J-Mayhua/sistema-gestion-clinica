<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_doctor();

require_once __DIR__ . '/../../controllers/DoctorController.php';

$doctorController = new DoctorController();
$appointments = $doctorController->getAppointmentsByDoctorId(current_doctor_id());
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas</title>
    <link rel="stylesheet" href="../../assets/css/doctor_styles.css">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
    <?php $headerVariant = 'doctor'; include __DIR__ . '/../cabecera/cabecera.php'; ?>
    <main>
        <section>
            <h2>Mis Citas</h2>
            <?php if (empty($appointments)): ?>
                <p>No tienes citas registradas.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Paciente</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Especialidad</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr>
                                <td><?= e($appointment['cita_id']) ?></td>
                                <td><?= e($appointment['insertar_nombre']) ?></td>
                                <td><?= e($appointment['dni']) ?></td>
                                <td><?= e($appointment['telefono']) ?></td>
                                <td><?= e($appointment['especialidad']) ?></td>
                                <td><?= e($appointment['estado']) ?></td>
                                <td>
                                    <form action="../users/update_appointment_status.php" method="post" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="appointment_id" value="<?= e($appointment['cita_id']) ?>">
                                        <select name="status">
                                            <?php foreach (array_unique(array_merge([$appointment['estado']], Appointment::transicionesPermitidas($appointment['estado']))) as $estado): ?>
                                                <option value="<?= e($estado) ?>" <?= $appointment['estado'] === $estado ? 'selected' : '' ?>><?= e($estado) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit">Actualizar</button>
                                    </form>
                                    <form action="../users/delete_appointment.php" method="post" style="display:inline;" onsubmit="return confirm('¿Eliminar esta cita?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= e($appointment['cita_id']) ?>">
                                        <button type="submit">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
    <?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
