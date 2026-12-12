-- ==========================================================
-- MediCitas - Fase 3: base de datos
-- Importar desde phpMyAdmin (XAMPP) o con:
--   mysql -u root < database/medicitas.sql
--
-- Atención: importar este archivo de nuevo borra los datos
-- anteriores de las tablas y vuelve a crear los de ejemplo.
-- ==========================================================

CREATE DATABASE IF NOT EXISTS medicitas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE medicitas;

-- Los textos del archivo están en UTF-8 (tildes y eñes)
SET NAMES utf8mb4;

DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS usuarios;

-- ----------------------------------------------------------
-- Tabla 1: usuarios del personal administrativo
-- La contraseña se guarda cifrada con password_hash() de PHP.
-- ----------------------------------------------------------
CREATE TABLE usuarios (
  id         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nombre     VARCHAR(100)  NOT NULL,
  usuario    VARCHAR(50)   NOT NULL,
  clave      VARCHAR(255)  NOT NULL,
  creado_en  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_usuarios_usuario (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Tabla 2: citas (entidad principal del proyecto)
-- ----------------------------------------------------------
CREATE TABLE citas (
  id              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  nombre          VARCHAR(50)   NOT NULL,
  apellido        VARCHAR(50)   NOT NULL,
  correo          VARCHAR(254)  NOT NULL,
  telefono        VARCHAR(20)   NOT NULL,
  documento       VARCHAR(20)   NULL,
  nacimiento      DATE          NULL,
  especialidad    VARCHAR(30)   NOT NULL,
  especialista    VARCHAR(40)   NULL,
  fecha           DATE          NOT NULL,
  horario         VARCHAR(11)   NULL,
  motivo          VARCHAR(250)  NULL,
  estado          ENUM('pendiente', 'confirmada', 'cancelada') NOT NULL DEFAULT 'pendiente',
  creada_en       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada_en  TIMESTAMP     NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_citas_fecha (fecha),
  KEY idx_citas_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Usuario de prueba (solo para la demostración)
--   Usuario:    admin
--   Contraseña: MediCitas2026
-- ----------------------------------------------------------
INSERT INTO usuarios (nombre, usuario, clave) VALUES
  ('Administración MediCitas', 'admin', '$2y$10$Z5vNZwvfXkwiLFdr23er4OapulN.wR7xt9EAkH5/0gorfjDlteS4K');

-- ----------------------------------------------------------
-- Citas de ejemplo (datos ficticios)
-- ----------------------------------------------------------
INSERT INTO citas
  (nombre, apellido, correo, telefono, documento, nacimiento, especialidad, especialista, fecha, horario, motivo, estado)
VALUES
  ('Ana', 'Martínez', 'ana.martinez@ejemplo.com', '(809) 555-0101', NULL, '1988-04-12',
   'cardiologia', 'dr-carlos-mendez', '2027-01-18', '08:00-10:00',
   'Chequeo de rutina por presión alta.', 'confirmada'),
  ('Luis', 'Peña', 'luis.pena@ejemplo.com', '(829) 555-0202', NULL, NULL,
   'pediatria', 'dra-laura-rodriguez', '2027-01-20', '10:00-12:00',
   'Control de vacunas de mi hijo de 4 años.', 'pendiente'),
  ('Carmen', 'Reyes', 'carmen.reyes@ejemplo.com', '(849) 555-0303', NULL, '1975-09-30',
   'dermatologia', 'sin-preferencia', '2027-01-22', '13:00-15:00',
   'Revisión de una mancha en la piel.', 'pendiente'),
  ('José', 'Almonte', 'jose.almonte@ejemplo.com', '(809) 555-0404', NULL, NULL,
   'medicina-general', 'dr-jorge-santos', '2027-01-25', '15:00-17:00',
   'Malestar general desde hace una semana.', 'cancelada');
