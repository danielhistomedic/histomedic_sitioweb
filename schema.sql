-- Esquema de base de datos para HistoMedic
-- Engine: MyISAM
-- Base de datos: histomedic

USE histomedic;

CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    empresa VARCHAR(150) NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    camas INT NOT NULL,
    mensaje TEXT NOT NULL,
    tipo_solicitud VARCHAR(50) DEFAULT 'contacto',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
