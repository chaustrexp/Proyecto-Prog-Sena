-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-05-2026 a las 03:50:10
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `progsena`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ambiente`
--
-- Error leyendo la estructura de la tabla progsena.ambiente: #1932 - Table &#039;progsena.ambiente&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.ambiente: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`ambiente`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignacion`
--
-- Error leyendo la estructura de la tabla progsena.asignacion: #1932 - Table &#039;progsena.asignacion&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.asignacion: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`asignacion`&#039; en la linea 1

--
-- Disparadores `asignacion`
--
DELIMITER $$
CREATE TRIGGER `before_asignacion_insert_check` BEFORE INSERT ON `asignacion` FOR EACH ROW BEGIN
    DECLARE v_horas INT;
    
    
    
    SELECT comp_horas INTO v_horas 
    FROM competencia 
    WHERE comp_id = NEW.competencia_comp_id;
    
    
    IF v_horas > 180 THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Error: La competencia seleccionada supera el l??mite de 180 horas permitidas para una asignaci??n individual.';
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_asignacion_delete` BEFORE DELETE ON `asignacion` FOR EACH ROW BEGIN
    INSERT INTO AUDITORIA_ASIGNACION (
        ASIGNACION_ASIG_ID, 
        audit_accion, 
        datos_anteriores
    ) VALUES (
        OLD.asig_id, 
        'DELETE', 
        JSON_OBJECT(
            'instructor_inst_id', OLD.instructor_inst_id,
            'ficha_fich_id', OLD.ficha_fich_id,
            'ambiente_amb_id', OLD.ambiente_amb_id,
            'competencia_comp_id', OLD.competencia_comp_id,
            'fecha_ini', OLD.asig_fecha_ini,
            'fecha_fin', OLD.asig_fecha_fin
        )
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_asignacion_insert` AFTER INSERT ON `asignacion` FOR EACH ROW BEGIN
    INSERT INTO AUDITORIA_ASIGNACION (
        ASIGNACION_ASIG_ID, 
        audit_accion, 
        datos_nuevos
    ) VALUES (
        NEW.asig_id, 
        'INSERT', 
        JSON_OBJECT(
            'instructor_inst_id', NEW.instructor_inst_id,
            'ficha_fich_id', NEW.ficha_fich_id,
            'ambiente_amb_id', NEW.ambiente_amb_id,
            'competencia_comp_id', NEW.competencia_comp_id,
            'fecha_ini', NEW.asig_fecha_ini,
            'fecha_fin', NEW.asig_fecha_fin
        )
    );
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_asignacion_update` BEFORE UPDATE ON `asignacion` FOR EACH ROW BEGIN
    INSERT INTO AUDITORIA_ASIGNACION (
        ASIGNACION_ASIG_ID, 
        audit_accion, 
        datos_anteriores, 
        datos_nuevos
    ) VALUES (
        OLD.asig_id, 
        'UPDATE', 
        JSON_OBJECT(
            'instructor_inst_id', OLD.instructor_inst_id,
            'ficha_fich_id', OLD.ficha_fich_id,
            'ambiente_amb_id', OLD.ambiente_amb_id,
            'competencia_comp_id', OLD.competencia_comp_id,
            'fecha_ini', OLD.asig_fecha_ini,
            'fecha_fin', OLD.asig_fecha_fin
        ),
        JSON_OBJECT(
            'instructor_inst_id', NEW.instructor_inst_id,
            'ficha_fich_id', NEW.ficha_fich_id,
            'ambiente_amb_id', NEW.ambiente_amb_id,
            'competencia_comp_id', NEW.competencia_comp_id,
            'fecha_ini', NEW.asig_fecha_ini,
            'fecha_fin', NEW.asig_fecha_fin
        )
    );
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `auditoria_asignacion`
--
-- Error leyendo la estructura de la tabla progsena.auditoria_asignacion: #1932 - Table &#039;progsena.auditoria_asignacion&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.auditoria_asignacion: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`auditoria_asignacion`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `centro_formacion`
--
-- Error leyendo la estructura de la tabla progsena.centro_formacion: #1932 - Table &#039;progsena.centro_formacion&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.centro_formacion: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`centro_formacion`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `competencia`
--
-- Error leyendo la estructura de la tabla progsena.competencia: #1932 - Table &#039;progsena.competencia&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.competencia: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`competencia`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compet_programa`
--
-- Error leyendo la estructura de la tabla progsena.compet_programa: #1932 - Table &#039;progsena.compet_programa&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.compet_programa: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`compet_programa`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `coordinacion`
--
-- Error leyendo la estructura de la tabla progsena.coordinacion: #1932 - Table &#039;progsena.coordinacion&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.coordinacion: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`coordinacion`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detallexasignacion`
--
-- Error leyendo la estructura de la tabla progsena.detallexasignacion: #1932 - Table &#039;progsena.detallexasignacion&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.detallexasignacion: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`detallexasignacion`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ficha`
--
-- Error leyendo la estructura de la tabla progsena.ficha: #1932 - Table &#039;progsena.ficha&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.ficha: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`ficha`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instructor`
--
-- Error leyendo la estructura de la tabla progsena.instructor: #1932 - Table &#039;progsena.instructor&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.instructor: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`instructor`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `instru_competencia`
--
-- Error leyendo la estructura de la tabla progsena.instru_competencia: #1932 - Table &#039;progsena.instru_competencia&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.instru_competencia: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`instru_competencia`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `programa`
--
-- Error leyendo la estructura de la tabla progsena.programa: #1932 - Table &#039;progsena.programa&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.programa: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`programa`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sede`
--
-- Error leyendo la estructura de la tabla progsena.sede: #1932 - Table &#039;progsena.sede&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.sede: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`sede`&#039; en la linea 1

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `titulo_programa`
--
-- Error leyendo la estructura de la tabla progsena.titulo_programa: #1932 - Table &#039;progsena.titulo_programa&#039; doesn&#039;t exist in engine
-- Error leyendo datos de la tabla progsena.titulo_programa: #1064 - Algo está equivocado en su sintax cerca &#039;FROM `progsena`.`titulo_programa`&#039; en la linea 1
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
