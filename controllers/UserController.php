<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Doctor.php'; // Asegúrate de que el modelo Doctor esté incluido

class UserController {
    private function appointmentBelongsToSession(array $appointment): bool
    {
        if (is_doctor()) {
            return (int) ($appointment['doctor_id'] ?? 0) === current_doctor_id();
        }

        if (is_patient()) {
            return (int) ($appointment['usuario_id'] ?? 0) === current_patient_id();
        }

        return false;
    }

    private function requireAppointmentAccess($citaId): array
    {
        require_login();

        $appointmentModel = new Appointment();
        $appointment = $appointmentModel->getAppointmentById((int) $citaId);

        if (!$appointment || !$this->appointmentBelongsToSession($appointment)) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        return $appointment;
    }

    public function patientDashboard() {
        require_patient();
    
        $userModel = new User();
        $appointmentModel = new Appointment();
    
        $patient = $userModel->readById($_SESSION['usuario_id']);
    
        $action = isset($_GET['action']) ? $_GET['action'] : '';
        $appointments = [];
    
        if ($action === 'viewAppointments') {
            $appointments = $appointmentModel->getPatientAppointments($_SESSION['usuario_id']);
        }
    
        require_once __DIR__ . '/../views/users/patient_dashboard.php';
    }
    

    public function requestAppointment(): bool {
        require_patient();
        require_post();
        csrf_require();

        $slotId = (int) ($_POST['disponibilidad_id'] ?? 0);
        $dni = trim($_POST['dni'] ?? '');
        $fechaNacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        $sexo = trim($_POST['sexo'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $telefonoDigitos = preg_replace('/\D+/', '', $telefono);
        $fechaValida = DateTime::createFromFormat('Y-m-d', $fechaNacimiento);

        $errores = [];
        if ($slotId <= 0) {
            $errores[] = 'Selecciona un horario disponible.';
        }
        if (!preg_match('/^\d{8}$/', $dni)) {
            $errores[] = 'El DNI debe tener 8 dígitos.';
        }
        if (!$fechaValida || $fechaValida->format('Y-m-d') !== $fechaNacimiento || $fechaNacimiento > date('Y-m-d')) {
            $errores[] = 'La fecha de nacimiento no es válida.';
        }
        if (!in_array($sexo, ['M', 'F'], true)) {
            $errores[] = 'El sexo debe ser M o F.';
        }
        if ($direccion === '' || mb_strlen($direccion) > 255) {
            $errores[] = 'La dirección es obligatoria.';
        }
        if ($telefonoDigitos === null || strlen($telefonoDigitos) < 6 || strlen($telefonoDigitos) > 15) {
            $errores[] = 'El teléfono no es válido.';
        }

        if ($errores) {
            $_SESSION['message'] = implode(' ', $errores);
            $_SESSION['message_type'] = 'error';
            return false;
        }

        $appointmentModel = new Appointment();
        $resultado = $appointmentModel->bookSlot($slotId, [
            'dni' => htmlspecialchars(strip_tags($dni)),
            'fecha_nacimiento' => $fechaNacimiento,
            'sexo' => $sexo,
            'direccion' => htmlspecialchars(strip_tags($direccion)),
            'telefono' => htmlspecialchars(strip_tags($telefono)),
            'usuario_id' => current_patient_id(),
            'insertar_nombre' => htmlspecialchars(strip_tags($_SESSION['usuario_nombre'] ?? '')),
        ]);

        if (!empty($resultado['ok'])) {
            $_SESSION['message'] = "Cita solicitada exitosamente.";
            $_SESSION['message_type'] = "success";
            return true;
        }

        $_SESSION['message'] = $resultado['message'] ?? "Error al solicitar la cita. Por favor, inténtelo de nuevo.";
        $_SESSION['message_type'] = "error";
        return false;
    }

    public function createUser() {
        require_post();
        csrf_require();

        $nombre = trim($_POST['nombre_completo'] ?? '');
        $correo = trim($_POST['correo_electronico'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        $contrasena = $_POST['contrasena'] ?? '';

        if ($nombre === '' || $usuario === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($contrasena) < 8) {
            $_SESSION['message'] = "Datos inválidos. Usa un correo válido y una contraseña de al menos 8 caracteres.";
            $_SESSION['message_type'] = "error";
            redirect('views/users/login_register.php');
        }

        $user = new User();
        $user->nombre_completo = htmlspecialchars(strip_tags($nombre));
        $user->correo_electronico = htmlspecialchars(strip_tags($correo));
        $user->usuario = htmlspecialchars(strip_tags($usuario));
        $user->contrasena = $contrasena;

        try {
            if (!$user->create()) {
                throw new RuntimeException('No se pudo crear el usuario.');
            }

            $authenticatedUser = $user->login($usuario, $contrasena);

            if (!$authenticatedUser) {
                throw new RuntimeException('No se pudo iniciar sesión.');
            }

            session_regenerate_id(true);
            $_SESSION['usuario'] = $authenticatedUser['usuario'];
            $_SESSION['usuario_id'] = (int) $authenticatedUser['usuario_id'];
            $_SESSION['usuario_nombre'] = $authenticatedUser['nombre_completo'];
            redirect('views/users/patient_dashboard.php');
        } catch (PDOException $ex) {
            error_log('Error al registrar usuario: ' . $ex->getMessage());
            $_SESSION['message'] = "No se pudo registrar. El correo o usuario ya existe.";
            $_SESSION['message_type'] = "error";
        } catch (Throwable $ex) {
            error_log('Error al registrar usuario: ' . $ex->getMessage());
            $_SESSION['message'] = "No se pudo registrar el usuario.";
            $_SESSION['message_type'] = "error";
        }

        redirect('views/users/login_register.php');
    }

    public function getUsers() {
        require_admin();
    }

    public function loginUser() {
        require_post();
        csrf_require();

        if (isset($_POST['usuario']) && isset($_POST['contrasena'])) {
            $usuario = trim($_POST['usuario']);
            $contrasena = $_POST['contrasena'];

            $user = new User();
            $authenticatedUser = $user->login($usuario, $contrasena);

            if ($authenticatedUser) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = $authenticatedUser['usuario'];
                $_SESSION['usuario_id'] = (int) $authenticatedUser['usuario_id'];
                $_SESSION['usuario_nombre'] = $authenticatedUser['nombre_completo'];
                redirect('views/users/patient_dashboard.php');
            }

            $_SESSION['message'] = "Inicio de sesión fallido. Credenciales inválidas.";
            $_SESSION['message_type'] = "error";
            redirect('views/users/login_register.php');
        }

        $_SESSION['message'] = "Entrada inválida.";
        $_SESSION['message_type'] = "error";
        redirect('views/users/login_register.php');
    }

    public function getPatientInfo($id) {
        require_patient();

        if ((int) $id !== current_patient_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        $userModel = new User();
        return $userModel->readById((int) $id);
    }

    public function getAppointmentsByUserId($userId) {
        require_patient();

        if ((int) $userId !== current_patient_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        $appointmentModel = new Appointment();
        return $appointmentModel->getPatientAppointmentsByIdd((int) $userId);
    }

    public function deleteAppointment($cita_id) {
        $this->requireAppointmentAccess($cita_id);

        $appointmentModel = new Appointment();
        return $appointmentModel->delete((int) $cita_id);
    }
    
    public function updateAppointment($cita_id, $data) {
        $this->requireAppointmentAccess($cita_id);

        $appointmentModel = new Appointment();
        $currentAppointment = $appointmentModel->getAppointmentById((int) $cita_id);
    
        $appointmentModel->cita_id = $cita_id;
        $appointmentModel->dni = htmlspecialchars(strip_tags($data['dni']));
        $appointmentModel->fecha_nacimiento = htmlspecialchars(strip_tags($data['fecha_nacimiento']));
        $appointmentModel->sexo = htmlspecialchars(strip_tags($data['sexo']));
        $appointmentModel->direccion = htmlspecialchars(strip_tags($data['direccion']));
        $appointmentModel->telefono = htmlspecialchars(strip_tags($data['telefono']));
        $appointmentModel->especialidad = htmlspecialchars(strip_tags($data['especialidad']));
        $appointmentModel->doctor_id = htmlspecialchars(strip_tags($data['doctor_id']));
        
        // Mantener el nombre original
        $appointmentModel->insertar_nombre = $currentAppointment['insertar_nombre'];
        
        // Mantener el estado original si no se proporciona
        $appointmentModel->estado = isset($data['estado']) ? htmlspecialchars(strip_tags($data['estado'])) : $currentAppointment['estado'];
    
        return $appointmentModel->update();
    }

    public function getAppointmentById($cita_id) {
        return $this->requireAppointmentAccess($cita_id);
    }

    public function getPatientAppointmentsByIdd($userId) {
        require_patient();

        if ((int) $userId !== current_patient_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        $appointmentModel = new Appointment();
        return $appointmentModel->getPatientAppointmentsByIdd((int) $userId);
    }

    public function getAppointmentByIddd($appointmentId) {
        return $this->requireAppointmentAccess($appointmentId);
    }
    
    public function cancelAppointment($appointmentId) {
        $this->requireAppointmentAccess($appointmentId);

        $appointmentModel = new Appointment();
        return $appointmentModel->cancelAppointment((int) $appointmentId);
    }
}
?>
