-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.15.0.7171
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para AgendaPodologo
CREATE DATABASE IF NOT EXISTS `fnunezbv_AgendaPodologo` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `fnunezbv_AgendaPodologo`;

-- Volcando estructura para tabla AgendaPodologo.mnuconsultas
CREATE TABLE IF NOT EXISTS `mnuconsultas` (
  `Id` int unsigned DEFAULT NULL,
  `Titulo` varchar(25) DEFAULT NULL,
  `descTitulo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla AgendaPodologo.mnuconsultas: ~2 rows (aproximadamente)
DELETE FROM `mnuconsultas`;
INSERT INTO `mnuconsultas` (`Id`, `Titulo`, `descTitulo`) VALUES
	(1, 'Pacientes', 'Lista de Pacientes'),
	(2, 'Turnos', 'Lista de Turnos');

-- Volcando estructura para tabla AgendaPodologo.paciente
CREATE TABLE IF NOT EXISTS `paciente` (
  `IdPaciente` int unsigned NOT NULL AUTO_INCREMENT,
  `IdCelular` varchar(14) DEFAULT NULL,
  `ApelNom` varchar(50) DEFAULT NULL,
  `Domicilio` varchar(50) DEFAULT NULL,
  `Activo` varchar(1) DEFAULT NULL,
  PRIMARY KEY (`IdPaciente`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla AgendaPodologo.paciente: ~6 rows (aproximadamente)
DELETE FROM `paciente`;
INSERT INTO `paciente` (`IdPaciente`, `IdCelular`, `ApelNom`, `Domicilio`, `Activo`) VALUES
	(1, '1150183245', 'Núñez Amarilla Francisco Antonio', 'Atuel 427 2 A', 'S'),
	(2, '1160183245', 'Jose Patalin', 'El refran s/n', 'N'),
	(3, '1145458888', 'Juan callos', 'elcaminar 5566', 'S'),
	(4, '1177503245', 'maria pie plano', 'sendero crispado 4556', 'S'),
	(5, '1188503245', 'Miguel Juanetes', 'La pata dolorida 4545', 'S'),
	(6, '+541188503255A', 'Jose patalin II', 'El refran 22', 'S');

-- Volcando estructura para tabla AgendaPodologo.turnos
CREATE TABLE IF NOT EXISTS `turnos` (
  `IdTurno` int NOT NULL,
  `IdPaciente` int unsigned DEFAULT NULL,
  `Fecha` date DEFAULT NULL,
  `Hora` time DEFAULT NULL,
  `Estado` int unsigned DEFAULT NULL COMMENT '0=Activo,1=cumplido,2=cancelado,3=pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla AgendaPodologo.turnos: ~0 rows (aproximadamente)
DELETE FROM `turnos`;

-- Volcando estructura para tabla AgendaPodologo.users
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT COMMENT 'auto incrementing user_id of each user, unique index',
  `firstname` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `lastname` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT 'user''s name, unique',
  `user_password_hash` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT 'user''s password in salted and hashed format',
  `user_email` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT 'user''s email, unique',
  `date_added` datetime NOT NULL,
  `status` tinyint DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_name` (`user_name`),
  UNIQUE KEY `user_email` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci COMMENT='user data';

-- Volcando datos para la tabla AgendaPodologo.users: ~3 rows (aproximadamente)
DELETE FROM `users`;
INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `user_name`, `user_password_hash`, `user_email`, `date_added`, `status`) VALUES
	(1, 'Francisco Antonio', 'Núñez Amarilla', 'admin', '$2y$10$/lL9U5bD4aAtHSDWWVp26uJkp0ZVeA9VO1cd69KWU9UEAXKx0jb.a', 'fnunezbv@gmail.com', '2016-05-21 15:06:00', 1),
	(2, 'Pancho', 'NuAm', 'Pancho', '$2y$10$J0oEdmJ0J/1vk4UoHgdLFOzfyLTQDuOXLzqkxkoPH5pbG102zuoBe', 'fnunezbv@outlook.es', '2023-09-30 01:42:09', 2),
	(3, 'Fernando', 'Guarino', 'Fernando', '$2y$10$PyO8G7COZ7dKbEBRbcFl2.c2S.87IlqTWYaNbqHo6O/s5gTMWlBz.', 'fernando@gmd.com', '2025-11-20 17:30:29', 2);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
