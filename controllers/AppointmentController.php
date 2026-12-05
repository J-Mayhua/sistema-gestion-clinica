<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../models/Appointment.php';

class AppointmentController {
    public function createAppointment() {
        require_patient();
        require_post();
        csrf_require();

        $appointment = new Appointment();
        $appointment->dni = htmlspecialchars(strip_tags($_POST['dni'] ?? ''));
        $appointment->fecha_nacimiento = htmlspecialchars(strip_tags($_POST['fecha_nacimiento'] ?? ''));
        $appointment->sexo = htmlspecialchars(strip_tags($_POST['sexo'] ?? ''));
        $appointment->direccion = htmlspecialchars(strip_tags($_POST['direccion'] ?? ''));
        $appointment->telefono = htmlspecialchars(strip_tags($_POST['telefono'] ?? ''));
        $appointment->especialidad = htmlspecialchars(strip_tags($_POST['especialidad'] ?? ''));
        $appointment->usuario_id = current_patient_id();
        $appointment->doctor_id = (int) ($_POST['doctor_id'] ?? 0);
        $appointment->insertar_nombre = $_SESSION['usuario_nombre'] ?? '';

        if ($appointment->create()) {
            json_response(["message" => "Cita creada correctamente."]);
        }

        json_response(["message" => "No se pudo crear la cita."], 422);
    }

    public function getAppointments() {
        require_doctor();

        $appointment = new Appointment();
        return $appointment->getDoctorAppointments(current_doctor_id());
    }

    public function getDoctorAppointments($doctorId = null) {
        require_doctor();

        $doctorId = $doctorId === null ? current_doctor_id() : (int) $doctorId;

        if ($doctorId !== current_doctor_id()) {
            http_response_code(403);
            exit('Acceso denegado.');
        }

        $appointment = new Appointment();
        return $appointment->getDoctorAppointments($doctorId);
    }
}
