<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../controllers/UserController.php';

require_login();
require_post();
csrf_require();

$destino = is_doctor()
    ? 'views/users/patient_appointments.php'
    : 'views/users/patient_appointment_history.php';

if (isset($_POST['id'])) {
    $userController = new UserController();
    $ok = $userController->deleteAppointment((int) $_POST['id']);
    redirect($destino . ($ok ? '?message=Cita eliminada' : '?message=Error al eliminar la cita'));
}

redirect($destino . '?message=ID de cita no proporcionado');