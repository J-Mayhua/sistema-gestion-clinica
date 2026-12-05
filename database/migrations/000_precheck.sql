-- Precheck previo a los UNIQUE de 001_schema_hardening.sql
-- Ejecutar en la base real y revisar que todos los contadores sean 0.
-- No modifica datos.

USE clinica;

SELECT 'login_usuario.usuario duplicado' AS revision, COUNT(*) AS total
FROM (
    SELECT usuario
    FROM login_usuario
    GROUP BY usuario
    HAVING COUNT(*) > 1
) duplicados;

SELECT 'login_usuario.correo_electronico duplicado' AS revision, COUNT(*) AS total
FROM (
    SELECT correo_electronico
    FROM login_usuario
    GROUP BY correo_electronico
    HAVING COUNT(*) > 1
) duplicados;

SELECT 'doctor.correo duplicado' AS revision, COUNT(*) AS total
FROM (
    SELECT correo
    FROM doctor
    GROUP BY correo
    HAVING COUNT(*) > 1
) duplicados;

SELECT 'tabla_disponibilidad doctor+fecha+hora duplicado' AS revision, COUNT(*) AS total
FROM (
    SELECT doctor_id, fecha, hora_inicio
    FROM tabla_disponibilidad
    GROUP BY doctor_id, fecha, hora_inicio
    HAVING COUNT(*) > 1
) duplicados;

SELECT 'registrar_citas.disponibilidad_id duplicado' AS revision, COUNT(*) AS total
FROM (
    SELECT disponibilidad_id
    FROM registrar_citas
    WHERE disponibilidad_id IS NOT NULL
    GROUP BY disponibilidad_id
    HAVING COUNT(*) > 1
) duplicados;

SELECT 'disponibilidad con hora inválida' AS revision, COUNT(*) AS total
FROM tabla_disponibilidad
WHERE hora_inicio >= hora_fin
   OR hora_inicio = '00:00:00'
   OR hora_fin = '00:00:00';

SET @has_login_doctor := (
    SELECT COUNT(*)
    FROM information_schema.TABLES
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'login_doctor'
);
SET @sql := IF(
    @has_login_doctor = 1,
    'SELECT ''filas en login_doctor'' AS revision, COUNT(*) AS total FROM login_doctor',
    'SELECT ''login_doctor no existe'' AS revision, 0 AS total'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
