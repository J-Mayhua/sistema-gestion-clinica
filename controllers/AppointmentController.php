<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../models/Appointment.php';

class AppointmentController {
    public function createAppointment() {
        require_patient();
        require_post();
        csrf_require();

        $appointment = new Appointment();
        $resultado = $appointment->bookSlot((int) ($_POST['disponibilidad_id'] ?? 0), [
            'dni' => htmlspecialchars(strip_tags($_POST['dni'] ?? '')),
            'fecha_nacimiento' => htmlspecialchars(strip_tags($_POST['fecha_nacimiento'] ?? '')),
            'sexo' => htmlspecialchars(strip_tags($_POST['sexo'] ?? '')),
            'direccion' => htmlspecialchars(strip_tags($_POST['direccion'] ?? '')),
            'telefono' => htmlspecialchars(strip_tags($_POST['telefono'] ?? '')),
            'usuario_id' => current_patient_id(),
            'insertar_nombre' => htmlspecialchars(strip_tags($_SESSION['usuario_nombre'] ?? '')),
        ]);

        if (!empty($resultado['ok'])) {
            json_response(["message" => "Cita creada correctamente.", "cita_id" => $resultado['cita_id']]);
        }

        json_response(["message" => $resultado['message'] ?? "No se pudo crear la cita."], 422);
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
