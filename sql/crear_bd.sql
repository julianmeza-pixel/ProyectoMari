-- Crea la base de datos para el proyecto "All about me"
CREATE DATABASE IF NOT EXISTS allaboutme
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE allaboutme;

-- Tabla que recibe los datos del formulario contacto.html
CREATE TABLE IF NOT EXISTS formulario (
    id_usuarios       INT AUTO_INCREMENT PRIMARY KEY,
    nombre            VARCHAR(150) NOT NULL,
    edad              INT NOT NULL,
    cumpleaños        DATE,
    cuantosanimal     INT,
    nombreanimal      TEXT,
    snack             VARCHAR(150),
    mejoramigo        VARCHAR(150),
    cuantoshermanos   INT,
    cuantashermanas   INT,
    orden_nacimiento  VARCHAR(50),
    nombreshermanos   TEXT,
    color             VARCHAR(7),
    materia           VARCHAR(150),
    lugar             VARCHAR(150),
    aficiones         TEXT,
    enoja             TEXT,
    feliz             TEXT,
    fecha_registro    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
