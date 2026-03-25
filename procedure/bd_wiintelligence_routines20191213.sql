-- MySQL dump 10.13  Distrib 5.7.17, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: bd_wiintelligence
-- ------------------------------------------------------
-- Server version	5.7.24

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping routines for database 'bd_wiintelligence'
--
/*!50003 DROP PROCEDURE IF EXISTS `usp_actualizar_Auditoria` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_actualizar_Auditoria`(param_Id int,param_totpuntos_obtenidos int,param_puntosMax_a_obtener int,param_porcentaje_obtenido decimal(18,2))
BEGIN
update tb_indicador5s_cabecera set
totpuntos_obtenidos=param_totpuntos_obtenidos,
puntosMax_a_obtener=param_puntosMax_a_obtener,
porcentaje_obtenido=param_porcentaje_obtenido,
Id_estado=2
where id=param_Id;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `usp_cargar_puntos_y_Na_obtenidos` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_cargar_puntos_y_Na_obtenidos`(param1 int)
BEGIN
select 
sum(case when column1=-1 then 0 else column1 end) as puntosObtenidoColumn1,
sum(case when column1=-1 then 1 else 0 end) as cantidadNAColumn1,
sum(case when column2=-1 then 0 else column2 end) as puntosObtenidoColumn2,
sum(case when column2=-1 then 1 else 0 end) as cantidadNAColumn2,
sum(case when column3=-1 then 0 else column3 end) as puntosObtenidoColumn3,
sum(case when column3=-1 then 1 else 0 end) as cantidadNAColumn3,
sum(case when column4=-1 then 0 else column4 end) as puntosObtenidoColumn4,
sum(case when column4=-1 then 1 else 0 end) as cantidadNAColumn4,
sum(case when column5=-1 then 0 else column5 end) as puntosObtenidoColumn5,
sum(case when column5=-1 then 1 else 0 end) as cantidadNAColumn5,
sum(case when column6=-1 then 0 else column6 end) as puntosObtenidoColumn6,
sum(case when column6=-1 then 1 else 0 end) as cantidadNAColumn6,
sum(case when column7=-1 then 0 else column7 end) as puntosObtenidoColumn7,
sum(case when column7=-1 then 1 else 0 end) as cantidadNAColumn7,
sum(case when column8=-1 then 0 else column8 end) as puntosObtenidoColumn8,
sum(case when column8=-1 then 1 else 0 end) as cantidadNAColumn8,
sum(case when column9=-1 then 0 else column9 end) as puntosObtenidoColumn9,
sum(case when column9=-1 then 1 else 0 end) as cantidadNAColumn9,
sum(case when column10=-1 then 0 else column10 end) as puntosObtenidoColumn10,
sum(case when column10=-1 then 1 else 0 end) as cantidadNAColumn10,
sum(case when column11=-1 then 0 else column11 end) as puntosObtenidoColumn11,
sum(case when column11=-1 then 1 else 0 end) as cantidadNAColumn11,
sum(case when column12=-1 then 0 else column12 end) as puntosObtenidoColumn12,
sum(case when column12=-1 then 1 else 0 end) as cantidadNAColumn12,
sum(case when column13=-1 then 0 else column13 end) as puntosObtenidoColumn13,
sum(case when column13=-1 then 1 else 0 end) as cantidadNAColumn13,
sum(case when column14=-1 then 0 else column14 end) as puntosObtenidoColumn14,
sum(case when column14=-1 then 1 else 0 end) as cantidadNAColumn14
from (
SELECT 
SUM(case when c.nombre='Cumple con Registro Apoyo Visual' then a.In_respuesta end) AS  'column1',
SUM(case when c.nombre='Estado de Mamparas' then a.In_respuesta end) AS  'column2',
SUM(case when c.nombre='Estado de Escritorios / mesas' then a.In_respuesta end) AS  'column3',
SUM(case when c.nombre='Estado de Tapizado / Alfombrado' then a.In_respuesta end) AS  'column4',
SUM(case when c.nombre='Estado de Sillas' then a.In_respuesta end) AS  'column5',
SUM(case when c.nombre='Estado / Funcionamiento de los equipos tecnológicos' then a.In_respuesta end) AS  'column6',
SUM(case when c.nombre='Estado / Funcionamiento de las Instalaciones eléctricas, conectividad' then a.In_respuesta end) AS  'column7',
SUM(case when c.nombre='Estado / Funcionamiento de los servicios higiénicos' then a.In_respuesta end) AS  'column8',
SUM(case when c.nombre='Estado de Paredes / Viniles' then a.In_respuesta end) AS  'column9',
SUM(case when c.nombre='Estado de los Locker' then a.In_respuesta end) AS  'column10',
SUM(case when c.nombre='Limpieza adecuada' then a.In_respuesta end) AS  'column11',
SUM(case when c.nombre='Temperatura / Iluminación adecuada' then a.In_respuesta end) AS  'column12',
SUM(case when c.nombre='Herramientas de comunicación corporativa (Cuadros, murales, MDY TV)' then a.In_respuesta end) AS  'column13',
SUM(case when c.nombre='Otros' then a.In_respuesta end) AS  'column14'
FROM tb_indicador5s_detalle a INNER JOIN tb_categorias b
ON a.Id_categoria=b.id INNER JOIN tb_preguntas c
ON a.Id_pregunta=c.id
WHERE a.Id_cabIndicador=param1
GROUP BY b.nombre,b.id
) as a;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `usp_eliminar_auditoria` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_eliminar_auditoria`(param_in int)
BEGIN
update tb_indicador5s_cabecera
set Id_estado=0
where  id=param_in;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `usp_listar_resultado_auditoria` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_listar_resultado_auditoria`(param1 int)
BEGIN
select 
nombre,
(column1) as 'column1',
(case when column2=-1 then 'NA' else column2 end) as 'column2',
(case when column3=-1 then 'NA' else column3 end) as 'column3',
(case when column4=-1 then 'NA' else column4 end) as 'column4',
(case when column5=-1 then 'NA' else column5  end) as 'column5',
(case when column6=-1 then 'NA' else column6 end) as 'column6',
(case when column7=-1 then 'NA' else column7 end) as 'column7',
(case when column8=-1 then 'NA' else column8 end) as 'column8',
(case when column9=-1 then 'NA' else column9 end) as 'column9',
(case when column10=-1 then 'NA' else column10 end) as 'column10',
(case when column11=-1 then 'NA' else column11 end) as 'column11',
(case when column12=-1 then 'NA' else column12 end) as 'column12',
(case when column13=-1 then 'NA' else column13 end) as 'column13',
(case when column14=-1 then 'NA' else column14 end) as 'column14'
from (
SELECT 
a.Id_categoria,
b.nombre,
SUM(case when c.nombre='Cumple con Registro Apoyo Visual' then a.In_respuesta end) AS  'column1',
SUM(case when c.nombre='Estado de Mamparas' then a.In_respuesta end) AS  'column2',
SUM(case when c.nombre='Estado de Escritorios / mesas' then a.In_respuesta end) AS  'column3',
SUM(case when c.nombre='Estado de Tapizado / Alfombrado' then a.In_respuesta end) AS  'column4',
SUM(case when c.nombre='Estado de Sillas' then a.In_respuesta end) AS  'column5',
SUM(case when c.nombre='Estado / Funcionamiento de los equipos tecnológicos' then a.In_respuesta end) AS  'column6',
SUM(case when c.nombre='Estado / Funcionamiento de las Instalaciones eléctricas, conectividad' then a.In_respuesta end) AS  'column7',
SUM(case when c.nombre='Estado / Funcionamiento de los servicios higiénicos' then a.In_respuesta end) AS  'column8',
SUM(case when c.nombre='Estado de Paredes / Viniles' then a.In_respuesta end) AS  'column9',
SUM(case when c.nombre='Estado de los Locker' then a.In_respuesta end) AS  'column10',
SUM(case when c.nombre='Limpieza adecuada' then a.In_respuesta end) AS  'column11',
SUM(case when c.nombre='Temperatura / Iluminación adecuada' then a.In_respuesta end) AS  'column12',
SUM(case when c.nombre='Herramientas de comunicación corporativa (Cuadros, murales, MDY TV)' then a.In_respuesta end) AS  'column13',
SUM(case when c.nombre='Otros' then a.In_respuesta end) AS  'column14'
FROM tb_indicador5s_detalle a INNER JOIN tb_categorias b
ON a.Id_categoria=b.id INNER JOIN tb_preguntas c
ON a.Id_pregunta=c.id
WHERE a.Id_cabIndicador=param1
GROUP BY b.nombre,b.id,a.Id_categoria
) as a
order by Id_categoria;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `usp_listar_resultado_finales` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_listar_resultado_finales`(param1 int)
BEGIN
select 
sum(case when column1=-1 then 0 else column1 end) as maxColumn1,
sum(case when column2=-1 then 0 else column2 end) as maxColumn2,
sum(case when column3=-1 then 0 else column3 end) as maxColumn3,
sum(case when column4=-1 then 0 else column4 end) as maxColumn4,
sum(case when column5=-1 then 0 else column5 end) as maxColumn5,
sum(case when column6=-1 then 0 else column6 end) as maxColumn6,
sum(case when column7=-1 then 0 else column7 end) as maxColumn7,
sum(case when column8=-1 then 0 else column8 end) as maxColumn8,
sum(case when column9=-1 then 0 else column9 end) as maxColumn9,
sum(case when column10=-1 then 0 else column10 end) as maxColumn10,
sum(case when column11=-1 then 0 else column11 end) as maxColumn11,
sum(case when column12=-1 then 0 else column12 end) as maxColumn12,
sum(case when column13=-1 then 0 else column13 end) as maxColumn13,
sum(case when column14=-1 then 0 else column14 end) as maxColumn14
from (
SELECT 
SUM(case when c.nombre='Cumple con Registro Apoyo Visual' then a.In_respuesta end) AS  'column1',
SUM(case when c.nombre='Estado de Mamparas' then a.In_respuesta end) AS  'column2',
SUM(case when c.nombre='Estado de Escritorios / mesas' then a.In_respuesta end) AS  'column3',
SUM(case when c.nombre='Estado de Tapizado / Alfombrado' then a.In_respuesta end) AS  'column4',
SUM(case when c.nombre='Estado de Sillas' then a.In_respuesta end) AS  'column5',
SUM(case when c.nombre='Estado / Funcionamiento de los equipos tecnológicos' then a.In_respuesta end) AS  'column6',
SUM(case when c.nombre='Estado / Funcionamiento de las Instalaciones eléctricas, conectividad' then a.In_respuesta end) AS  'column7',
SUM(case when c.nombre='Estado / Funcionamiento de los servicios higiénicos' then a.In_respuesta end) AS  'column8',
SUM(case when c.nombre='Estado de Paredes / Viniles' then a.In_respuesta end) AS  'column9',
SUM(case when c.nombre='Estado de los Locker' then a.In_respuesta end) AS  'column10',
SUM(case when c.nombre='Limpieza adecuada' then a.In_respuesta end) AS  'column11',
SUM(case when c.nombre='Temperatura / Iluminación adecuada' then a.In_respuesta end) AS  'column12',
SUM(case when c.nombre='Herramientas de comunicación corporativa (Cuadros, murales, MDY TV)' then a.In_respuesta end) AS  'column13',
SUM(case when c.nombre='Otros' then a.In_respuesta end) AS  'column14'
FROM tb_indicador5s_detalle a INNER JOIN tb_categorias b
ON a.Id_categoria=b.id INNER JOIN tb_preguntas c
ON a.Id_pregunta=c.id
WHERE a.Id_cabIndicador=param1
GROUP BY b.nombre,b.id
) as a;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `usp_listar_resultado_finales_NA` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_listar_resultado_finales_NA`(param1 int)
BEGIN
select 
sum(case when column1=-1 then 1 else 0 end) as maxColumn1,
sum(case when column2=-1 then 1 else 0 end) as maxColumn2,
sum(case when column3=-1 then 1 else 0 end) as maxColumn3,
sum(case when column4=-1 then 1 else 0 end) as maxColumn4,
sum(case when column5=-1 then 1 else 0  end) as maxColumn5,
sum(case when column6=-1 then 1 else 0 end) as maxColumn6,
sum(case when column7=-1 then 1 else 0 end) as maxColumn7,
sum(case when column8=-1 then 1 else 0 end) as maxColumn8,
sum(case when column9=-1 then 1 else 0 end) as maxColumn9,
sum(case when column10=-1 then 1 else 0 end) as maxColumn10,
sum(case when column11=-1 then 1 else 0 end) as maxColumn11,
sum(case when column12=-1 then 1 else 0 end) as maxColumn12,
sum(case when column13=-1 then 1 else 0 end) as maxColumn13,
sum(case when column14=-1 then 1 else 0 end) as maxColumn14
from (
SELECT 
SUM(case when c.nombre='Cumple con Registro Apoyo Visual' then a.In_respuesta end) AS  'column1',
SUM(case when c.nombre='Estado de Mamparas' then a.In_respuesta end) AS  'column2',
SUM(case when c.nombre='Estado de Escritorios / mesas' then a.In_respuesta end) AS  'column3',
SUM(case when c.nombre='Estado de Tapizado / Alfombrado' then a.In_respuesta end) AS  'column4',
SUM(case when c.nombre='Estado de Sillas' then a.In_respuesta end) AS  'column5',
SUM(case when c.nombre='Estado / Funcionamiento de los equipos tecnológicos' then a.In_respuesta end) AS  'column6',
SUM(case when c.nombre='Estado / Funcionamiento de las Instalaciones eléctricas, conectividad' then a.In_respuesta end) AS  'column7',
SUM(case when c.nombre='Estado / Funcionamiento de los servicios higiénicos' then a.In_respuesta end) AS  'column8',
SUM(case when c.nombre='Estado de Paredes / Viniles' then a.In_respuesta end) AS  'column9',
SUM(case when c.nombre='Estado de los Locker' then a.In_respuesta end) AS  'column10',
SUM(case when c.nombre='Limpieza adecuada' then a.In_respuesta end) AS  'column11',
SUM(case when c.nombre='Temperatura / Iluminación adecuada' then a.In_respuesta end) AS  'column12',
SUM(case when c.nombre='Herramientas de comunicación corporativa (Cuadros, murales, MDY TV)' then a.In_respuesta end) AS  'column13',
SUM(case when c.nombre='Otros' then a.In_respuesta end) AS  'column14'
FROM tb_indicador5s_detalle a INNER JOIN tb_categorias b
ON a.Id_categoria=b.id INNER JOIN tb_preguntas c
ON a.Id_pregunta=c.id
WHERE a.Id_cabIndicador=param1
GROUP BY b.nombre,b.id
) as a;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `usp_obtener_valores_finales` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8 */ ;
/*!50003 SET character_set_results = utf8 */ ;
/*!50003 SET collation_connection  = utf8_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `usp_obtener_valores_finales`(param1 int)
BEGIN
select total_obtenido,pts_mx_a_obtener from
(
select 
(puntosObtenidoColumn2+puntosObtenidoColumn3+puntosObtenidoColumn4+puntosObtenidoColumn5
+puntosObtenidoColumn6+puntosObtenidoColumn7+puntosObtenidoColumn8+puntosObtenidoColumn9+puntosObtenidoColumn10
+puntosObtenidoColumn11+puntosObtenidoColumn12+puntosObtenidoColumn13+puntosObtenidoColumn14) as total_obtenido,
((20-cantidadNAColumn2)+
(20-cantidadNAColumn3)+
(20-cantidadNAColumn4)+
(20-cantidadNAColumn5)+
(20-cantidadNAColumn6)+
(20-cantidadNAColumn7)+
(20-cantidadNAColumn8)+
(20-cantidadNAColumn9)+
(20-cantidadNAColumn10)+
(20-cantidadNAColumn11)+
(20-cantidadNAColumn12)+
(20-cantidadNAColumn13)+
(20-cantidadNAColumn14)) as pts_mx_a_obtener
from (
select 
sum(case when column1=-1 then 0 else column1 end) as puntosObtenidoColumn1,
sum(case when column2=-1 then 0 else column2 end) as puntosObtenidoColumn2,
sum(case when column3=-1 then 0 else column3 end) as puntosObtenidoColumn3,
sum(case when column4=-1 then 0 else column4 end) as puntosObtenidoColumn4,
sum(case when column5=-1 then 0 else column5 end) as puntosObtenidoColumn5,
sum(case when column6=-1 then 0 else column6 end) as puntosObtenidoColumn6,
sum(case when column7=-1 then 0 else column7 end) as puntosObtenidoColumn7,
sum(case when column8=-1 then 0 else column8 end) as puntosObtenidoColumn8,
sum(case when column9=-1 then 0 else column9 end) as puntosObtenidoColumn9,
sum(case when column10=-1 then 0 else column10 end) as puntosObtenidoColumn10,
sum(case when column11=-1 then 0 else column11 end) as puntosObtenidoColumn11,
sum(case when column12=-1 then 0 else column12 end) as puntosObtenidoColumn12,
sum(case when column13=-1 then 0 else column13 end) as puntosObtenidoColumn13,
sum(case when column14=-1 then 0 else column14 end) as puntosObtenidoColumn14,

sum(case when column2=-1 then 1 else 0 end) as cantidadNAColumn2,
sum(case when column3=-1 then 1 else 0 end) as cantidadNAColumn3,
sum(case when column4=-1 then 1 else 0 end) as cantidadNAColumn4,
sum(case when column5=-1 then 1 else 0 end) as cantidadNAColumn5,
sum(case when column6=-1 then 1 else 0 end) as cantidadNAColumn6,
sum(case when column7=-1 then 1 else 0 end) as cantidadNAColumn7,
sum(case when column8=-1 then 1 else 0 end) as cantidadNAColumn8,
sum(case when column9=-1 then 1 else 0 end) as cantidadNAColumn9,
sum(case when column10=-1 then 1 else 0 end) as cantidadNAColumn10,
sum(case when column11=-1 then 1 else 0 end) as cantidadNAColumn11,
sum(case when column12=-1 then 1 else 0 end) as cantidadNAColumn12,
sum(case when column13=-1 then 1 else 0 end) as cantidadNAColumn13,
sum(case when column14=-1 then 1 else 0 end) as cantidadNAColumn14
from (
SELECT 
SUM(case when c.nombre='Cumple con Registro Apoyo Visual' then a.In_respuesta end) AS  'column1',
SUM(case when c.nombre='Estado de Mamparas' then a.In_respuesta end) AS  'column2',
SUM(case when c.nombre='Estado de Escritorios / mesas' then a.In_respuesta end) AS  'column3',
SUM(case when c.nombre='Estado de Tapizado / Alfombrado' then a.In_respuesta end) AS  'column4',
SUM(case when c.nombre='Estado de Sillas' then a.In_respuesta end) AS  'column5',
SUM(case when c.nombre='Estado / Funcionamiento de los equipos tecnológicos' then a.In_respuesta end) AS  'column6',
SUM(case when c.nombre='Estado / Funcionamiento de las Instalaciones eléctricas, conectividad' then a.In_respuesta end) AS  'column7',
SUM(case when c.nombre='Estado / Funcionamiento de los servicios higiénicos' then a.In_respuesta end) AS  'column8',
SUM(case when c.nombre='Estado de Paredes / Viniles' then a.In_respuesta end) AS  'column9',
SUM(case when c.nombre='Estado de los Locker' then a.In_respuesta end) AS  'column10',
SUM(case when c.nombre='Limpieza adecuada' then a.In_respuesta end) AS  'column11',
SUM(case when c.nombre='Temperatura / Iluminación adecuada' then a.In_respuesta end) AS  'column12',
SUM(case when c.nombre='Herramientas de comunicación corporativa (Cuadros, murales, MDY TV)' then a.In_respuesta end) AS  'column13',
SUM(case when c.nombre='Otros' then a.In_respuesta end) AS  'column14'
FROM tb_indicador5s_detalle a INNER JOIN tb_categorias b
ON a.Id_categoria=b.id INNER JOIN tb_preguntas c
ON a.Id_pregunta=c.id
WHERE a.Id_cabIndicador=param1
GROUP BY b.nombre,b.id
) as r
) as o
) as j;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2019-12-13 17:52:52
