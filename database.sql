CREATE DATABASE IF NOT EXISTS elanrose CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE elanrose;

CREATE TABLE IF NOT EXISTS usuarios (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo     VARCHAR(100)    NOT NULL,
    nombre_usuario      VARCHAR(50)     NOT NULL,
    correo              VARCHAR(100)    NOT NULL UNIQUE,
    contrasena          VARCHAR(255)    NOT NULL,
    genero              ENUM('Masculino', 'Femenino', 'Prefiero no decirlo') NOT NULL,
    tipo_documento      ENUM('Cédula de Ciudadanía', 'Tarjeta de Identidad', 'Pasaporte', 'Cédula Extranjera') NOT NULL,
    numero_documento    VARCHAR(20)     NOT NULL UNIQUE,
    telefono            VARCHAR(20)     NOT NULL,
    fecha_nacimiento    DATE            NOT NULL,
    pais                VARCHAR(80)     NOT NULL,
    ciudad              VARCHAR(80)     NOT NULL,
    fecha_registro      DATETIME        DEFAULT CURRENT_TIMESTAMP
);
