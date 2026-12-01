CREATE DATABASE IF NOT EXISTS secoai_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE secoai_db;

-- Tabla de Alumnos
CREATE TABLE IF NOT EXISTS alumnos (
    numero_control VARCHAR(20) PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    carrera VARCHAR(100) NOT NULL,
    estatus ENUM('activo', 'inactivo') DEFAULT 'activo'
);

-- Registros de Acceso de Alumnos
CREATE TABLE IF NOT EXISTS accesos_alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_control VARCHAR(20) NOT NULL,
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (numero_control) REFERENCES alumnos(numero_control) ON DELETE CASCADE
);

-- Registros de Accesos e Tickets para Invitados
CREATE TABLE IF NOT EXISTS accesos_invitados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_ticket VARCHAR(20) UNIQUE NOT NULL,
    nombre_visitante VARCHAR(120) NOT NULL,
    destino VARCHAR(120) NOT NULL,
    motivo VARCHAR(100) NOT NULL,
    descripcion_motivo TEXT NULL,
    fecha_entrada DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_salida DATETIME NULL,
    estatus ENUM('DENTRO', 'FUERA') DEFAULT 'DENTRO'
);

-- Insertar datos de prueba para alumnos
INSERT INTO alumnos (numero_control, nombre, carrera) VALUES
('24240952', 'CRUZ BECERRA CARLOS MARCIAL', 'Ing. en Sistemas Computacionales'),
('24240953', 'GARCÍA MENDOZA ANA SOFÍA', 'Ing. Industrial'),
('24240954', 'RODRÍGUEZ LÓPEZ JUAN PABLO', 'Lic. en Administración'),
('24240955', 'HERNÁNDEZ TORRES VALERIA', 'Ing. Mecatrónica')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);