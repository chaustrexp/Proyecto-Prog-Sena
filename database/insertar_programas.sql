-- Script para insertar nuevos programas de formación
USE `progsena`;

-- 1. Asegurar que existan los títulos necesarios
INSERT IGNORE INTO `titulo_programa` (`titpro_nombre`) VALUES ('Técnico'), ('Tecnólogo');

-- 2. Obtener los IDs de los títulos
SET @tecnico_id = (SELECT titpro_id FROM titulo_programa WHERE titpro_nombre = 'Técnico' LIMIT 1);
SET @tecnologo_id = (SELECT titpro_id FROM titulo_programa WHERE titpro_nombre = 'Tecnólogo' LIMIT 1);

-- 3. Insertar los programas
INSERT INTO `programa` (`prog_denominacion`, `titulo_programa_titpro_id`, `prog_tipo`) VALUES
('Análisis y Desarrollo de Software', @tecnologo_id, 'Tecnólogo'),
('Gestión de Redes de Datos', @tecnologo_id, 'Tecnólogo'),
('Implementación y Gestión de Bases de Datos', @tecnico_id, 'Técnico'),
('Animación Digital', @tecnologo_id, 'Tecnólogo'),
('Desarrollo Multimedia y Web', @tecnologo_id, 'Tecnólogo'),
('Desarrollo de Medios Gráficos Visuales', @tecnologo_id, 'Tecnólogo'),
('Marketing Digital', @tecnologo_id, 'Tecnólogo');

SELECT 'Programas insertados exitosamente' as resultado;
