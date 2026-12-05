-- HappyDent - Estructura de base de datos demo
-- Compatible con MySQL 8.x / MariaDB 10.x
-- ADVERTENCIA: este script elimina y recrea las tablas de la base `clinica`.

CREATE DATABASE IF NOT EXISTS clinica
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE clinica;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS registrar_citas;
DROP TABLE IF EXISTS tabla_disponibilidad;
DROP TABLE IF EXISTS login_usuario;
DROP TABLE IF EXISTS login_doctor;
DROP TABLE IF EXISTS doctor;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE doctor (
    doctor_id INT NOT NULL AUTO_INCREMENT,
    nombres VARCHAR(255) NOT NULL,
    apellidos VARCHAR(255) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    horario VARCHAR(255) NOT NULL,
    correo VARCHAR(255) NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    PRIMARY KEY (doctor_id),
    UNIQUE KEY uq_doctor_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_usuario (
    usuario_id INT NOT NULL AUTO_INCREMENT,
    nombre_completo VARCHAR(255) NOT NULL,
    correo_electronico VARCHAR(255) NOT NULL,
    usuario VARCHAR(50) NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    PRIMARY KEY (usuario_id),
    UNIQUE KEY uq_usuario_correo (correo_electronico),
    UNIQUE KEY uq_usuario_nombre (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tabla_disponibilidad (
    disponibilidad_id INT NOT NULL AUTO_INCREMENT,
    doctor_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    estado ENUM('libre','ocupado','cita') NOT NULL DEFAULT 'libre',
    PRIMARY KEY (disponibilidad_id),
    UNIQUE KEY uq_disponibilidad_doctor_fecha_hora (doctor_id, fecha, hora_inicio),
    KEY idx_disponibilidad_doctor_fecha (doctor_id, fecha),
    CONSTRAINT fk_disponibilidad_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctor (doctor_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT chk_disponibilidad_horas CHECK (hora_fin > hora_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE registrar_citas (
    cita_id INT NOT NULL AUTO_INCREMENT,
    dni VARCHAR(20) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    sexo ENUM('M','F') NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    especialidad VARCHAR(100) NOT NULL,
    usuario_id INT NOT NULL,
    doctor_id INT NOT NULL,
    disponibilidad_id INT NULL,
    insertar_nombre VARCHAR(255) NOT NULL,
    fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Pendiente','Confirmada','Cancelada','Completada') NOT NULL DEFAULT 'Pendiente',
    PRIMARY KEY (cita_id),
    KEY idx_citas_disponibilidad (disponibilidad_id),
    KEY idx_citas_usuario (usuario_id),
    KEY idx_citas_doctor (doctor_id),
    KEY idx_citas_estado (estado),
    CONSTRAINT fk_citas_usuario
        FOREIGN KEY (usuario_id) REFERENCES login_usuario (usuario_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_citas_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctor (doctor_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_citas_disponibilidad
        FOREIGN KEY (disponibilidad_id) REFERENCES tabla_disponibilidad (disponibilidad_id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
