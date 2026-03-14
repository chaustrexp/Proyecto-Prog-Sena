-- migracion_autenticacion.sql
USE `progsena`;

-- 0. Eliminar la Foreign Key y la columna que depende de usuarios
ALTER TABLE `asignacion` DROP FOREIGN KEY `fk_asignacion_usuario`;
ALTER TABLE `asignacion` DROP COLUMN `instructor_id`;

-- 1. Eliminar la tabla `usuarios`
DROP TABLE IF EXISTS `usuarios`;

-- 2. Modificar `centro_formacion` para autenticación (Administradores)
ALTER TABLE `centro_formacion`
ADD COLUMN `correo` VARCHAR(100) NULL UNIQUE,
ADD COLUMN `password` VARCHAR(255) NULL,
ADD COLUMN `estado` VARCHAR(20) NOT NULL DEFAULT 'Activo',
ADD COLUMN `ultimo_acceso` DATETIME NULL;

-- 3. Modificar `coordinacion` para autenticación (Coordinadores)
ALTER TABLE `coordinacion`
ADD COLUMN `correo` VARCHAR(100) NULL UNIQUE,
ADD COLUMN `password` VARCHAR(255) NULL,
ADD COLUMN `estado` VARCHAR(20) NOT NULL DEFAULT 'Activo',
ADD COLUMN `ultimo_acceso` DATETIME NULL;

-- 4. Modificar `instructor` para autenticación (Instructores)
ALTER TABLE `instructor`
ADD COLUMN `password` VARCHAR(255) NULL,
ADD COLUMN `estado` VARCHAR(20) NOT NULL DEFAULT 'Activo',
ADD COLUMN `ultimo_acceso` DATETIME NULL;

-- 5. Llenar datos de prueba para acceder al sistema

-- Insertar Centro de Formación (Admin) de prueba si no existe
INSERT INTO `centro_formacion` (`cent_nombre`, `correo`, `password`, `estado`) 
VALUES ('Dirección General', 'admin@sena.edu.co', '$2y$10$aq5tzhF7AnWwPdDMRsUYEuVPmFre1rOG7vt2kefFbUasEO50cPBEm', 'Activo')
ON DUPLICATE KEY UPDATE `correo` = 'admin@sena.edu.co', `password` = '$2y$10$aq5tzhF7AnWwPdDMRsUYEuVPmFre1rOG7vt2kefFbUasEO50cPBEm';

-- Insertar Coordinador de prueba si no existe (asumiendo centro 1)
INSERT INTO `coordinacion` (`coord_nombre`, `centro_formacion_cent_id`, `correo`, `password`, `estado`)
VALUES ('Coordinación Académica', 1, 'coord@sena.edu.co', '$2y$10$aq5tzhF7AnWwPdDMRsUYEuVPmFre1rOG7vt2kefFbUasEO50cPBEm', 'Activo')
ON DUPLICATE KEY UPDATE `correo` = 'coord@sena.edu.co', `password` = '$2y$10$aq5tzhF7AnWwPdDMRsUYEuVPmFre1rOG7vt2kefFbUasEO50cPBEm';

-- Insertar Instructor de prueba si no existe (asumiendo centro 1)
INSERT INTO `instructor` (`inst_nombres`, `inst_apellidos`, `inst_correo`, `centro_formacion_cent_id`, `password`, `estado`)
VALUES ('Instructor', 'Prueba', 'instru@sena.edu.co', 1, '$2y$10$aq5tzhF7AnWwPdDMRsUYEuVPmFre1rOG7vt2kefFbUasEO50cPBEm', 'Activo')
ON DUPLICATE KEY UPDATE `inst_correo` = 'instru@sena.edu.co', `password` = '$2y$10$aq5tzhF7AnWwPdDMRsUYEuVPmFre1rOG7vt2kefFbUasEO50cPBEm';
