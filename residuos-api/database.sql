-- Base de datos del proyecto de residuos
CREATE DATABASE IF NOT EXISTS residuos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE residuos_db;

CREATE TABLE IF NOT EXISTS usuario (
  id_usuario   INT AUTO_INCREMENT PRIMARY KEY,
  nombre       VARCHAR(100) NOT NULL,
  correo       VARCHAR(120) NOT NULL UNIQUE,
  contrasena   VARCHAR(255) NOT NULL,              -- hash de password_hash()
  tipo_usuario VARCHAR(20)  NOT NULL DEFAULT 'usuario',  -- 'admin' o 'usuario'
  api_token    VARCHAR(64)  NULL                   -- hash SHA-256 del token de la API
);

CREATE TABLE IF NOT EXISTS categoria (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nombre       VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS residuo (
  id_residuo        INT AUTO_INCREMENT PRIMARY KEY,
  nombre            VARCHAR(100) NOT NULL,
  descripcion       TEXT NULL,
  cantidad          DECIMAL(10,2) NOT NULL DEFAULT 0,
  unidad_medida     VARCHAR(20) NOT NULL DEFAULT 'kg',
  ubicacion         VARCHAR(150) NULL,
  estado            VARCHAR(20) NOT NULL DEFAULT 'disponible',  -- disponible, solicitado, recogido
  fecha_publicacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_categoria      INT NULL,
  id_usuario        INT NOT NULL,
  FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria),
  FOREIGN KEY (id_usuario)   REFERENCES usuario(id_usuario)
);

CREATE TABLE IF NOT EXISTS solicitud (
  id_solicitud      INT AUTO_INCREMENT PRIMARY KEY,
  fecha_solicitud   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_recoleccion DATE NULL,
  ubicacion         VARCHAR(150) NULL,
  estado            VARCHAR(20) NOT NULL DEFAULT 'pendiente',  -- pendiente, aprobada, rechazada, completada
  id_usuario        INT NOT NULL,
  id_residuo        INT NOT NULL,
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
  FOREIGN KEY (id_residuo) REFERENCES residuo(id_residuo)
);

INSERT IGNORE INTO categoria (nombre) VALUES ('Plástico'), ('Vidrio'), ('Papel y cartón'), ('Metal'), ('Orgánico'), ('Electrónico');

-- Si YA tienes tablas creadas, usa en su lugar estos ALTER (ajusta nombres a los tuyos):
-- ALTER TABLE usuario ADD COLUMN api_token VARCHAR(64) NULL;
-- ALTER TABLE usuario MODIFY contrasena VARCHAR(255) NOT NULL;
