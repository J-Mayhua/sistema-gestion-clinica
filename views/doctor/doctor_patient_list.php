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
    <link rel="stylesheet" href="<?= e(app_url('assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/cabecera.css')) ?>">
</head>
<body>
    <?php $headerVariant = 'doctor'; include __DIR__ . '/../cabecera/cabecera.php'; ?>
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
    <?php include __DIR__ . '/../cabecera/pie.php'; ?>
</body>
</html>
