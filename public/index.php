<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../autoload.php';

$controller = $_GET['controller'] ?? null;
$action = $_GET['action'] ?? null;

switch ($controller) {
    case 'doctor':
        require_once __DIR__ . '/../controllers/DoctorController.php';
        $doctorController = new DoctorController();

        switch ($action) {
            case 'login':
                $doctorController->loginDoctor();
                break;
            case 'getPatients':
                require_doctor();
                json_response(['success' => true, 'patients' => $doctorController->getPatients()]);
                break;
            case 'updateCalendar':
                require_doctor();
                $calendarData = json_decode(file_get_contents('php://input'), true);
                json_response($doctorController->updateCalendar($calendarData));
                break;
            case 'create':
            default:
                http_response_code(404);
                exit('Recurso no disponible.');
        }
        break;

    case 'user':
        require_once __DIR__ . '/../controllers/UserController.php';
        $userController = new UserController();

        switch ($action) {
            case 'create':
                $userController->createUser();
                break;
            case 'login':
                $userController->loginUser();
                break;
            case 'index':
            default:
                http_response_code(404);
                exit('Recurso no disponible.');
        }
        break;

    case 'appointment':
        require_once __DIR__ . '/../controllers/AppointmentController.php';
        $appointmentController = new AppointmentController();

        switch ($action) {
            case 'create':
                $appointmentController->createAppointment();
                break;
            case 'index':
                require_doctor();
                json_response([
                    'success' => true,
                    'appointments' => $appointmentController->getDoctorAppointments(current_doctor_id()),
                ]);
                break;
            default:
                http_response_code(404);
                exit('Recurso no disponible.');
        }
        break;

    default:
        http_response_code(404);
        exit('Recurso no disponible.');
}
