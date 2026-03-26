-- CRM Database Schema
-- Run: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS crm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crm_db;

CREATE TABLE IF NOT EXISTS clients (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(120) NOT NULL,
    email       VARCHAR(180) NOT NULL UNIQUE,
    phone       VARCHAR(30),
    company     VARCHAR(120),
    status      ENUM('lead','active','inactive') DEFAULT 'lead',
    notes       TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contacts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    client_id   INT NOT NULL,
    type        ENUM('call','email','meeting','note') DEFAULT 'note',
    summary     TEXT NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO clients (name, email, phone, company, status, notes) VALUES
('Ana Torres',     'ana@empresa.mx',    '443-100-1001', 'Empresa MX S.A.',   'active',   'Cliente frecuente, prefiere contacto por email.'),
('Carlos Ruiz',    'carlos@gmail.com',  '443-200-2002', 'Freelance',         'lead',     'Interesado en plan web básico.'),
('Sofía Mendoza',  'sofia@negocio.com', '443-300-3003', 'Negocio Local',     'active',   'Renovación de contrato en agosto.'),
('Luis Pérez',     'lperez@corp.com',   '443-400-4004', 'Corp Digital',      'inactive', 'Proyecto pausado por presupuesto.'),
('Marta Gómez',    'marta@startup.io',  '443-500-5005', 'Startup IO',        'lead',     'Primer contacto en feria de emprendedores.');

INSERT INTO contacts (client_id, type, summary) VALUES
(1, 'email',   'Enviamos cotización por servicio de diseño web.'),
(1, 'meeting', 'Reunión presencial, acordamos inicio de proyecto para el 15.'),
(2, 'call',    'Llamada introductoria, pendiente enviar propuesta.'),
(3, 'email',   'Recordatorio de renovación de contrato enviado.'),
(5, 'note',    'Contacto obtenido en ExpoMicho 2025.');
