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
</head>
<body>
    <header>
        <h1>Gestión de Citas</h1>
        <nav>
            <a href="dashboard.php">Inicio</a>
            <a href="logout.php">Salir</a>
        </nav>
    </header>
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
                                            <option value="Pendiente" <?= $appointment['estado'] === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                            <option value="Confirmada" <?= $appointment['estado'] === 'Confirmada' ? 'selected' : '' ?>>Confirmada</option>
                                            <option value="Completada" <?= $appointment['estado'] === 'Completada' ? 'selected' : '' ?>>Completada</option>
                                            <option value="Cancelada" <?= $appointment['estado'] === 'Cancelada' ? 'selected' : '' ?>>Cancelada</option>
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
</body>
</html>
