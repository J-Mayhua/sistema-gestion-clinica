<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_doctor();

require_once __DIR__ . '/../../controllers/DoctorController.php';

$doctorController = new DoctorController();
$patients = $doctorController->getPatients();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pacientes</title>
    <link rel="stylesheet" href="../../assets/css/doctor_styles.css">
</head>
<body>
    <header>
        <h1>Lista de Pacientes</h1>
        <nav>
            <a href="dashboard.php">Inicio</a>
            <a href="doctor_appointments.php">Citas</a>
            <a href="logout.php">Salir</a>
        </nav>
    </header>
    <main>
        <h2>Pacientes con citas</h2>
        <?php if (empty($patients)): ?>
            <p>No hay pacientes registrados.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Paciente</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Especialidad</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                        <tr>
                            <td><?= e($patient['insertar_nombre']) ?></td>
                            <td><?= e($patient['dni']) ?></td>
                            <td><?= e($patient['telefono']) ?></td>
                            <td><?= e($patient['especialidad']) ?></td>
                            <td><?= e($patient['estado']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
