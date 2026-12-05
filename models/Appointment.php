<?php
require_once __DIR__ . '/../config/conexion.php';

class Appointment {
    private $conn;
    private $table = 'registrar_citas';

    public $cita_id;
    public $dni;
    public $fecha_nacimiento;
    public $sexo;
    public $direccion;
    public $telefono;
    public $especialidad;
    public $usuario_id;
    public $doctor_id;
    public $disponibilidad_id;
    public $insertar_nombre;
    public $estado;

    public static function estadosValidos(): array
    {
        return ['Pendiente', 'Confirmada', 'Cancelada', 'Completada'];
    }

    public static function transicionesPermitidas(string $estado): array
    {
        switch ($estado) {
            case 'Pendiente':
                return ['Confirmada', 'Cancelada'];
            case 'Confirmada':
                return ['Completada', 'Cancelada'];
            default:
                return [];
        }
    }

    public static function transicionValida(string $desde, string $hacia): bool
    {
        return in_array($hacia, self::transicionesPermitidas($desde), true);
    }

    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->conectar();
    }

    public function bookSlot(int $disponibilidadId, array $datos): array
    {
        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "SELECT d.*, doc.especialidad
                 FROM tabla_disponibilidad d
                 INNER JOIN doctor doc ON doc.doctor_id = d.doctor_id
                 WHERE d.disponibilidad_id = ?
                 FOR UPDATE"
            );
            $stmt->execute([$disponibilidadId]);
            $horario = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$horario) {
                $this->conn->rollBack();
                return ['ok' => false, 'message' => 'El horario seleccionado no existe.'];
            }

            if ($horario['estado'] !== 'libre') {
                $this->conn->rollBack();
                return ['ok' => false, 'message' => 'El horario ya no está disponible.'];
            }

            if ($horario['fecha'] < date('Y-m-d')) {
                $this->conn->rollBack();
                return ['ok' => false, 'message' => 'No se puede reservar una fecha pasada.'];
            }

            if ($horario['hora_inicio'] === '00:00:00'
                || $horario['hora_fin'] === '00:00:00'
                || $horario['hora_inicio'] >= $horario['hora_fin']) {
                $this->conn->rollBack();
                return ['ok' => false, 'message' => 'El rango horario no es válido.'];
            }

            $query = "INSERT INTO " . $this->table . "
                      (dni, fecha_nacimiento, sexo, direccion, telefono, especialidad,
                       usuario_id, doctor_id, disponibilidad_id, insertar_nombre, estado)
                      VALUES
                      (:dni, :fecha_nacimiento, :sexo, :direccion, :telefono, :especialidad,
                       :usuario_id, :doctor_id, :disponibilidad_id, :insertar_nombre, 'Pendiente')";
            $insert = $this->conn->prepare($query);
            $insert->bindValue(':dni', $datos['dni']);
            $insert->bindValue(':fecha_nacimiento', $datos['fecha_nacimiento']);
            $insert->bindValue(':sexo', $datos['sexo']);
            $insert->bindValue(':direccion', $datos['direccion']);
            $insert->bindValue(':telefono', $datos['telefono']);
            $insert->bindValue(':especialidad', $horario['especialidad']);
            $insert->bindValue(':usuario_id', (int) $datos['usuario_id'], PDO::PARAM_INT);
            $insert->bindValue(':doctor_id', (int) $horario['doctor_id'], PDO::PARAM_INT);
            $insert->bindValue(':disponibilidad_id', $disponibilidadId, PDO::PARAM_INT);
            $insert->bindValue(':insertar_nombre', $datos['insertar_nombre']);
            $insert->execute();

            $update = $this->conn->prepare(
                "UPDATE tabla_disponibilidad
                 SET estado = 'ocupado'
                 WHERE disponibilidad_id = ? AND estado = 'libre'"
            );
            $update->execute([$disponibilidadId]);

            if ($update->rowCount() !== 1) {
                throw new RuntimeException('El horario fue reservado por otra persona.');
            }

            $this->conn->commit();

            return ['ok' => true, 'cita_id' => (int) $this->conn->lastInsertId()];
        } catch (Throwable $ex) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Error al reservar cita: ' . $ex->getMessage());
            return ['ok' => false, 'message' => 'No se pudo reservar la cita. Inténtalo de nuevo.'];
        }
    }

    // Crea una nueva cita (sin horario asociado)
    public function create() {
        $query = "INSERT INTO " . $this->table . " (dni, fecha_nacimiento, sexo, direccion, telefono, especialidad, usuario_id, doctor_id, disponibilidad_id, insertar_nombre, estado) 
                  VALUES (:dni, :fecha_nacimiento, :sexo, :direccion, :telefono, :especialidad, :usuario_id, :doctor_id, :disponibilidad_id, :insertar_nombre, 'Pendiente')";
        $stmt = $this->conn->prepare($query);

        // Sanitización de entradas
        $this->dni = htmlspecialchars(strip_tags($this->dni));
        $this->fecha_nacimiento = htmlspecialchars(strip_tags($this->fecha_nacimiento));
        $this->sexo = htmlspecialchars(strip_tags($this->sexo));
        $this->direccion = htmlspecialchars(strip_tags($this->direccion));
        $this->telefono = htmlspecialchars(strip_tags($this->telefono));
        $this->especialidad = htmlspecialchars(strip_tags($this->especialidad));
        $this->usuario_id = htmlspecialchars(strip_tags($this->usuario_id));
        $this->doctor_id = htmlspecialchars(strip_tags($this->doctor_id));
        $this->disponibilidad_id = $this->disponibilidad_id !== null && $this->disponibilidad_id !== ''
            ? (int) $this->disponibilidad_id
            : null;
        $this->insertar_nombre = htmlspecialchars(strip_tags($this->insertar_nombre));

        // Asignación de parámetros
        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":fecha_nacimiento", $this->fecha_nacimiento);
        $stmt->bindParam(":sexo", $this->sexo);
        $stmt->bindParam(":direccion", $this->direccion);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":especialidad", $this->especialidad);
        $stmt->bindParam(":usuario_id", $this->usuario_id);
        $stmt->bindParam(":doctor_id", $this->doctor_id);
        if ($this->disponibilidad_id === null) {
            $stmt->bindValue(':disponibilidad_id', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':disponibilidad_id', $this->disponibilidad_id, PDO::PARAM_INT);
        }
        $stmt->bindParam(":insertar_nombre", $this->insertar_nombre);

        if ($stmt->execute()) {
            return true;
        }
        error_log("Error de base de datos: " . $stmt->error);
        return false;
    }

    // Lee las citas de un paciente
    public function getPatientAppointments($usuario_id) {
        $query = "SELECT a.*, u.nombre_completo AS nombre_paciente,
                         CONCAT(d.nombres, ' ', d.apellidos) AS nombre_doctor,
                         DATE(a.fecha_creacion) AS fecha_solicitud
                  FROM " . $this->table . " a
                  JOIN login_usuario u ON a.usuario_id = u.usuario_id
                  JOIN doctor d ON a.doctor_id = d.doctor_id
                  WHERE a.usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":usuario_id", $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function getDoctorAppointments($doctor_id) {
        $query = "SELECT a.*, u.nombre_completo AS nombre_paciente,
                         CONCAT(d.nombres, ' ', d.apellidos) AS nombre_doctor
                  FROM " . $this->table . " a
                  JOIN login_usuario u ON a.usuario_id = u.usuario_id
                  JOIN doctor d ON a.doctor_id = d.doctor_id
                  WHERE a.doctor_id = :doctor_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($cita_id) {
        try {
            $this->conn->beginTransaction();

            $select = $this->conn->prepare(
                "SELECT disponibilidad_id FROM " . $this->table . " WHERE cita_id = ? FOR UPDATE"
            );
            $select->execute([(int) $cita_id]);
            $cita = $select->fetch(PDO::FETCH_ASSOC);

            if (!$cita) {
                $this->conn->rollBack();
                return false;
            }

            $delete = $this->conn->prepare("DELETE FROM " . $this->table . " WHERE cita_id = ?");
            $delete->execute([(int) $cita_id]);

            if (!empty($cita['disponibilidad_id'])) {
                $liberar = $this->conn->prepare(
                    "UPDATE tabla_disponibilidad SET estado = 'libre' WHERE disponibilidad_id = ?"
                );
                $liberar->execute([(int) $cita['disponibilidad_id']]);
            }

            $this->conn->commit();
            return true;
        } catch (Throwable $ex) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Error al eliminar cita: ' . $ex->getMessage());
            return false;
        }
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET dni = :dni, fecha_nacimiento = :fecha_nacimiento, sexo = :sexo, 
                      direccion = :direccion, telefono = :telefono, especialidad = :especialidad, 
                      doctor_id = :doctor_id, insertar_nombre = :insertar_nombre, estado = :estado
                  WHERE cita_id = :cita_id";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":dni", $this->dni);
        $stmt->bindParam(":fecha_nacimiento", $this->fecha_nacimiento);
        $stmt->bindParam(":sexo", $this->sexo);
        $stmt->bindParam(":direccion", $this->direccion);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":especialidad", $this->especialidad);
        $stmt->bindParam(":doctor_id", $this->doctor_id);
        $stmt->bindParam(":insertar_nombre", $this->insertar_nombre);
        $stmt->bindParam(":estado", $this->estado); // Nuevo parámetro
        $stmt->bindParam(":cita_id", $this->cita_id);
        
        return $stmt->execute();
    }
    
    public function getAppointmentById($cita_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE cita_id = :cita_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cita_id", $cita_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPatientAppointmentsByIdd($usuario_id) {
        $query = "SELECT a.*, DATE(a.fecha_creacion) AS fecha_solicitud,
                         d.fecha AS cita_fecha, d.hora_inicio, d.hora_fin,
                         CONCAT(doc.nombres, ' ', doc.apellidos) AS nombre_doctor
                  FROM " . $this->table . " a
                  LEFT JOIN tabla_disponibilidad d ON a.disponibilidad_id = d.disponibilidad_id
                  LEFT JOIN doctor doc ON a.doctor_id = doc.doctor_id
                  WHERE a.usuario_id = :usuario_id
                  ORDER BY a.fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":usuario_id", $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAppointmentByIddd($appointmentId) {
        $query = "SELECT *, DATE(fecha_creacion) as fecha_solicitud 
                  FROM " . $this->table . " 
                  WHERE cita_id = :cita_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":cita_id", $appointmentId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cancelAppointment($appointmentId) {
        return $this->updateStatus((int) $appointmentId, 'Cancelada');
    }

    public function updateStatus($cita_id, $nuevo_estado) {
        try {
            $this->conn->beginTransaction();

            $select = $this->conn->prepare(
                "SELECT * FROM " . $this->table . " WHERE cita_id = ? FOR UPDATE"
            );
            $select->execute([(int) $cita_id]);
            $actual = $select->fetch(PDO::FETCH_ASSOC);

            if (!$actual || !self::transicionValida($actual['estado'], (string) $nuevo_estado)) {
                $this->conn->rollBack();
                return false;
            }

            $query = "UPDATE " . $this->table . " SET estado = :estado WHERE cita_id = :cita_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':estado', $nuevo_estado);
            $stmt->bindValue(':cita_id', (int) $cita_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($nuevo_estado === 'Cancelada' && !empty($actual['disponibilidad_id'])) {
                $liberar = $this->conn->prepare(
                    "UPDATE tabla_disponibilidad SET estado = 'libre' WHERE disponibilidad_id = ?"
                );
                $liberar->execute([(int) $actual['disponibilidad_id']]);
            }

            $this->conn->commit();
            return true;
        } catch (Throwable $ex) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log('Error al actualizar estado de cita: ' . $ex->getMessage());
            return false;
        }
    }
}
?>
