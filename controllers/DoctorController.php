<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../models/Doctor.php';
require_once __DIR__ . '/../models/Appointment.php';

class DoctorController {
    private $doctorModel;
    private $appointmentModel;

    public function __construct() {
        $this->doctorModel = new Doctor();
        $this->appointmentModel = new Appointment();
    }

    public function createDoctor() {
        require_admin();
        require_post();
        csrf_require();

        $doctor = new Doctor();
        $doctor->correo = htmlspecialchars(strip_tags($_POST['correo']));
        $doctor->contrasena = $_POST['contrasena'];
        $doctor->nombres = htmlspecialchars(strip_tags($_POST['nombres']));
        $doctor->apellidos = htmlspecialchars(strip_tags($_POST['apellidos']));
        $doctor->especialidad = htmlspecialchars(strip_tags($_POST['especialidad']));
        $doctor->telefono = htmlspecialchars(strip_tags($_POST['telefono']));
        $doctor->horario = htmlspecialchars(strip_tags($_POST['horario']));

        if ($doctor->create()) {
            return ["success" => true, "message" => "Doctor created successfully."];
        } else {
            return ["success" => false, "message" => "Doctor could not be created."];
        }
    }

    public function getDoctors() {
        require_login();

        return $this->doctorModel->read();
    }

    public function loginDoctor() {
        require_post();
        csrf_require();

        $message = '';
    
        if (isset($_POST['correo']) && isset($_POST['contrasena'])) {
            $doctor = new Doctor();
            $doctor->correo = trim($_POST['correo']);
            $doctor->contrasena = $_POST['contrasena'];
    
            $result = $doctor->login();
    
            if ($result) {
                session_regenerate_id(true);
                $_SESSION['doctor_id'] = (int) $result['doctor_id'];
                $_SESSION['doctor_name'] = $result['nombres'];
                redirect('views/doctor/dashboard.php');
            }

            $message = "Correo electrónico o contraseña incorrectos";
        }
    
        // Incluir la vista con el mensaje
        include __DIR__ . '/../views/doctor/login.php';
    }
    public function dashboard() {
        require_doctor();

        $doctor_id = current_doctor_id();
        $appointments = $this->appointmentModel->getDoctorAppointments($doctor_id);
        return ["success" => true, "appointments" => $appointments];
    }

    public function updateCalendar($calendarData = null) {
        require_doctor();
        require_post();
        csrf_require();

        $calendarData = $calendarData ?? ($_POST['calendar_data'] ?? null);

        if (is_array($calendarData) && $this->doctorModel->updateCalendar($calendarData)) {
            return ["success" => true, "message" => "Calendario actualizado."];
        }

        return ["success" => false, "message" => "No se pudo actualizar el calendario."];
    }

    public function getAppointmentById($appointmentId) {
        require_doctor();

        $appointment = $this->appointmentModel->getAppointmentByIddd($appointmentId);

        if (!$appointment || (int) $appointment['doctor_id'] !== current_doctor_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        return $appointment;
    }

    public function getAppointmentsByDoctorId($doctorId) {
        require_doctor();

        if ((int) $doctorId !== current_doctor_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        return $this->appointmentModel->getDoctorAppointments((int) $doctorId);
    }

    public function getPatients() {
        require_doctor();

        $this->doctorModel->doctor_id = current_doctor_id();
        return $this->doctorModel->getPatients();
    }

    public function updateAppointmentStatus($appointmentId, $status) {
        require_doctor();
        require_post();
        csrf_require();

        $appointment = $this->appointmentModel->getAppointmentByIddd($appointmentId);

        if (!$appointment || (int) $appointment['doctor_id'] !== current_doctor_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        if (!in_array($status, Appointment::estadosValidos(), true)
            || !Appointment::transicionValida($appointment['estado'], $status)) {
            return false;
        }

        try {
            if ($status === 'Cancelada') {
                return $this->appointmentModel->cancelAppointment((int) $appointmentId);
            }

            return $this->appointmentModel->updateStatus((int) $appointmentId, $status);
        } catch (Exception $e) {
            error_log("Error al actualizar estado de cita: " . $e->getMessage());
            return false;
        }
    }

    public function getDoctorById($doctorId) {
        require_login();

        return $this->doctorModel->getDoctorById((int) $doctorId);
    }

    public function createAppointment($appointmentData) {
        require_doctor();
        require_post();
        csrf_require();

        $this->appointmentModel->dni = $appointmentData['dni'];
        $this->appointmentModel->fecha_nacimiento = $appointmentData['fecha_nacimiento'];
        $this->appointmentModel->sexo = $appointmentData['sexo'];
        $this->appointmentModel->direccion = $appointmentData['direccion'];
        $this->appointmentModel->telefono = $appointmentData['telefono'];
        $this->appointmentModel->especialidad = $appointmentData['especialidad'];
        $this->appointmentModel->usuario_id = $appointmentData['usuario_id'];
        $this->appointmentModel->doctor_id = current_doctor_id();

        if ($this->appointmentModel->create()) {
            return ["success" => true, "message" => "Cita creada correctamente."];
        }

        return ["success" => false, "message" => "No se pudo crear la cita."];
    }

    public function updateAppointment($appointmentData) {
        require_doctor();
        require_post();
        csrf_require();

        $appointment = $this->appointmentModel->getAppointmentById($appointmentData['cita_id']);

        if (!$appointment || (int) $appointment['doctor_id'] !== current_doctor_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        $this->appointmentModel->cita_id = $appointmentData['cita_id'];
        $this->appointmentModel->dni = $appointmentData['dni'];
        $this->appointmentModel->fecha_nacimiento = $appointmentData['fecha_nacimiento'];
        $this->appointmentModel->sexo = $appointmentData['sexo'];
        $this->appointmentModel->direccion = $appointmentData['direccion'];
        $this->appointmentModel->telefono = $appointmentData['telefono'];
        $this->appointmentModel->especialidad = $appointmentData['especialidad'];
        $this->appointmentModel->doctor_id = current_doctor_id();
        $this->appointmentModel->insertar_nombre = $appointment['insertar_nombre'];
        $this->appointmentModel->estado = $appointment['estado'];

        if ($this->appointmentModel->update()) {
            return ["success" => true, "message" => "Cita actualizada correctamente."];
        }

        return ["success" => false, "message" => "No se pudo actualizar la cita."];
    }

    public function deleteAppointment($appointmentId) {
        require_doctor();
        require_post();
        csrf_require();

        $appointment = $this->appointmentModel->getAppointmentById($appointmentId);

        if (!$appointment || (int) $appointment['doctor_id'] !== current_doctor_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        if ($this->appointmentModel->delete((int) $appointmentId)) {
            return ["success" => true, "message" => "Cita eliminada correctamente."];
        }

        return ["success" => false, "message" => "No se pudo eliminar la cita."];
    }
    public function addPatient() {
        require_doctor();

        if (app_is_post()) {
            csrf_require();
            $_SESSION['message'] = "La creación directa de pacientes requiere un correo y usuario. Usa el registro público.";
            $_SESSION['message_type'] = "error";
            redirect('views/doctor/dashboard.php');
        }

        include __DIR__ . '/../views/doctor/add_patient.php';
    }
    
}
?>
