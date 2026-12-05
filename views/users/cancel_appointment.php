<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();
require_post();
csrf_require();

require_once __DIR__ . '/../../controllers/UserController.php';

$userController = new UserController();

if (!isset($_POST['id'])) {
    redirect('views/users/patient_appointment_history.php');
}

$appointment = $userController->getAppointmentByIddd((int) $_POST['id']);
$result = $userController->cancelAppointment((int) $_POST['id']);

$message = $result
    ? "Cita cancelada exitosamente."
    : "Error al cancelar la cita.";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelar Cita</title>
    <link rel="stylesheet" href="../../assets/css/patient_styles.css">
</head>
<body>
    <header>
        <h1>Cancelar Cita</h1>
    </header>
    <main>
        <section>
            <h2><?= e($message) ?></h2>
            <a href="patient_appointment_history.php">Volver al Historial de Citas</a>
        </section>
    </main>
</body>
</html>