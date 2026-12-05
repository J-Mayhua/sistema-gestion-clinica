-- Migración 002: eliminar la tabla redundante login_doctor
-- Ejecutar SOLO después de confirmar que login_doctor está vacía:
--   SELECT COUNT(*) FROM login_doctor;
-- El login de doctores usa la tabla `doctor`.

USE clinica;

DROP TABLE IF EXISTS login_doctor;

SELECT 'Migración 002 aplicada' AS resultado;
