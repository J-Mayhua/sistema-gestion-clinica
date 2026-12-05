-- HappyDent - Datos ficticios para demo
-- Ejecutar después de database/schema.sql
-- Credenciales demo (no son datos reales):
--   Paciente: paciente_demo / DemoPaciente123!
--   Paciente 2: paciente_demo2 / DemoPaciente123!
--   Doctor: doctor.demo@example.com / DemoDoctor123!

USE clinica;

SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE registrar_citas;
TRUNCATE TABLE tabla_disponibilidad;
TRUNCATE TABLE login_usuario;
TRUNCATE TABLE doctor;

SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO doctor (doctor_id, nombres, apellidos, especialidad, telefono, horario, correo, contrasena) VALUES
(1, 'Ana', 'Demo', 'Odontología General', '900000001', 'Lun-Vie 09:00-18:00', 'doctor.demo@example.com', '$2y$12$D4RJFKa0a1VB88iH0pHcCOQQJMNvCVM5TkVqZNmn/VSD1HWftobNa'),
(2, 'Luis', 'Muestra', 'Ortodoncia', '900000002', 'Lun-Sáb 10:00-17:00', 'ortodoncia.demo@example.com', '$2y$12$D4RJFKa0a1VB88iH0pHcCOQQJMNvCVM5TkVqZNmn/VSD1HWftobNa');

INSERT INTO login_usuario (usuario_id, nombre_completo, correo_electronico, usuario, contrasena) VALUES
(1, 'Paciente Demo', 'paciente.demo@example.com', 'paciente_demo', '$2y$12$zS7ILOvSfxG6NopBt3chie8TyV4j3oY9rt3UlruAOrJap4WVAnYFi'),
(2, 'Paciente Ejemplo', 'paciente2.demo@example.com', 'paciente_demo2', '$2y$12$zS7ILOvSfxG6NopBt3chie8TyV4j3oY9rt3UlruAOrJap4WVAnYFi');

INSERT INTO tabla_disponibilidad (disponibilidad_id, doctor_id, fecha, hora_inicio, hora_fin, estado) VALUES
(1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', '10:00:00', 'ocupado'),
(2, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', '11:00:00', 'libre'),
(3, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:00:00', '10:00:00', 'libre'),
(4, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '11:00:00', '12:00:00', 'libre'),
(5, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '15:00:00', '16:00:00', 'libre'),
(6, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '10:00:00', '11:00:00', 'libre');

INSERT INTO registrar_citas
(cita_id, dni, fecha_nacimiento, sexo, direccion, telefono, especialidad, usuario_id, doctor_id, disponibilidad_id, insertar_nombre, estado)
VALUES
(1, '70000001', '1990-01-15', 'F', 'Av. Ejemplo 100', '911000001', 'Odontología General', 1, 1, 1, 'Paciente Demo', 'Confirmada');
