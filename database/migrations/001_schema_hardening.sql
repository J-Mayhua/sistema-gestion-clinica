-- Migración 001: endurecimiento de esquema
-- Requisito: ejecutar antes 000_precheck.sql y confirmar que no hay duplicados.
-- No ejecutar contra Aiven sin revisar el resultado del precheck.

USE clinica;

-- 1) Añadir registrar_citas.disponibilidad_id si no existe
SET @col_exists := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar_citas'
      AND COLUMN_NAME = 'disponibilidad_id'
);
SET @sql := IF(
    @col_exists = 0,
    'ALTER TABLE registrar_citas ADD COLUMN disponibilidad_id INT NULL AFTER doctor_id',
    'SELECT ''disponibilidad_id ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2) Añadir FK cita -> disponibilidad si no existe
SET @fk_exists := (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar_citas'
      AND CONSTRAINT_NAME = 'fk_citas_disponibilidad'
);
SET @sql := IF(
    @fk_exists = 0,
    'ALTER TABLE registrar_citas ADD CONSTRAINT fk_citas_disponibilidad FOREIGN KEY (disponibilidad_id) REFERENCES tabla_disponibilidad (disponibilidad_id) ON UPDATE CASCADE ON DELETE SET NULL',
    'SELECT ''fk_citas_disponibilidad ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 3) UNIQUE en login_usuario.usuario
SET @idx_exists := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'login_usuario'
      AND INDEX_NAME = 'uq_usuario_nombre'
);
SET @sql := IF(
    @idx_exists = 0,
    'ALTER TABLE login_usuario ADD UNIQUE KEY uq_usuario_nombre (usuario)',
    'SELECT ''uq_usuario_nombre ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 4) UNIQUE en tabla_disponibilidad (doctor_id, fecha, hora_inicio)
SET @idx_exists := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'tabla_disponibilidad'
      AND INDEX_NAME = 'uq_disponibilidad_doctor_fecha_hora'
);
SET @sql := IF(
    @idx_exists = 0,
    'ALTER TABLE tabla_disponibilidad ADD UNIQUE KEY uq_disponibilidad_doctor_fecha_hora (doctor_id, fecha, hora_inicio)',
    'SELECT ''uq_disponibilidad_doctor_fecha_hora ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 5) Índice de búsqueda cita -> disponibilidad (no UNIQUE: una cita cancelada
--    conserva el histórico del horario y el horario puede reutilizarse)
SET @idx_exists := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar_citas'
      AND INDEX_NAME = 'idx_citas_disponibilidad'
);
SET @sql := IF(
    @idx_exists = 0,
    'ALTER TABLE registrar_citas ADD KEY idx_citas_disponibilidad (disponibilidad_id)',
    'SELECT ''idx_citas_disponibilidad ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 6) Índices de consulta frecuentes (si no existen)
SET @idx_exists := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar_citas'
      AND INDEX_NAME = 'idx_citas_usuario'
);
SET @sql := IF(
    @idx_exists = 0,
    'ALTER TABLE registrar_citas ADD KEY idx_citas_usuario (usuario_id)',
    'SELECT ''idx_citas_usuario ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @idx_exists := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar_citas'
      AND INDEX_NAME = 'idx_citas_doctor'
);
SET @sql := IF(
    @idx_exists = 0,
    'ALTER TABLE registrar_citas ADD KEY idx_citas_doctor (doctor_id)',
    'SELECT ''idx_citas_doctor ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @idx_exists := (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'registrar_citas'
      AND INDEX_NAME = 'idx_citas_estado'
);
SET @sql := IF(
    @idx_exists = 0,
    'ALTER TABLE registrar_citas ADD KEY idx_citas_estado (estado)',
    'SELECT ''idx_citas_estado ya existe'' AS info'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT 'Migración 001 aplicada' AS resultado;
