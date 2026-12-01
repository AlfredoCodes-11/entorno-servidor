CREATE DATABASE IF NOT EXISTS refugio
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_general_ci ;

USE refugio ;

DROP TABLE IF EXISTS solicitud ;
DROP TABLE IF EXISTS adoptante ;
DROP TABLE IF EXISTS animal ;

CREATE TABLE animal (
	id int NOT NULL AUTO_INCREMENT,
	nombre varchar(50) NOT NULL,
	especie varchar(30) NOT NULL,
	raza varchar(50) DEFAULT NULL,
	edad int NOT NULL,
	fecha_ingreso date NOT NULL,
	estado enum('Disponible', 'En acogida', 'Adoptado') NOT NULL DEFAULT 'Disponible',
	PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ;

CREATE TABLE adoptante (
	id int NOT NULL AUTO_INCREMENT,
	nombre varchar(50) NOT NULL,
	apellidos varchar(100) NOT NULL,
	telefono varchar(15) NOT NULL,
	email varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE KEY adoptante_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ;

CREATE TABLE solicitud (
	id int NOT NULL AUTO_INCREMENT,
	animal_id int NOT NULL,
	adoptante_id int NOT NULL,
	fecha date NOT NULL,
	estado enum('Pendiente', 'Aceptada', 'Rechazada') NOT NULL DEFAULT 'Pendiente',
	PRIMARY KEY (id),
	CONSTRAINT fk_solicitud_animal FOREIGN KEY (animal_id) REFERENCES animal (id),
	CONSTRAINT fk_solicitud_adoptante FOREIGN KEY (adoptante_id) REFERENCES adoptante (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ;

INSERT INTO animal (nombre, especie, raza, edad, fecha_ingreso, estado) VALUES
	('Luna', 'Perro', 'Labrador', 3, '2026-03-12', 'Adoptado'),
	('Simba', 'Gato', 'Europeo común', 2, '2026-04-05', 'Disponible'),
	('Rocky', 'Perro', 'Pastor alemán', 6, '2026-01-20', 'En acogida'),
	('Nala', 'Gato', 'Siamés', 1, '2026-06-18', 'Disponible'),
	('Toby', 'Perro', 'Beagle', 4, '2026-02-28', 'Adoptado'),
	('Coco', 'Conejo', 'Belier', 2, '2026-07-03', 'Disponible'),
	('Max', 'Perro', 'Mestizo', 8, '2025-11-15', 'En acogida'),
	('Mía', 'Gato', 'Persa', 5, '2026-05-22', 'Disponible'),
	('Bruno', 'Perro', 'Bulldog francés', 3, '2026-08-09', 'Disponible'),
	('Kiwi', 'Ave', 'Periquito', 1, '2026-09-14', 'Adoptado'),
	('Lola', 'Perro', 'Galgo', 7, '2026-10-01', 'Disponible'),
	('Pelusa', 'Gato', 'Angora', 4, '2026-10-20', 'En acogida') ;

INSERT INTO adoptante (nombre, apellidos, telefono, email) VALUES
	('Lucía', 'García Martín', '600111222', 'lucia.garcia@example.com'),
	('Javier', 'López Ruiz', '600222333', 'javier.lopez@example.com'),
	('Marta', 'Sánchez Pérez', '600333444', 'marta.sanchez@example.com'),
	('Daniel', 'Fernández Gómez', '600444555', 'daniel.fernandez@example.com'),
	('Elena', 'Romero Díaz', '600555666', 'elena.romero@example.com'),
	('Pablo', 'Navarro Torres', '600666777', 'pablo.navarro@example.com') ;

INSERT INTO solicitud (animal_id, adoptante_id, fecha, estado) VALUES
	(1, 1, '2026-04-02', 'Aceptada'),
	(1, 3, '2026-04-05', 'Rechazada'),
	(5, 2, '2026-03-20', 'Aceptada'),
	(10, 4, '2026-10-02', 'Aceptada'),
	(2, 5, '2026-11-10', 'Pendiente'),
	(4, 1, '2026-11-12', 'Pendiente'),
	(9, 6, '2026-11-15', 'Pendiente'),
	(3, 2, '2026-09-01', 'Rechazada'),
	(8, 3, '2026-11-20', 'Pendiente'),
	(11, 4, '2026-11-25', 'Pendiente') ;