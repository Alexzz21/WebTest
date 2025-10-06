DROP DATABASE clinica;

-- Base de datos: clinica
CREATE DATABASE IF NOT EXISTS clinica CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE clinica;

-- Tabla: pacientes
CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(150) NOT NULL,
    edad INT NOT NULL,
    direccion TEXT NOT NULL,
    telefono VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono_familiar VARCHAR(50) NOT NULL,
    ips VARCHAR(100) NOT NULL,
    alergias ENUM('si', 'no') NOT NULL,
    diabetes ENUM('si', 'no') NOT NULL,
    presion_arterial ENUM('normal', 'alta', 'baja') NOT NULL,
    otros_antecedentes TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
