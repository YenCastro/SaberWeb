-- SaberWeb - Base de datos completa para instalar desde cero

CREATE DATABASE IF NOT EXISTS `saberweb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `saberweb`;
SET NAMES utf8mb4;

/*M!999999\- enable the sandbox mode */ 
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cuentas` (
  `id_cuenta` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(100) NOT NULL,
  `correo` varchar(200) NOT NULL,
  `contrasenia` varchar(200) NOT NULL,
  `rol` enum('Estudiante','Administrador') NOT NULL DEFAULT 'Estudiante',
  PRIMARY KEY (`id_cuenta`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificaciones` (
  `id_notificacion` int(11) NOT NULL AUTO_INCREMENT,
  `id_cuenta` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `mensaje` text NOT NULL,
  `visto` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_notificacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_notificacion`),
  KEY `fk_notificacion_cuenta` (`id_cuenta`),
  CONSTRAINT `fk_notificacion_cuenta` FOREIGN KEY (`id_cuenta`) REFERENCES `cuentas` (`id_cuenta`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `opciones_rta` (
  `id_opcion` int(11) NOT NULL AUTO_INCREMENT,
  `id_pregunta` int(11) NOT NULL,
  `letra` char(1) NOT NULL,
  `texto` text NOT NULL,
  `es_correcta` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_opcion`),
  UNIQUE KEY `uq_pregunta_letra` (`id_pregunta`,`letra`),
  KEY `fk_opcion_pregunta` (`id_pregunta`),
  CONSTRAINT `fk_opcion_pregunta` FOREIGN KEY (`id_pregunta`) REFERENCES `preguntas` (`id_pregunta`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `preguntas` (
  `id_pregunta` int(11) NOT NULL AUTO_INCREMENT,
  `id_simulacro` int(11) NOT NULL,
  `enunciado` text NOT NULL,
  `area` varchar(100) NOT NULL,
  `numero_pregunta` int(11) NOT NULL,
  PRIMARY KEY (`id_pregunta`),
  KEY `fk_pregunta_simulacro` (`id_simulacro`),
  CONSTRAINT `fk_pregunta_simulacro` FOREIGN KEY (`id_simulacro`) REFERENCES `simulacro` (`id_simulacro`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pruebas` (
  `id_prueba` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(200) NOT NULL,
  `tipo` enum('ICFES','UNAL') NOT NULL,
  `anio` year(4) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` enum('Prueba','Publicado') NOT NULL DEFAULT 'Prueba',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_prueba`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reportes` (
  `id_reporte` int(11) NOT NULL AUTO_INCREMENT,
  `id_cuenta` int(11) NOT NULL,
  `id_pregunta` int(11) DEFAULT NULL,
  `tipo` enum('Pregunta','Sugerencia','Error') NOT NULL DEFAULT 'Sugerencia',
  `descripcion` text NOT NULL,
  `estado` enum('Pendiente','Visto','Resuelto') NOT NULL DEFAULT 'Pendiente',
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_reporte`),
  KEY `fk_reporte_cuenta` (`id_cuenta`),
  KEY `id_pregunta` (`id_pregunta`),
  CONSTRAINT `fk_reporte_cuenta` FOREIGN KEY (`id_cuenta`) REFERENCES `cuentas` (`id_cuenta`) ON DELETE CASCADE,
  CONSTRAINT `fk_reporte_pregunta` FOREIGN KEY (`id_pregunta`) REFERENCES `preguntas` (`id_pregunta`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `respuestas_estudiante` (
  `id_respuesta` int(11) NOT NULL AUTO_INCREMENT,
  `id_resultado` int(11) NOT NULL,
  `id_pregunta` int(11) NOT NULL,
  `id_opcion` int(11) NOT NULL,
  `es_correcta` tinyint(1) NOT NULL,
  PRIMARY KEY (`id_respuesta`),
  UNIQUE KEY `uq_resultado_pregunta` (`id_resultado`,`id_pregunta`),
  KEY `fk_respuesta_resultado` (`id_resultado`),
  KEY `fk_respuesta_pregunta` (`id_pregunta`),
  KEY `fk_respuesta_opcion` (`id_opcion`),
  CONSTRAINT `fk_respuesta_opcion` FOREIGN KEY (`id_opcion`) REFERENCES `opciones_rta` (`id_opcion`),
  CONSTRAINT `fk_respuesta_pregunta` FOREIGN KEY (`id_pregunta`) REFERENCES `preguntas` (`id_pregunta`),
  CONSTRAINT `fk_respuesta_resultado` FOREIGN KEY (`id_resultado`) REFERENCES `resultados` (`id_resultado`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `resultados` (
  `id_resultado` int(11) NOT NULL AUTO_INCREMENT,
  `id_cuenta` int(11) NOT NULL,
  `id_simulacro` int(11) NOT NULL,
  `puntaje` int(11) NOT NULL DEFAULT 0,
  `respuestas_correctas` int(11) NOT NULL DEFAULT 0,
  `respuestas_incorrectas` int(11) NOT NULL DEFAULT 0,
  `estado` enum('En curso','Finalizado') NOT NULL DEFAULT 'En curso',
  `fecha_realizacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_fin` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_resultado`),
  KEY `fk_resultado_cuenta` (`id_cuenta`),
  KEY `fk_resultado_simulacro` (`id_simulacro`),
  CONSTRAINT `fk_resultado_cuenta` FOREIGN KEY (`id_cuenta`) REFERENCES `cuentas` (`id_cuenta`) ON DELETE CASCADE,
  CONSTRAINT `fk_resultado_simulacro` FOREIGN KEY (`id_simulacro`) REFERENCES `simulacro` (`id_simulacro`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `simulacro` (
  `id_simulacro` int(11) NOT NULL AUTO_INCREMENT,
  `id_prueba` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `duracion_minutos` int(11) NOT NULL DEFAULT 270,
  PRIMARY KEY (`id_simulacro`),
  KEY `fk_simulacro_prueba` (`id_prueba`),
  CONSTRAINT `fk_simulacro_prueba` FOREIGN KEY (`id_prueba`) REFERENCES `pruebas` (`id_prueba`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;



-- ---------------------------------------------------------------------
-- Datos de demostración
-- ---------------------------------------------------------------------
INSERT INTO `cuentas` (`id_cuenta`, `nombre_completo`, `correo`, `contrasenia`, `rol`) VALUES
(1, 'Administradora SaberWeb', 'admin@saberweb.com', '$2y$10$N02DuKMGiqqhXJ7LX4XIS.81l3rTAZQBi3fTub9RmyhwU13/zdlK6', 'Administrador'),
(2, 'Estudiante de Prueba', 'estudiante@saberweb.com', '$2y$10$vypQuFhERTzV7RLa3dsJc.A4OanpOF3trrVKgRuBgyPiasVyOH.uS', 'Estudiante');

INSERT INTO `pruebas` (`id_prueba`, `titulo`, `tipo`, `anio`, `descripcion`, `estado`) VALUES
(1, 'Simulacro de demostración Saber 11', 'ICFES', 2026, 'Simulacro corto de ejemplo para conocer la plataforma, organizado en 2 sesiones. Las preguntas fueron elaboradas para el proyecto SaberWeb y no son oficiales. Puedes editarlo o eliminarlo desde el panel de administración.', 'Publicado');

INSERT INTO `simulacro` (`id_simulacro`, `id_prueba`, `titulo`, `duracion_minutos`) VALUES
(1, 1, 'Sesión 1', 20),
(2, 1, 'Sesión 2', 15);

INSERT INTO `preguntas` (`id_pregunta`, `id_simulacro`, `enunciado`, `area`, `numero_pregunta`) VALUES
(1, 1, 'Un texto afirma: «La lectura frecuente amplía el vocabulario y mejora la comprensión, pero solo si el lector reflexiona sobre lo que lee».\n\n¿Cuál es la idea central del texto?', 'Lectura Crítica', 1),
(2, 1, 'Un estudiante respondió correctamente 18 de las 24 preguntas de un simulacro. ¿Qué porcentaje de aciertos obtuvo?', 'Matemáticas', 2),
(3, 1, 'En una democracia, ¿qué busca garantizar la separación de los poderes públicos?', 'Sociales y Ciudadanas', 3),
(4, 1, '¿Qué gas toman las plantas del aire para realizar la fotosíntesis?', 'Ciencias Naturales', 4),
(5, 2, 'Si 3x + 5 = 20, ¿cuál es el valor de x?', 'Matemáticas', 1),
(6, 2, 'Entre los estados sólido, líquido y gaseoso, ¿en cuál las partículas de la materia están más separadas entre sí?', 'Ciencias Naturales', 2),
(7, 2, 'Choose the correct option: "She ____ to school every day."', 'Inglés', 3);

INSERT INTO `opciones_rta` (`id_pregunta`, `letra`, `texto`, `es_correcta`) VALUES
(1, 'A', 'Leer mucho garantiza por sí solo una buena comprensión.', 0),
(1, 'B', 'La lectura beneficia más cuando va acompañada de reflexión.', 1),
(1, 'C', 'El vocabulario no depende de la lectura.', 0),
(1, 'D', 'Reflexionar es innecesario si se lee con frecuencia.', 0),
(2, 'A', '65 %', 0),
(2, 'B', '70 %', 0),
(2, 'C', '75 %', 1),
(2, 'D', '80 %', 0),
(3, 'A', 'Que un solo órgano concentre todas las decisiones.', 0),
(3, 'B', 'Que ninguna rama del poder tenga control total sobre las demás.', 1),
(3, 'C', 'Que el poder lo ejerza únicamente el gobierno central.', 0),
(3, 'D', 'Que las leyes no necesiten ser cumplidas.', 0),
(4, 'A', 'Oxígeno', 0),
(4, 'B', 'Nitrógeno', 0),
(4, 'C', 'Dióxido de carbono', 1),
(4, 'D', 'Hidrógeno', 0),
(5, 'A', '3', 0),
(5, 'B', '4', 0),
(5, 'C', '5', 1),
(5, 'D', '6', 0),
(6, 'A', 'Sólido', 0),
(6, 'B', 'Líquido', 0),
(6, 'C', 'Gaseoso', 1),
(6, 'D', 'En los tres están igual de separadas', 0),
(7, 'A', 'go', 0),
(7, 'B', 'goes', 1),
(7, 'C', 'going', 0),
(7, 'D', 'gone', 0);
