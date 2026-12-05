<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_patient();
require_post();
csrf_require();

require_once __DIR__ . '/../../controllers/UserController.php';

$userController = new UserController();
$userController->requestAppointment();

redirect('views/users/patient_request_form.php');
?>