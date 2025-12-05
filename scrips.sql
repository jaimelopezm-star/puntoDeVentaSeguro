-- MySQL dump 10.13  Distrib 8.0.32, for Win64 (x86_64)
--
-- Host: framelova.info    Database: lionent_ssebastiandb
-- ------------------------------------------------------
-- Server version	5.6.41-84.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cat_causas_reduccion_inventario`
--

DROP TABLE IF EXISTS `cat_causas_reduccion_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_causas_reduccion_inventario` (
  `idcausasReduccionInventario` int(11) NOT NULL AUTO_INCREMENT,
  `causa` varchar(45) COLLATE utf8mb4_bin DEFAULT NULL,
  `fechaCreacion` date DEFAULT NULL,
  `activo` int(11) DEFAULT '1',
  `idMoviminto` int(11) DEFAULT NULL,
  `movimiento` varchar(50) COLLATE utf8mb4_bin DEFAULT NULL,
  PRIMARY KEY (`idcausasReduccionInventario`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_causas_reduccion_inventario`
--

LOCK TABLES `cat_causas_reduccion_inventario` WRITE;
/*!40000 ALTER TABLE `cat_causas_reduccion_inventario` DISABLE KEYS */;
INSERT INTO `cat_causas_reduccion_inventario` VALUES (1,'Ajuste de Inventario','2023-03-08',1,1,'Inventario de Producción'),(2,'Error de Captura','2023-03-08',1,1,'Inventario de Producción'),(3,'Merma','2023-03-08',1,1,'Inventario de Producción'),(4,'Embarque','2023-03-08',1,NULL,NULL),(5,'Agotado','2023-06-08',1,2,'Motivo faltantes'),(7,'Daño durante el transporte','2023-06-08',1,2,'Motivo faltantes'),(8,'Error de empaquetado','2023-06-08',1,2,'Motivo faltantes'),(9,'Error de captura','2023-06-08',1,3,'Inventario Consumo'),(10,'Ajuste de Inventario','2023-06-08',1,3,'Inventario Consumo'),(11,'Perdida de en el inventario','2023-06-08',1,3,'Inventario Consumo'),(12,'Cancelacion','2023-06-08',1,2,'Motivo faltantes'),(13,'Entrega proxima','2023-06-23',1,2,'Motivo faltantes');
/*!40000 ALTER TABLE `cat_causas_reduccion_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_clientes`
--

DROP TABLE IF EXISTS `cat_clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombreComercial` varchar(150) DEFAULT NULL,
  `razon_social` varchar(150) DEFAULT NULL,
  `codigo_postal` varchar(45) DEFAULT NULL,
  `rfc` varchar(45) DEFAULT NULL,
  `id_persona` int(11) DEFAULT NULL,
  `noProveedor` varchar(45) DEFAULT NULL,
  `calle` varchar(150) DEFAULT NULL,
  `colonia` varchar(150) DEFAULT NULL,
  `municipio` varchar(150) DEFAULT NULL,
  `estadoId` int(11) DEFAULT NULL,
  `regimenId` int(11) DEFAULT NULL,
  `destino` varchar(450) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_clientes`
--

LOCK TABLES `cat_clientes` WRITE;
/*!40000 ALTER TABLE `cat_clientes` DISABLE KEYS */;
INSERT INTO `cat_clientes` VALUES (1,'ARCELORMITTAL','ARCELORMITTAL MEXICO','60950','AME941028N57',2,'IN0138','','','',1,1,NULL),(2,'HAMEX','HAMEX','54730','HAM770628VB1',2,'2330',NULL,NULL,NULL,NULL,NULL,NULL),(3,'GERDAU CORSA','GERDAU CORSA S.A.P.I. DE C.V.','43990','GCO071005242',2,'101061871',NULL,NULL,NULL,NULL,NULL,NULL),(4,'MINERA TIAMAT','MINERA TIAMAT','42344','MTI181018V9A',2,'KN279',NULL,NULL,NULL,NULL,NULL,NULL),(5,'TERNIUM','TERNIUM MEXICO S.A. DE C.V.','66450','TME840710TR4',2,'171422',NULL,NULL,NULL,NULL,NULL,NULL),(6,'ACEROS SAN LUIS','ACEROS SAN LUIS, S.A. DE C.V.','78395','ASL660401B99',2,'MA011133',NULL,NULL,NULL,NULL,NULL,NULL),(7,'TAMSA','TUBOS DE ACERO DE MEXICO, S.A.','91697','TAM520130D49',2,'230071',NULL,NULL,NULL,NULL,NULL,NULL),(8,'ACEROS DM','ACEROS D M','78395','ADM900524NI4',2,'MA005999',NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `cat_clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_contactos`
--

DROP TABLE IF EXISTS `cat_contactos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_contactos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_tipo_contacto` int(11) DEFAULT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `telefono` int(11) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_contactos`
--

LOCK TABLES `cat_contactos` WRITE;
/*!40000 ALTER TABLE `cat_contactos` DISABLE KEYS */;
INSERT INTO `cat_contactos` VALUES (15,2,'Julian Hernandez',1236550,'asd@gmail.com',48,NULL),(16,1,'CARLOS',2147483647,'carlos@mail.com',3,NULL),(17,2,'Jonathan',2147483647,'demo@framelova.com',3,NULL),(18,2,'ejemplo',247475296,'ejemplo@gmail.com',NULL,17),(19,2,'CARLOS MANUEL',2147483647,'sñodhmail.com',NULL,17),(22,1,'',0,'',NULL,18),(23,1,'',0,'',NULL,19),(24,1,'',0,'',NULL,20),(25,1,'',0,'',NULL,21),(26,1,'',0,'',NULL,22),(27,1,'',0,'',NULL,23),(28,1,'',0,'',NULL,24),(29,2,'CARLOS',4565123,'A@A.COM',NULL,25),(30,2,'CARLOS ESPINOZA MARQUEZ',2147483647,'cespinoza@gruposan.com',NULL,26),(31,1,'Erika Zarate Meza',2147483647,'0476712924',6,NULL),(32,1,'',0,'',7,NULL),(34,2,'RODRIGO MARTINEZ',0,'',8,NULL);
/*!40000 ALTER TABLE `cat_contactos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_datos_bancarios_prov`
--

DROP TABLE IF EXISTS `cat_datos_bancarios_prov`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_datos_bancarios_prov` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_proveedor` int(11) DEFAULT NULL,
  `banco` varchar(45) DEFAULT NULL,
  `beneficiario` varchar(150) DEFAULT NULL,
  `CLABE` varchar(150) DEFAULT NULL,
  `cuenta` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_datos_bancarios_prov`
--

LOCK TABLES `cat_datos_bancarios_prov` WRITE;
/*!40000 ALTER TABLE `cat_datos_bancarios_prov` DISABLE KEYS */;
INSERT INTO `cat_datos_bancarios_prov` VALUES (18,48,'bancomer','Jualian Hernandez','1236550','11556633221'),(50,48,'Bancoppel','Juliana Hermande','1122365554','220365552002'),(51,48,'Bancoppel','Juliana Hermande','1122365554','220365552002'),(55,3,'Banabamex','Jorge','345235423','23542354'),(61,6,'BBVA','Erika Zarate Meza','012650004667129244','476712924'),(62,7,'','','','0'),(63,8,'','','','0');
/*!40000 ALTER TABLE `cat_datos_bancarios_prov` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_empleados`
--

DROP TABLE IF EXISTS `cat_empleados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_empleados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) DEFAULT NULL,
  `id_puesto` int(11) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `activo` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_empleados`
--

LOCK TABLES `cat_empleados` WRITE;
/*!40000 ALTER TABLE `cat_empleados` DISABLE KEYS */;
INSERT INTO `cat_empleados` VALUES (1,'Carlos Manuel Perez',3,'2023-03-16',1,1),(5,'Karla Ramirez',1,'2023-03-17',1,0);
/*!40000 ALTER TABLE `cat_empleados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_equipos`
--

DROP TABLE IF EXISTS `cat_equipos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_equipos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) DEFAULT NULL,
  `activo` int(11) DEFAULT NULL,
  `fechaAlta` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_equipos`
--

LOCK TABLES `cat_equipos` WRITE;
/*!40000 ALTER TABLE `cat_equipos` DISABLE KEYS */;
INSERT INTO `cat_equipos` VALUES (11,'EJEMPLO',1,'2023-03-17 03:37:12');
/*!40000 ALTER TABLE `cat_equipos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_estatus_compras`
--

DROP TABLE IF EXISTS `cat_estatus_compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_estatus_compras` (
  `id` int(11) NOT NULL,
  `estatus` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_estatus_compras`
--

LOCK TABLES `cat_estatus_compras` WRITE;
/*!40000 ALTER TABLE `cat_estatus_compras` DISABLE KEYS */;
INSERT INTO `cat_estatus_compras` VALUES (1,'En creación '),(2,'En proceso'),(3,'Surtido');
/*!40000 ALTER TABLE `cat_estatus_compras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_estatus_requisicion`
--

DROP TABLE IF EXISTS `cat_estatus_requisicion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_estatus_requisicion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_estatus_requisicion`
--

LOCK TABLES `cat_estatus_requisicion` WRITE;
/*!40000 ALTER TABLE `cat_estatus_requisicion` DISABLE KEYS */;
INSERT INTO `cat_estatus_requisicion` VALUES (1,'Abierta'),(2,'Cerrada');
/*!40000 ALTER TABLE `cat_estatus_requisicion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_proveedores`
--

DROP TABLE IF EXISTS `cat_proveedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_proveedores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombreComercial` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `razonSocial` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `rfc` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `constanciaSituacionFiscal` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `nombre_banco` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `activo` int(11) DEFAULT NULL,
  `fecha_creacion` date DEFAULT NULL,
  `cvc` int(11) DEFAULT NULL,
  `numero_tarjeta` int(20) DEFAULT NULL,
  `nombre_tarjeta` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_proveedores`
--

LOCK TABLES `cat_proveedores` WRITE;
/*!40000 ALTER TABLE `cat_proveedores` DISABLE KEYS */;
INSERT INTO `cat_proveedores` VALUES (3,'Framelova SA de CV','FRAMELOVA','FRA090821JT0','.','Banamex',1,'2023-03-07',109,2147483647,'jon',NULL),(4,'Steren','Steren','ASDFSSDF023','.','Banorte',1,'2023-04-25',236,2147483647,'Alan',NULL),(6,'Centro Tornillero','Erika Zarate Meza','ZAME861122S10',NULL,NULL,1,'2023-04-26',NULL,NULL,NULL,NULL),(7,'Ejemplo','RFC','ff',NULL,NULL,1,'2023-05-03',NULL,NULL,NULL,NULL),(8,'LAMUÑO','REFACCIONARIA INDUSTRIAL LAMUÑO HERNAMOS','RIL8306177I5',NULL,NULL,1,'2023-06-07',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `cat_proveedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_puestos`
--

DROP TABLE IF EXISTS `cat_puestos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_puestos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `puesto` varchar(45) DEFAULT NULL,
  `activo` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_puestos`
--

LOCK TABLES `cat_puestos` WRITE;
/*!40000 ALTER TABLE `cat_puestos` DISABLE KEYS */;
INSERT INTO `cat_puestos` VALUES (1,'Presidente',1),(3,'Jefe',1);
/*!40000 ALTER TABLE `cat_puestos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_tipo_contacto`
--

DROP TABLE IF EXISTS `cat_tipo_contacto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_tipo_contacto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_tipo_contacto`
--

LOCK TABLES `cat_tipo_contacto` WRITE;
/*!40000 ALTER TABLE `cat_tipo_contacto` DISABLE KEYS */;
INSERT INTO `cat_tipo_contacto` VALUES (1,'Principal'),(2,'Comercial'),(3,'Facturacion');
/*!40000 ALTER TABLE `cat_tipo_contacto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_tipo_invetario`
--

DROP TABLE IF EXISTS `cat_tipo_invetario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_tipo_invetario` (
  `id` int(11) NOT NULL,
  `tipoInventario` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_tipo_invetario`
--

LOCK TABLES `cat_tipo_invetario` WRITE;
/*!40000 ALTER TABLE `cat_tipo_invetario` DISABLE KEYS */;
INSERT INTO `cat_tipo_invetario` VALUES (1,'Produccion'),(2,'Refaccion'),(3,'Consumo');
/*!40000 ALTER TABLE `cat_tipo_invetario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_tipo_moneda`
--

DROP TABLE IF EXISTS `cat_tipo_moneda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_tipo_moneda` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_tipo_moneda`
--

LOCK TABLES `cat_tipo_moneda` WRITE;
/*!40000 ALTER TABLE `cat_tipo_moneda` DISABLE KEYS */;
INSERT INTO `cat_tipo_moneda` VALUES (1,'Dolar'),(2,'Peso Mexicano');
/*!40000 ALTER TABLE `cat_tipo_moneda` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_tipo_persona`
--

DROP TABLE IF EXISTS `cat_tipo_persona`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_tipo_persona` (
  `id` int(11) NOT NULL,
  `tipo` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_tipo_persona`
--

LOCK TABLES `cat_tipo_persona` WRITE;
/*!40000 ALTER TABLE `cat_tipo_persona` DISABLE KEYS */;
INSERT INTO `cat_tipo_persona` VALUES (1,'Física'),(2,'Moral');
/*!40000 ALTER TABLE `cat_tipo_persona` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_ubicaciones`
--

DROP TABLE IF EXISTS `cat_ubicaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_ubicaciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ubicacion` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_ubicaciones`
--

LOCK TABLES `cat_ubicaciones` WRITE;
/*!40000 ALTER TABLE `cat_ubicaciones` DISABLE KEYS */;
INSERT INTO `cat_ubicaciones` VALUES (1,'Oficinas'),(2,'Administrativo'),(3,'Planta');
/*!40000 ALTER TABLE `cat_ubicaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cat_unidad_medida`
--

DROP TABLE IF EXISTS `cat_unidad_medida`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cat_unidad_medida` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `unidad` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `activo` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cat_unidad_medida`
--

LOCK TABLES `cat_unidad_medida` WRITE;
/*!40000 ALTER TABLE `cat_unidad_medida` DISABLE KEYS */;
INSERT INTO `cat_unidad_medida` VALUES (2,'Kilos',1),(3,'Gramos',1),(4,'Piezas',1),(5,'Cubetas',1);
/*!40000 ALTER TABLE `cat_unidad_medida` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compra`
--

DROP TABLE IF EXISTS `compra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compra` (
  `id_compra` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `factura` int(11) DEFAULT NULL,
  `comentarios` varchar(255) DEFAULT NULL,
  `id_estatus` int(11) DEFAULT NULL,
  `sub_total` double DEFAULT NULL,
  `iva` double DEFAULT NULL,
  `total` double DEFAULT NULL,
  `id_provedor` int(11) DEFAULT NULL,
  `precio_unitario` double DEFAULT NULL,
  `isPaid` int(11) DEFAULT '0',
  `saldo` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_compra`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compra`
--

LOCK TABLES `compra` WRITE;
/*!40000 ALTER TABLE `compra` DISABLE KEYS */;
INSERT INTO `compra` VALUES (11,11,'2023-05-02 00:00:00',0,'CAmbios de pruebaaaa',1,0,16,0,4,NULL,0,0.00),(12,11,'2023-05-02 00:00:00',0,'aaaaaaaaaaaaaaaaaaa',2,2000,16,2320,4,NULL,0,2320.00),(16,1,'2023-05-03 00:00:00',0,'',1,0,16,0,4,NULL,0,0.00),(17,11,'2023-05-12 00:00:00',0,'Esto es una prueba \r\n',3,6552,16,7600.32,4,NULL,0,7600.32),(18,1,'2023-05-23 00:00:00',0,'',2,2034,16,2359.44,4,NULL,0,2359.44),(19,14,'2023-06-07 00:00:00',0,'',2,784,16,909.44,8,NULL,1,0.00),(20,11,'2023-06-09 00:00:00',0,'',1,400,64,464,8,NULL,0,464.00),(21,11,'2023-06-20 15:32:17',0,'Pruebas finales\r\n',2,4356,696.96,5052.96,3,NULL,0,5052.96),(22,1,'2023-06-20 16:32:59',0,'',2,750,120,870,3,NULL,1,870.00),(23,11,'2023-06-20 17:29:51',0,'',2,704,112.64,816.64,4,NULL,0,816.64),(24,11,'2023-06-28 11:30:35',0,'ESto es una prueba\r\n',1,0,0,0,3,NULL,0,NULL);
/*!40000 ALTER TABLE `compra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compras_check`
--

DROP TABLE IF EXISTS `compras_check`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compras_check` (
  `idcompras_check` int(11) NOT NULL AUTO_INCREMENT,
  `id_compras_productos` int(11) DEFAULT NULL,
  `id_requisiciones_productos` int(11) DEFAULT NULL,
  PRIMARY KEY (`idcompras_check`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras_check`
--

LOCK TABLES `compras_check` WRITE;
/*!40000 ALTER TABLE `compras_check` DISABLE KEYS */;
INSERT INTO `compras_check` VALUES (6,20,88),(7,22,88),(14,30,93),(15,30,94);
/*!40000 ALTER TABLE `compras_check` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compras_productos`
--

DROP TABLE IF EXISTS `compras_productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compras_productos` (
  `idcompras_productos` int(11) NOT NULL AUTO_INCREMENT,
  `solicitud` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `U_M` int(11) DEFAULT NULL,
  `descripcion` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `precio_unitario` double DEFAULT NULL,
  `sub_total` double DEFAULT NULL,
  `iva` double DEFAULT NULL,
  `total` double DEFAULT NULL,
  `estatus` double DEFAULT NULL,
  `id_compra` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `id_area` int(11) DEFAULT NULL,
  `id_requisicion` int(11) DEFAULT NULL,
  `idRequisicionProducto` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  `faltantes` int(11) DEFAULT NULL,
  `surtido` int(11) DEFAULT NULL,
  PRIMARY KEY (`idcompras_productos`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras_productos`
--

LOCK TABLES `compras_productos` WRITE;
/*!40000 ALTER TABLE `compras_productos` DISABLE KEYS */;
INSERT INTO `compras_productos` VALUES (2,10,100,4,'Papel mio',100,100,100,100,8,12,4,0,2,74,'84',NULL,NULL),(28,2,5,4,'Caja con 500 grapas',50,250,16,290,3,18,0,0,1,73,'92',NULL,NULL),(30,1,2,5,'Aceite SD40',650,1300,16,1508,3,18,0,0,1,75,'94',0,NULL),(31,2,22,4,'Baterias AA',22,484,16,561.44,3,18,0,0,1,72,'91',0,NULL),(32,12,252,5,'Aceite de Motor Diesel SAE 50',26,6552,16,7600.32,4,17,0,0,1,75,'88',NULL,NULL),(34,2,22,4,'Aceite SD40',22,484,16,561.44,3,19,0,0,1,72,'90',NULL,NULL),(35,2,1,4,'GRAPAS 1 1/2',300,300,16,348,3,19,0,0,1,76,'95',NULL,NULL),(36,2,20,4,'CHUMASERAS DE PISO VPS-224',20,400,64,464,3,20,33,0,2,76,'98',NULL,NULL),(37,5,5,4,'Tazas promocionales',150,750,120,870,3,22,32,3,1,79,'100',5,0),(38,2,22,2,'Azucar',32,704,112.64,816.64,4,23,0,0,1,77,'101',0,22),(39,33,66,3,'Gomitas de Diente',66,4356,696.96,5052.96,8,21,25,3,2,78,'99',0,0);
/*!40000 ALTER TABLE `compras_productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `constancia_situacion_fiscal`
--

DROP TABLE IF EXISTS `constancia_situacion_fiscal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `constancia_situacion_fiscal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `urlArchivo` varchar(200) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `fecha_modificaion` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `constancia_situacion_fiscal`
--

LOCK TABLES `constancia_situacion_fiscal` WRITE;
/*!40000 ALTER TABLE `constancia_situacion_fiscal` DISABLE KEYS */;
INSERT INTO `constancia_situacion_fiscal` VALUES (30,'upload/provedores/proveedor_3/bdSanSebastian_20230317_100344.pdf',3,'2023-03-17 10:03:44'),(31,'upload/provedores/proveedor_3/EjemploPDF2 - copia_20230317_131658.pdf',3,'2023-03-17 13:16:58'),(32,'upload/provedores/proveedor_6/EjemploPDF.pdf',6,'2023-04-26 12:53:47');
/*!40000 ALTER TABLE `constancia_situacion_fiscal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contratos`
--

DROP TABLE IF EXISTS `contratos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contratos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` int(11) DEFAULT NULL,
  `no_contrato` varchar(45) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  `id_moneda` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `cantidad` float DEFAULT NULL,
  `consumido` float DEFAULT '0',
  `restante` float DEFAULT NULL,
  `es_Infinito` int(11) DEFAULT '0',
  `precioVendido` float DEFAULT NULL,
  `especificaciones` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contratos`
--

LOCK TABLES `contratos` WRITE;
/*!40000 ALTER TABLE `contratos` DISABLE KEYS */;
INSERT INTO `contratos` VALUES (1,1,'1','2023-05-02 21:33:28',2,3,0,551000,0,1,NULL,NULL),(2,2,'12344','2023-05-03 13:10:56',1,1,0,0,0,1,1000,NULL),(3,2,'12345587774','2023-05-11 04:28:11',2,1,50700,4000,46700,0,1000,NULL),(4,2,'1234','2023-05-23 13:09:57',1,1,239313,0,239313,0,1500,NULL),(6,7,'111','2023-05-29 15:37:20',1,1,50200,0,50200,0,NULL,NULL);
/*!40000 ALTER TABLE `contratos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `direccion_fiscal`
--

DROP TABLE IF EXISTS `direccion_fiscal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `direccion_fiscal` (
  `id_direccion` int(11) NOT NULL AUTO_INCREMENT,
  `calleNumero` varchar(200) DEFAULT NULL,
  `colonia` varchar(150) DEFAULT NULL,
  `municipio` varchar(150) DEFAULT NULL,
  `estadoId` int(11) DEFAULT NULL,
  `clientesId` int(11) DEFAULT NULL,
  `proveedorId` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_direccion`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `direccion_fiscal`
--

LOCK TABLES `direccion_fiscal` WRITE;
/*!40000 ALTER TABLE `direccion_fiscal` DISABLE KEYS */;
INSERT INTO `direccion_fiscal` VALUES (1,'CALLE 13','COLONIA','MUNICIPIO',29,NULL,6),(2,'','','',1,NULL,7),(3,'11 SUR 2101','CENTRO','PUEBLA',21,NULL,8);
/*!40000 ALTER TABLE `direccion_fiscal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documento_contrato`
--

DROP TABLE IF EXISTS `documento_contrato`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documento_contrato` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(150) DEFAULT NULL,
  `id_contrato` int(11) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documento_contrato`
--

LOCK TABLES `documento_contrato` WRITE;
/*!40000 ALTER TABLE `documento_contrato` DISABLE KEYS */;
INSERT INTO `documento_contrato` VALUES (1,'upload/contratos/contrato_1/SanSebastianbd.pdf',1,'2023-03-24 00:01:57'),(2,'upload/contratos/contrato_2/bdSanSebastian.pdf',2,'2023-03-24 00:15:11'),(3,'upload/contratos/contrato_4/EjemploPDF.pdf',4,'2023-03-27 13:59:53'),(4,'upload/contratos/contrato_5/EjemploPDF.pdf',5,'2023-04-03 12:24:17'),(5,'upload/contratos/contrato_7/SanSebastianbd.pdf',7,'2023-04-05 10:12:57'),(6,'upload/contratos/contrato_8/INSUMOS INDUSTRIALES SAN SEBASTIAN.pdf',8,'2023-04-05 12:34:11'),(7,'upload/contratos/contrato_9/Ejemplo.pdf',9,'2023-04-10 10:45:15'),(8,'upload/contratos/contrato_10/pdf-test.pdf',10,'2023-04-14 10:39:33'),(9,'upload/contratos/contrato_10/SanSebastianbd.pdf',10,'2023-04-18 04:10:49'),(10,'upload/contratos/contrato_11/EjemploPDF.pdf',11,'2023-04-18 11:09:47'),(11,'upload/contratos/contrato_12/SanSebastianbd.pdf',12,'2023-04-25 05:40:44'),(12,'upload/contratos/contrato_13/EjemploPDF.pdf',13,'2023-04-26 12:30:57'),(13,'upload/contratos/contrato_1/Invoice_305822201_Factura.pdf',1,'2023-05-02 21:33:28'),(14,'upload/contratos/contrato_2/EjemploPDF.pdf',2,'2023-05-03 13:10:56'),(15,'upload/contratos/contrato_3/PdfCitaConsulta070523204627.pdf',3,'2023-05-11 04:28:11'),(16,'upload/contratos/contrato_4/EjemploPDF2 - copia.pdf',4,'2023-05-23 13:09:57'),(17,'upload/contratos/contrato_5/Carlos Manuel Perez Baez CV (1).pdf',5,'2023-05-29 15:33:16'),(18,'upload/contratos/contrato_6/reciboPdf.php.pdf',6,'2023-05-29 15:37:20');
/*!40000 ALTER TABLE `documento_contrato` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documento_pedido`
--

DROP TABLE IF EXISTS `documento_pedido`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documento_pedido` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` varchar(45) DEFAULT NULL,
  `url` varchar(150) DEFAULT NULL,
  `id_pedido` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documento_pedido`
--

LOCK TABLES `documento_pedido` WRITE;
/*!40000 ALTER TABLE `documento_pedido` DISABLE KEYS */;
INSERT INTO `documento_pedido` VALUES (1,'2023-03-24 00:04:50','upload/pedidos/pedido_1/SanSebastianbd.pdf','1'),(2,'2023-03-29 02:05:01','upload/pedidos/pedido_2/bdSanSebastian.pdf','2'),(3,'2023-04-04 20:16:01','upload/pedidos/pedido_4/bdSanSebastian.pdf','4'),(4,'2023-04-05 10:15:21','upload/pedidos/pedido_5/bdSanSebastian.pdf','5'),(5,'2023-04-05 12:36:42','upload/pedidos/pedido_6/INSUMOS INDUSTRIALES SAN SEBASTIAN.pdf','6'),(6,'2023-04-18 04:31:45','upload/pedidos/pedido_37/SanSebastianbd.pdf','37'),(7,'2023-04-18 04:34:12','upload/pedidos/pedido_38/SanSebastianbd.pdf','38'),(8,'2023-04-18 11:11:29','upload/pedidos/pedido_39/EjemploPDF.pdf','39'),(9,'2023-04-18 12:38:15','upload/pedidos/pedido_40/EjemploPDF.pdf','40'),(10,'2023-04-25 06:04:00','upload/pedidos/pedido_41/SanSebastianbd.pdf','41'),(11,'2023-04-26 12:31:42','upload/pedidos/pedido_42/EjemploPDF.pdf','42'),(12,'2023-05-02 21:34:45','upload/pedidos/pedido_1/20131120_ManKickStart.pdf','1'),(13,'2023-05-03 13:11:50','upload/pedidos/pedido_2/EjemploPDF.pdf','2'),(14,'2023-05-11 04:28:41','upload/pedidos/pedido_3/PdfCitaConsulta070523204627.pdf','3'),(15,'2023-05-11 04:32:22','upload/pedidos/pedido_4/PdfCitaConsulta070523204627.pdf','4'),(16,'2023-05-12 10:51:55','upload/pedidos/pedido_5/PdfCitaConsulta070523204627.pdf','5'),(17,'2023-05-12 13:30:50','upload/pedidos/pedido_6/EjemploPDF.pdf','6'),(18,'2023-05-14 20:08:52','upload/pedidos/pedido_7/PdfCitaConsulta070523204627.pdf','7'),(19,'2023-05-18 12:37:35','upload/pedidos/pedido_8/EjemploPDF.pdf','8'),(20,'2023-05-29 15:41:34','upload/pedidos/pedido_9/reciboPdf.php.pdf','9'),(21,'2023-06-04 22:33:11','upload/pedidos/pedido_10/reciboPdf.php.pdf','10');
/*!40000 ALTER TABLE `documento_pedido` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documentos_compras`
--

DROP TABLE IF EXISTS `documentos_compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documentos_compras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(240) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_compra` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documentos_compras`
--

LOCK TABLES `documentos_compras` WRITE;
/*!40000 ALTER TABLE `documentos_compras` DISABLE KEYS */;
INSERT INTO `documentos_compras` VALUES (3,'upload/compras/compra_23/pdf-test_20230626_124343.pdf',23,'2023-06-26');
/*!40000 ALTER TABLE `documentos_compras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documentos_embarque`
--

DROP TABLE IF EXISTS `documentos_embarque`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documentos_embarque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(240) DEFAULT NULL,
  `id_embarque` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documentos_embarque`
--

LOCK TABLES `documentos_embarque` WRITE;
/*!40000 ALTER TABLE `documentos_embarque` DISABLE KEYS */;
INSERT INTO `documentos_embarque` VALUES (2,'upload/pedidos/pedido_39/DDD.jpg',39,'2023-04-13'),(3,'upload/pedidos/pedido_40/1678924780407.JPEG',40,'2023-04-18'),(4,'upload/pedidos/pedido_41/1678924780407.JPEG',41,'2023-04-18'),(5,'upload/pedidos/pedido_42/1678924780407.JPEG',42,'2023-04-18'),(6,'upload/pedidos/pedido_43/1678924780407.JPEG',43,'2023-04-18'),(7,'upload/pedidos/pedido_44/1678924780407.JPEG',44,'2023-04-18'),(8,'upload/pedidos/pedido_45/1678924780407.JPEG',45,'2023-04-18'),(9,'upload/pedidos/pedido_46/1678924780407.JPEG',46,'2023-04-18'),(10,'upload/pedidos/pedido_47/1678924780407.JPEG',47,'2023-04-18'),(11,'upload/pedidos/pedido_48/1678924780407.JPEG',48,'2023-04-18'),(12,'upload/pedidos/pedido_50/1678924780407.JPEG',50,'2023-04-18'),(13,'upload/pedidos/pedido_51/1678924780407.JPEG',51,'2023-04-18'),(14,'upload/pedidos/pedido_52/1678924780407.JPEG',52,'2023-04-18'),(15,'upload/pedidos/pedido_54/1678924780407.JPEG',54,'2023-04-18'),(16,'upload/pedidos/pedido_53/1678924780407.JPEG',53,'2023-04-18'),(17,'upload/pedidos/pedido_56/1678924780407.JPEG',56,'2023-04-18'),(18,'upload/pedidos/pedido_55/1678924780407.JPEG',55,'2023-04-18'),(19,'upload/pedidos/pedido_57/1678924780407.JPEG',57,'2023-04-18'),(20,'upload/pedidos/pedido_58/1678924780407.JPEG',58,'2023-04-18'),(21,'upload/pedidos/pedido_59/1678924780407.JPEG',59,'2023-04-18'),(22,'upload/pedidos/pedido_60/1678924780407.JPEG',60,'2023-04-18'),(23,'upload/embarques/embarque_65/65.pdf',65,'2023-04-25'),(24,'upload/embarques/embarque_66/66.pdf',66,'2023-04-26'),(25,'upload/pedidos/pedido_1/20131120_ManKickStart.pdf',1,'2023-05-02'),(26,'upload/embarques/embarque_1/1.pdf',1,'2023-05-02'),(27,'upload/embarques/embarque_2/2.pdf',2,'2023-05-03'),(28,'upload/pedidos/pedido_6/PdfCitaConsulta070523204627.pdf',6,'2023-05-12'),(30,'upload/embarques/embarque_12/reciboPdf.php.pdf',12,'2023-05-29'),(31,'upload/embarques/embarque_8/pdf-test_20230615_110426.pdf',8,'2023-06-15');
/*!40000 ALTER TABLE `documentos_embarque` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documentos_productos`
--

DROP TABLE IF EXISTS `documentos_productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `documentos_productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url` varchar(240) COLLATE utf8_unicode_ci DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documentos_productos`
--

LOCK TABLES `documentos_productos` WRITE;
/*!40000 ALTER TABLE `documentos_productos` DISABLE KEYS */;
INSERT INTO `documentos_productos` VALUES (1,'upload/productos/productoImg_29/descarga (1).png',29,'2023-06-16'),(2,'upload/productos/productoImg_32/pandasecurity-camaras-seguridad-iot.jpg',32,'2023-06-20'),(3,'upload/productos/productoImg_33/licensed-image.jpg',33,'2023-06-20');
/*!40000 ALTER TABLE `documentos_productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `embarques`
--

DROP TABLE IF EXISTS `embarques`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `embarques` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `pesoNeto` float DEFAULT NULL,
  `pesoBruto` float DEFAULT NULL,
  `rem` int(11) DEFAULT NULL,
  `comentarios` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `usuario` int(11) DEFAULT NULL,
  `estatus` int(11) DEFAULT '1',
  `nombreConductor` varchar(250) COLLATE utf8mb4_bin DEFAULT NULL,
  `placasUnidad` varchar(45) COLLATE utf8mb4_bin DEFAULT NULL,
  `camionNum` varchar(45) COLLATE utf8mb4_bin DEFAULT NULL,
  `lote` varchar(45) COLLATE utf8mb4_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `embarques`
--

LOCK TABLES `embarques` WRITE;
/*!40000 ALTER TABLE `embarques` DISABLE KEYS */;
INSERT INTO `embarques` VALUES (1,1,'2023-05-02',5000,5040,1,'CCC',1,2,NULL,NULL,NULL,NULL),(2,2,'2023-05-03',1750,1770,10,'',1,2,NULL,NULL,NULL,NULL),(3,2,'2023-05-11',2000,2020,0,'',1,2,NULL,NULL,NULL,NULL),(4,2,'2023-05-11',0,0,0,'',1,1,NULL,NULL,NULL,NULL),(5,1,'2023-05-11',1000,1020,3,'',1,2,NULL,NULL,NULL,NULL),(6,2,'2023-05-12',2000,2020,1,'',1,2,NULL,NULL,NULL,NULL),(7,1,'2023-05-12',375,395,0,'',1,2,NULL,NULL,NULL,NULL),(8,2,'2023-05-14',0,0,NULL,'dd',1,1,NULL,NULL,NULL,NULL),(9,1,'2023-05-14',5000,5040,11,'55',1,2,NULL,NULL,NULL,NULL),(10,1,'2023-05-18',15000,15020,12,'',1,2,NULL,NULL,NULL,NULL),(11,2,'2023-05-23',0,0,0,'comentarios',1,1,'Juan Chofer','SD-8 5D','5',NULL),(12,7,'2023-05-29',5000,5040,13,'prueba de embarques',1,2,'Andre Pier Ginac','F4F-XC7-MO','4',NULL),(13,1,'2023-05-31',5000,5060,14,'',1,2,'','','',NULL),(14,1,'2023-06-05',0,0,NULL,'',1,1,'','','',NULL);
/*!40000 ALTER TABLE `embarques` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estadomexico`
--

DROP TABLE IF EXISTS `estadomexico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadomexico` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estado` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estadomexico`
--

LOCK TABLES `estadomexico` WRITE;
/*!40000 ALTER TABLE `estadomexico` DISABLE KEYS */;
INSERT INTO `estadomexico` VALUES (1,'Aguascalientes'),(2,'Baja California'),(3,'Baja California Sur'),(4,'Campeche'),(5,'Chiapas '),(6,'Chihuahua'),(7,'Coahuila'),(8,'Colima'),(9,'CDMX '),(10,'Durango'),(11,'Estado de México'),(12,'Guanajuato'),(13,'Guerrero'),(14,'Hidalgo'),(15,'Jalisco '),(16,'Michoacán '),(17,'Morelos'),(18,'Nayarit'),(19,'Nuevo León'),(20,'Oaxaca'),(21,'Puebla'),(22,'Querétaro '),(23,'Quintana Roo'),(24,'San Luis Potosí '),(25,'Sinaloa'),(26,'Sonora'),(27,'Tabasco '),(28,'Tamaulipas '),(29,'Tlaxcala '),(30,'Veracruz '),(31,'Yucatán'),(32,'Zacatecas');
/*!40000 ALTER TABLE `estadomexico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estatus_embarque`
--

DROP TABLE IF EXISTS `estatus_embarque`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estatus_embarque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estatus` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estatus_embarque`
--

LOCK TABLES `estatus_embarque` WRITE;
/*!40000 ALTER TABLE `estatus_embarque` DISABLE KEYS */;
INSERT INTO `estatus_embarque` VALUES (1,'Preparacion'),(2,'Enviado'),(3,'Entregado');
/*!40000 ALTER TABLE `estatus_embarque` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estatus_producto_requiscion`
--

DROP TABLE IF EXISTS `estatus_producto_requiscion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estatus_producto_requiscion` (
  `idestatus_producto_requiscion` int(11) NOT NULL AUTO_INCREMENT,
  `Estatus` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idestatus_producto_requiscion`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estatus_producto_requiscion`
--

LOCK TABLES `estatus_producto_requiscion` WRITE;
/*!40000 ALTER TABLE `estatus_producto_requiscion` DISABLE KEYS */;
INSERT INTO `estatus_producto_requiscion` VALUES (1,'Solicitado'),(2,'Por aprobar  '),(3,'Pedido '),(4,'Surtido '),(5,'Rechazado'),(8,'Surtido con Faltantes');
/*!40000 ALTER TABLE `estatus_producto_requiscion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lista_precios_clientes`
--

DROP TABLE IF EXISTS `lista_precios_clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lista_precios_clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `precio` int(11) DEFAULT NULL,
  `id_moneda` int(11) DEFAULT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lista_precios_clientes`
--

LOCK TABLES `lista_precios_clientes` WRITE;
/*!40000 ALTER TABLE `lista_precios_clientes` DISABLE KEYS */;
INSERT INTO `lista_precios_clientes` VALUES (1,152,1,16,1),(2,12,1,16,2),(3,2,1,16,3),(4,152,1,17,1),(5,125,1,17,2),(6,2,1,17,3),(7,0,1,21,1),(8,0,1,21,2),(9,0,1,21,3),(10,0,1,22,1),(11,0,1,22,2),(12,0,1,22,3),(13,0,1,23,1),(14,0,1,23,2),(15,0,1,23,3),(16,100,1,24,1),(17,0,1,24,2),(18,0,1,24,3),(19,0,1,25,1),(20,0,1,25,2),(21,10,1,25,3),(22,10,1,18,1),(23,10,1,18,2),(24,10,1,18,3),(25,0,1,26,1),(26,105,1,26,2),(27,0,1,26,3),(28,1500,1,2,1),(29,1500,1,2,2),(30,1500,1,2,3),(31,1500,1,2,4),(32,1200,1,1,1),(33,1000,1,1,2),(34,1000,1,1,3),(35,1000,1,1,4),(36,0,1,1,5),(37,0,1,2,5),(38,1000,1,7,1),(39,1000,1,7,2),(40,1000,1,7,3),(41,0,1,7,4),(42,0,1,7,5);
/*!40000 ALTER TABLE `lista_precios_clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodopago`
--

DROP TABLE IF EXISTS `metodopago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodopago` (
  `idMetodo` int(11) NOT NULL AUTO_INCREMENT,
  `metodo` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`idMetodo`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodopago`
--

LOCK TABLES `metodopago` WRITE;
/*!40000 ALTER TABLE `metodopago` DISABLE KEYS */;
INSERT INTO `metodopago` VALUES (1,'Transferencia'),(2,'Deposito'),(3,'Efectivo'),(4,'Tarjeta'),(5,'Paypal');
/*!40000 ALTER TABLE `metodopago` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento_inventario`
--

DROP TABLE IF EXISTS `movimiento_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movimiento_inventario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idProducto` int(11) DEFAULT NULL,
  `fechaMovimiento` datetime DEFAULT NULL,
  `fechaCreacion` datetime DEFAULT NULL,
  `idTipoMoviniento` int(11) DEFAULT NULL,
  `cantidad` float DEFAULT NULL,
  `idCausaReduccion` int(11) DEFAULT NULL,
  `comentarioMoviemiento` varchar(250) COLLATE utf8mb4_bin DEFAULT NULL,
  `Id_usuario` int(11) DEFAULT NULL,
  `idcompras_productos` int(11) DEFAULT NULL,
  `es_cancelado` int(1) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=273 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento_inventario`
--

LOCK TABLES `movimiento_inventario` WRITE;
/*!40000 ALTER TABLE `movimiento_inventario` DISABLE KEYS */;
INSERT INTO `movimiento_inventario` VALUES (164,1,'2023-04-25 06:04:48','2023-04-25 06:04:48',2,1,4,NULL,NULL,NULL,NULL),(165,1,'2023-04-26 12:38:11','2023-04-26 12:38:11',2,40,4,NULL,NULL,NULL,NULL),(166,3,'2023-05-02 21:36:03','2023-05-02 21:36:03',2,5,4,NULL,NULL,NULL,NULL),(167,1,'2023-05-03 13:22:46','2023-05-03 13:22:46',2,40,4,NULL,NULL,NULL,NULL),(168,1,'2023-05-11 05:31:05','2023-05-11 05:31:05',2,2,4,NULL,NULL,NULL,NULL),(169,3,'2023-05-11 05:33:30','2023-05-11 05:33:30',2,1,4,NULL,NULL,NULL,NULL),(170,1,'2023-05-12 11:59:48','2023-05-12 11:59:48',2,2,4,NULL,NULL,NULL,NULL),(171,3,'2023-05-12 14:33:40','2023-05-12 14:33:40',2,40,4,NULL,NULL,NULL,NULL),(172,3,'2023-05-14 21:10:28','2023-05-14 21:10:28',2,5,4,NULL,NULL,NULL,NULL),(173,3,'2023-05-18 13:38:40','2023-05-18 13:38:40',2,500,4,NULL,NULL,NULL,NULL),(174,0,'2023-05-26 10:52:08','2023-05-26 10:52:20',1,1,NULL,'agregando',NULL,NULL,NULL),(175,0,'2023-05-26 10:52:30','2023-05-26 10:53:04',1,8,NULL,'Para 30\r\n',NULL,NULL,NULL),(176,0,'2023-05-26 10:55:55','2023-05-26 10:56:07',1,8,NULL,'Para 30',NULL,NULL,NULL),(177,0,'2023-05-26 10:55:30','2023-05-26 10:57:13',1,10,NULL,'Tener 10',NULL,NULL,NULL),(178,0,'2023-05-26 11:04:11','2023-05-26 11:05:43',1,22,NULL,'Agrego 22',NULL,NULL,NULL),(179,3,'2023-05-26 11:04:52','2023-05-26 11:06:43',2,6,3,'Para 40',NULL,NULL,NULL),(180,0,'2023-05-26 11:06:45','2023-05-26 11:08:12',1,10,NULL,'Para 50',NULL,NULL,NULL),(181,0,'2023-05-26 11:08:33','2023-05-26 11:09:18',1,10,NULL,'Para 50',NULL,NULL,NULL),(182,3,'2023-05-26 12:10:41','2023-05-26 12:11:02',1,10,NULL,'Agrego 10 Para 50',NULL,NULL,NULL),(183,0,'2023-05-26 11:09:00','2023-05-26 11:13:12',1,5,NULL,'22',NULL,NULL,NULL),(184,0,'2023-05-26 11:13:14','2023-05-26 11:13:40',1,5,NULL,'5',NULL,NULL,NULL),(185,0,'2023-05-26 11:13:42','2023-05-26 11:13:52',1,2,NULL,'5',NULL,NULL,NULL),(186,4,'2023-05-26 12:14:02','2023-05-26 12:14:10',1,5,NULL,'5',NULL,NULL,NULL),(187,4,'2023-05-26 11:14:44','2023-05-26 11:20:09',2,5,2,'REsto 5 para que sean 0 ',NULL,NULL,NULL),(188,0,'2023-05-26 11:20:10','2023-05-26 11:20:40',1,22,NULL,'sdfasdf',NULL,NULL,NULL),(189,3,'2023-05-26 11:20:51','2023-05-26 11:40:38',2,10,2,'Quieto 10 para que sean 40\r\n',NULL,NULL,NULL),(190,4,'2023-05-26 11:59:23','2023-05-26 12:01:10',2,2,3,'aa',NULL,NULL,NULL),(191,4,'2023-05-26 12:00:26','2023-05-26 12:18:40',2,2,4,'para tener -4',NULL,NULL,NULL),(192,1,'2023-05-29 16:42:28','2023-05-29 16:42:28',2,5,4,NULL,NULL,NULL,NULL),(193,0,'2023-05-30 09:30:20','2023-05-30 09:30:38',1,10,NULL,'Para ser  50',NULL,NULL,NULL),(194,0,'2023-05-30 09:29:50','2023-05-30 09:49:21',1,2,NULL,'kk',NULL,NULL,NULL),(195,4,'2023-05-30 09:51:00','2023-05-30 09:51:15',2,6,3,'para 10',NULL,NULL,NULL),(196,0,'2023-05-30 09:51:16','2023-05-30 09:51:33',1,10,NULL,'Para 0',NULL,NULL,NULL),(197,19,'2023-05-30 10:46:39','2023-05-30 10:47:04',2,2,NULL,'Quite 2 Prueba',11,NULL,NULL),(198,19,'2023-05-30 10:47:05','2023-05-30 10:47:18',1,5,NULL,'Agregare 5',11,NULL,NULL),(199,0,'2023-05-30 10:46:58','2023-05-30 10:49:29',1,5,NULL,'Agregue 5 ',NULL,NULL,NULL),(200,2,'2023-05-30 10:48:22','2023-05-30 10:51:03',2,19,2,'Quito 19 ',NULL,NULL,NULL),(201,0,'2023-05-30 12:55:38','2023-05-30 12:55:43',1,22,NULL,'ertert',NULL,NULL,NULL),(202,0,'2023-05-30 12:55:45','2023-05-30 12:55:53',1,5,NULL,'as',NULL,NULL,NULL),(203,24,'2023-05-30 15:55:17','2023-05-30 00:00:00',1,5,NULL,'Pruebas',11,NULL,NULL),(204,24,'2023-05-30 15:54:36','2023-05-30 15:56:07',2,5,2,'Pruebas',11,NULL,NULL),(205,24,'2023-05-31 13:13:00','2023-05-31 01:13:18',1,2.5,NULL,'2.5 ejemplo',1,NULL,NULL),(206,24,'2023-05-31 14:13:22','2023-05-31 14:13:35',1,2.5,NULL,'2.5 ejemplo 2',1,NULL,NULL),(207,24,'2023-05-31 13:13:42','2023-05-31 14:13:51',2,2.5,1,'2.5',1,NULL,NULL),(208,24,'2023-05-31 13:39:00','2023-05-31 01:40:01',1,1.5,NULL,'Ejemplo en parcial',1,NULL,NULL),(209,18,'2023-05-31 13:59:27','2023-05-31 13:59:45',1,10,NULL,'Ejemplo',1,NULL,NULL),(210,18,'2023-05-31 13:59:52','2023-05-31 14:00:14',2,5,NULL,'Para mostrar la inversa',1,NULL,NULL),(211,3,'2023-06-04 23:39:27','2023-06-04 23:39:27',2,5,4,'Id del Embarque: 13, con REM: 14',NULL,NULL,NULL),(212,4,'2023-06-07 09:38:50','2023-06-07 09:39:02',2,22,NULL,'Disminui',11,NULL,NULL),(213,4,'2023-06-14 16:28:27','2023-06-14 16:28:27',1,22,7,NULL,11,NULL,NULL),(214,4,'2023-06-14 16:29:08','2023-06-14 16:29:08',2,22,12,NULL,11,NULL,NULL),(215,4,'2023-06-14 16:31:02','2023-06-14 16:31:02',1,10,8,NULL,11,NULL,NULL),(216,0,'2023-06-14 17:32:53','2023-06-14 17:32:53',1,1,0,NULL,1,NULL,NULL),(217,0,'2023-06-14 17:33:11','2023-06-14 17:33:11',2,0,12,NULL,1,NULL,NULL),(218,0,'2023-06-14 17:33:44','2023-06-14 17:33:44',1,22,0,NULL,1,NULL,NULL),(219,0,'2023-06-14 17:34:38','2023-06-14 17:34:38',2,0,12,NULL,1,NULL,NULL),(220,0,'2023-06-14 17:35:37','2023-06-14 17:35:37',1,1,0,NULL,1,NULL,NULL),(221,0,'2023-06-14 17:35:52','2023-06-14 17:35:52',2,0,12,NULL,1,NULL,NULL),(222,0,'2023-06-14 17:36:14','2023-06-14 17:36:14',1,1,5,NULL,1,NULL,NULL),(223,0,'2023-06-14 17:39:12','2023-06-14 17:39:12',1,1,0,NULL,1,NULL,NULL),(224,0,'2023-06-19 16:15:12','2023-06-19 16:15:12',2,0,12,NULL,11,NULL,NULL),(225,0,'2023-06-19 16:24:00','2023-06-19 16:24:00',2,0,12,NULL,11,NULL,NULL),(226,0,'2023-06-20 11:23:53','2023-06-20 11:23:53',1,20,5,NULL,11,31,NULL),(227,0,'2023-06-20 11:23:59','2023-06-20 11:23:59',2,20,12,NULL,11,NULL,NULL),(228,0,'2023-06-20 11:24:24','2023-06-20 11:24:24',1,1,5,NULL,11,30,NULL),(229,0,'2023-06-20 11:24:26','2023-06-20 11:24:26',1,1,5,NULL,11,30,NULL),(230,0,'2023-06-20 11:24:33','2023-06-20 11:24:33',2,1,12,NULL,11,NULL,NULL),(231,32,'2023-06-20 16:35:19','2023-06-20 16:35:19',1,5,0,NULL,1,37,NULL),(232,32,'2023-06-23 10:20:30','2023-06-23 10:20:30',2,5,12,NULL,11,NULL,NULL),(233,32,'2023-06-23 10:20:40','2023-06-23 10:20:40',1,0,0,NULL,11,37,NULL),(234,32,'2023-06-26 11:45:42','2023-06-26 11:45:42',1,3,0,NULL,0,37,NULL),(235,32,'2023-06-26 11:45:51','2023-06-26 11:45:51',2,3,12,NULL,11,NULL,NULL),(236,32,'2023-06-26 11:46:01','2023-06-26 11:46:01',1,2,7,NULL,11,37,NULL),(237,32,'2023-06-26 11:46:09','2023-06-26 11:46:09',1,1,0,NULL,0,37,NULL),(238,32,'2023-06-26 11:46:16','2023-06-26 11:46:16',2,1,12,NULL,11,NULL,NULL),(239,0,'2023-06-28 09:47:43','2023-06-28 09:47:43',1,3,7,NULL,11,38,1),(240,0,'2023-06-28 09:48:20','2023-06-28 09:48:20',1,10,0,NULL,0,38,1),(241,0,'2023-06-28 09:48:27','2023-06-28 09:48:27',1,5,0,NULL,0,38,1),(242,0,'2023-06-28 09:48:49','2023-06-28 09:48:49',2,0,12,NULL,11,38,2),(243,0,'2023-06-28 09:49:03','2023-06-28 09:49:03',2,0,12,NULL,11,38,2),(244,0,'2023-06-28 09:49:09','2023-06-28 09:49:09',2,0,12,NULL,11,38,2),(245,0,'2023-06-28 09:49:16','2023-06-28 09:49:16',2,0,12,NULL,11,38,2),(246,0,'2023-06-28 09:49:22','2023-06-28 09:49:22',2,0,12,NULL,11,38,2),(247,0,'2023-06-28 09:57:44','2023-06-28 09:57:44',2,0,12,NULL,11,38,2),(248,0,'2023-06-28 09:57:51','2023-06-28 09:57:51',2,0,12,NULL,11,38,2),(249,25,'2023-06-28 09:58:47','2023-06-28 09:58:47',1,22,8,NULL,11,39,1),(250,25,'2023-06-28 09:58:53','2023-06-28 09:58:53',2,22,12,NULL,11,39,2),(251,25,'2023-06-28 09:59:05','2023-06-28 09:59:05',1,33,7,NULL,11,39,1),(252,25,'2023-06-28 09:59:16','2023-06-28 09:59:16',1,30,0,NULL,0,39,1),(253,25,'2023-06-28 09:59:22','2023-06-28 09:59:22',2,30,12,NULL,11,39,2),(254,25,'2023-06-28 09:59:28','2023-06-28 09:59:28',2,30,12,NULL,11,39,2),(255,25,'2023-06-28 09:59:45','2023-06-28 09:59:45',2,30,12,NULL,11,39,2),(256,25,'2023-06-28 10:08:47','2023-06-28 10:08:47',1,20,7,NULL,11,39,1),(257,25,'2023-06-28 10:09:01','2023-06-28 10:09:01',1,30,0,NULL,0,39,1),(258,25,'2023-06-28 10:10:49','2023-06-28 10:10:49',2,30,12,NULL,11,39,2),(259,25,'2023-06-28 10:36:55','2023-06-28 10:36:55',2,30,12,NULL,11,39,2),(260,25,'2023-06-28 10:37:45','2023-06-28 10:37:45',1,20,7,NULL,11,39,1),(261,25,'2023-06-28 10:38:02','2023-06-28 10:38:02',1,30,0,NULL,0,39,1),(262,25,'2023-06-28 10:38:10','2023-06-28 10:38:10',1,2,0,NULL,0,39,2),(263,25,'2023-06-28 10:39:20','2023-06-28 10:39:20',2,2,12,NULL,11,39,2),(264,32,'2023-06-28 11:15:54','2023-06-28 11:15:54',2,0,12,NULL,11,37,2),(265,32,'2023-06-28 11:16:01','2023-06-28 11:16:01',2,0,12,NULL,11,37,2),(266,32,'2023-06-28 11:17:12','2023-06-28 11:17:12',2,0,12,NULL,11,37,2),(267,32,'2023-06-28 11:18:59','2023-06-28 11:18:59',1,2,7,NULL,11,37,2),(268,32,'2023-06-28 11:19:07','2023-06-28 11:19:07',1,3,0,NULL,0,37,2),(269,32,'2023-06-28 11:19:47','2023-06-28 11:19:47',2,3,12,NULL,11,37,2),(270,32,'2023-06-28 11:19:53','2023-06-28 11:19:53',2,2,12,NULL,11,37,2),(271,0,'2023-06-28 11:29:38','2023-06-28 11:29:38',2,0,12,NULL,11,38,2),(272,0,'2023-06-28 11:29:45','2023-06-28 11:29:45',2,0,12,NULL,11,38,2);
/*!40000 ALTER TABLE `movimiento_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimineto_embarque`
--

DROP TABLE IF EXISTS `movimineto_embarque`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movimineto_embarque` (
  `idmovimineto_embarque` int(11) NOT NULL AUTO_INCREMENT,
  `idPedido` int(11) DEFAULT NULL,
  `pesoT` float DEFAULT '0',
  `PesoN` float DEFAULT '0',
  `nuevos15T` float DEFAULT NULL,
  `usados15T` float DEFAULT NULL,
  `usados1T` float DEFAULT NULL,
  `costales25` float DEFAULT NULL,
  `tarimas` float DEFAULT NULL,
  `nuevos15TPeso` float DEFAULT NULL,
  `usados15TPeso` float DEFAULT NULL,
  `usados1TPeso` float DEFAULT NULL,
  `costales25Peso` float DEFAULT NULL,
  `tarimasPeso` float DEFAULT NULL,
  `idCliente` int(11) DEFAULT NULL,
  `idEmbarque` int(11) DEFAULT NULL,
  PRIMARY KEY (`idmovimineto_embarque`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimineto_embarque`
--

LOCK TABLES `movimineto_embarque` WRITE;
/*!40000 ALTER TABLE `movimineto_embarque` DISABLE KEYS */;
INSERT INTO `movimineto_embarque` VALUES (27,41,1020,0,0,0,1,0,1,0,0,1000,0,20,2,65),(28,42,2020,0,0,0,0,80,1,0,0,0,2000,20,1,66),(29,1,5040,0,2,0,2,0,2,3000,0,2000,0,40,0,1),(30,2,1770,0,1,0,0,10,1,1500,0,0,250,20,2,2),(31,3,2020,2000,0,0,2,0,1,0,0,2000,0,20,2,3),(32,4,1020,1000,0,0,1,0,1,0,0,1000,0,20,1,5),(33,5,2020,2000,0,0,2,0,1,0,0,2000,0,20,2,6),(34,6,395,375,0,0,0,15,1,0,0,0,375,20,1,7),(35,7,5040,5000,2,0,2,0,2,3000,0,2000,0,40,1,9),(36,8,15020,15000,10,0,0,0,1,15000,0,0,0,20,1,10),(37,9,5040,5000,2,0,2,0,2,3000,0,2000,0,40,7,12),(38,10,5060,5000,2,0,2,0,3,3000,0,2000,0,60,1,13);
/*!40000 ALTER TABLE `movimineto_embarque` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagos`
--

DROP TABLE IF EXISTS `pagos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagos` (
  `idPago` int(11) NOT NULL AUTO_INCREMENT,
  `compraId` int(11) DEFAULT NULL,
  `metodoId` varchar(45) DEFAULT NULL,
  `monto` decimal(10,2) DEFAULT NULL,
  `fechaPago` datetime DEFAULT NULL,
  `provedorId` int(11) DEFAULT NULL,
  `concepto` varchar(450) DEFAULT NULL,
  `activo` int(11) DEFAULT '1',
  PRIMARY KEY (`idPago`)
) ENGINE=InnoDB AUTO_INCREMENT=128120 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagos`
--

LOCK TABLES `pagos` WRITE;
/*!40000 ALTER TABLE `pagos` DISABLE KEYS */;
INSERT INTO `pagos` VALUES (128118,19,'1',909.44,'2023-06-21 10:44:30',8,'pago',0),(128119,19,'1',909.44,'2023-06-21 10:47:23',8,'pago de deuda',1);
/*!40000 ALTER TABLE `pagos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pedidos`
--

DROP TABLE IF EXISTS `pedidos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` datetime DEFAULT NULL,
  `id_contrato` int(11) DEFAULT NULL,
  `pesoTotal` float DEFAULT NULL,
  `monto` float DEFAULT NULL,
  `estatus` int(11) DEFAULT '0' COMMENT '0)Creado 1)Finalizado',
  `num_pedido` varchar(45) DEFAULT NULL,
  `restante` float DEFAULT NULL,
  `precioUnitario` float DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pedidos`
--

LOCK TABLES `pedidos` WRITE;
/*!40000 ALTER TABLE `pedidos` DISABLE KEYS */;
INSERT INTO `pedidos` VALUES (1,'2023-05-02 21:34:45',1,5,5000,2,'100',0,NULL),(3,'2023-05-11 04:28:41',3,2,2000,2,'100',0,1000),(4,'2023-05-11 04:32:22',1,1,1000,2,'111110',0,1000),(5,'2023-05-12 10:51:55',3,2,2000,2,'100',0,1000),(6,'2023-05-12 13:30:50',1,145,145000,1,'43215',144.75,1000),(7,'2023-05-14 20:08:52',1,5,5000,2,'100',0,1000),(8,'2023-05-18 12:37:35',1,1050,1050000,1,'123',1035,1000),(9,'2023-05-29 15:41:34',5,5,5000,2,'100',0,1000),(10,'2023-06-04 22:33:11',1,5,5000,2,'100',0,1000);
/*!40000 ALTER TABLE `pedidos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `idUbicacion` int(11) DEFAULT NULL,
  `idTipo` int(11) DEFAULT NULL,
  `existencia` float DEFAULT NULL,
  `ultimaEntrada` datetime DEFAULT NULL,
  `comentarios` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `idUsuario` int(11) DEFAULT NULL,
  `cantidad` float DEFAULT NULL,
  `marca` varchar(45) COLLATE utf8mb4_bin DEFAULT NULL,
  `precio` float DEFAULT NULL,
  `descrip_pro_interna` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `descrip_pro_provedor` varchar(255) COLLATE utf8mb4_bin DEFAULT NULL,
  `idProvedor` int(11) DEFAULT NULL,
  `id_unidadM` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (1,'verde',1,1,2071,'2023-03-06 12:03:32','Esto es una prueba de chill',1,1,NULL,80,NULL,NULL,NULL,NULL),(2,'rojo',1,1,100,'2023-03-06 00:00:00','Esto es otra prueba',1,1,NULL,90,NULL,NULL,NULL,NULL),(3,'morado',1,1,613,'2023-03-17 00:00:00','comentarios',1,0,NULL,100,NULL,NULL,NULL,NULL),(4,'Papel',1,3,88,'2023-03-17 00:00:00','Esto es un producto de Consumo',1,22,NULL,200,NULL,NULL,4,NULL),(17,'Pilas',1,2,0,'2023-05-25 00:00:00',NULL,11,2,NULL,NULL,'0','0',4,NULL),(18,'Hojas',1,3,25,'2023-05-25 00:00:00',NULL,11,22,NULL,NULL,'0','0',4,NULL),(19,'Papeleria',1,2,5,'2023-05-25 00:00:00',NULL,11,2,NULL,NULL,'0','0',3,NULL),(24,'Gris',2,NULL,9,'2023-05-29 00:00:00','Sebastian',11,0,NULL,NULL,NULL,NULL,NULL,NULL),(25,'Soldadura 600',1,2,133,'2023-05-31 00:00:00',NULL,1,120,NULL,NULL,'0','0',3,NULL),(29,'Lapiceros ',1,2,22,'2023-06-05 00:00:00',NULL,11,22,NULL,0,'222','22',7,3),(30,'Lapiceros',1,2,33,'2023-06-06 00:00:00',NULL,11,33,NULL,NULL,'Descripción Interna\r\n','Descripción Proveedor',7,4),(32,'Tazas promocionales',1,3,2,'2023-06-20 00:00:00',NULL,1,0,NULL,NULL,'Tasas promocionales','Tasas para los clientes',3,4),(33,'CHUMASERAS DE PISO VPS-224',2,3,0,'2023-06-20 00:00:00',NULL,1,0,'Marca de prueba edición',0,'CHUMASERAS DE PISO VPS-224','',3,4),(34,'',0,0,0,'2023-06-26 00:00:00',NULL,11,0,'',NULL,'','',0,0);
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regimen_fiscal`
--

DROP TABLE IF EXISTS `regimen_fiscal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regimen_fiscal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idFiscal` int(11) DEFAULT NULL,
  `regimen` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regimen_fiscal`
--

LOCK TABLES `regimen_fiscal` WRITE;
/*!40000 ALTER TABLE `regimen_fiscal` DISABLE KEYS */;
INSERT INTO `regimen_fiscal` VALUES (1,601,'General de Ley Personas Morales'),(2,603,'Personas Morales con Fines no Lucrativos'),(3,605,'Sueldos y Salarios e Ingresos Asimilados a Salarios'),(4,606,'Arrendamiento'),(5,607,'Régimen de Enajenación o Adquisición de Bienes'),(6,608,'Demás ingresos'),(7,610,'Residentes en el Extranjero sin Establecimiento Permanente en México'),(8,611,'Ingresos por Dividendos (socios y accionistas)'),(9,612,'Personas Físicas con Actividades Empresariales y Profesionales'),(10,614,'Ingresos por intereses'),(11,615,'Régimen de los ingresos por obtención de premios'),(12,616,'Sin obligaciones fiscales'),(13,620,'Sociedades Cooperativas de Producción que optan por diferir sus ingresos'),(14,621,'Incorporación Fiscal'),(15,622,'Actividades Agrícolas, Ganaderas, Silvícolas y Pesqueras'),(16,623,'Opcional para Grupos de Sociedades'),(17,624,'Coordinados'),(18,625,'Régimen de las Actividades Empresariales con ingresos a través de Plataformas Tecnológicas'),(19,626,'Régimen Simplificado de Confianza');
/*!40000 ALTER TABLE `regimen_fiscal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `requisiciones`
--

DROP TABLE IF EXISTS `requisiciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requisiciones` (
  `idRequisiciones` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `estatus` varchar(50) DEFAULT NULL,
  `fechaUltimoCambio` date DEFAULT NULL,
  `idArea` int(11) DEFAULT NULL,
  `idUsuario` int(11) DEFAULT NULL,
  PRIMARY KEY (`idRequisiciones`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisiciones`
--

LOCK TABLES `requisiciones` WRITE;
/*!40000 ALTER TABLE `requisiciones` DISABLE KEYS */;
INSERT INTO `requisiciones` VALUES (72,'2023-04-25',3,'Esto es una pureba','2','2023-06-18',2,11),(73,'2023-04-26',2,'Esto es una pureba 3','2','2023-06-17',1,1),(74,'2023-05-03',2,'Esto es una pureba 3','2','2023-06-16',1,1),(75,'2023-05-23',4,'Esta es mi descripción','2','2023-06-15',1,1),(76,'2023-06-07',3,'Mi descripción','2','2023-06-14',1,14),(77,'2023-06-20',0,'Esto es una prueba','2','2023-06-20',2,11),(78,'2023-06-20',0,'Prueba final','2','2023-06-20',2,11),(79,'2023-06-20',0,'','2','2023-06-20',1,1),(80,'2023-06-20',0,'qqq','2','2023-06-20',2,11),(81,'2023-06-28',0,'esto es uan prueba\r\n','1','2023-06-28',2,11);
/*!40000 ALTER TABLE `requisiciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `requisiciones_productos`
--

DROP TABLE IF EXISTS `requisiciones_productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requisiciones_productos` (
  `idRequisicionesProductos` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `idUnidadMedida` int(11) DEFAULT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `marca` varchar(70) DEFAULT NULL,
  `idProducto` int(11) DEFAULT NULL,
  `idProvedor` int(11) DEFAULT NULL,
  `estatusRequisicionProducto` int(11) DEFAULT NULL,
  `comentarios` varchar(255) DEFAULT NULL,
  `idRequisicion` int(11) DEFAULT NULL,
  `idArea` int(11) DEFAULT NULL,
  PRIMARY KEY (`idRequisicionesProductos`)
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `requisiciones_productos`
--

LOCK TABLES `requisiciones_productos` WRITE;
/*!40000 ALTER TABLE `requisiciones_productos` DISABLE KEYS */;
INSERT INTO `requisiciones_productos` VALUES (84,'2023-05-03',10,3,'Papel mio','',5,4,5,'Es una prueba con proveedor y producto',74,2),(85,'2023-05-03',10,3,'Tornillos','',5,4,5,'Es una prueba con proveedor y producto',74,2),(86,'2023-05-11',11,3,'Papel extra suave','Petalo',5,4,1,'Esto es una prueba\r\n',72,2),(87,'2023-05-12',1,2,'Papel extra suave x3','Petalo',5,4,1,'Esto es una prueba 3',73,2),(88,'2023-05-23',12,5,'Aceite de Motor Diesel SAE 50','Quaker',0,0,3,'',75,1),(89,'2023-05-30',2,4,'Pizas de paleleria','Acme',0,3,1,'Esto es una prueba ',75,2),(90,'2023-05-30',2,4,'Aceite SD40','Repsol',0,0,3,'',72,1),(91,'2023-05-30',2,4,'Baterias AA','',0,0,3,'',72,1),(92,'2023-05-31',2,4,'Caja con 500 grapas','',0,0,3,'',73,1),(93,'2023-05-31',2,4,'Aceite SD40','',0,0,3,'',75,1),(94,'2023-05-31',1,5,'Aceite SD40','Desconocida',0,0,3,'Este producto se maneja por cubeta',75,2),(95,'2023-06-07',2,4,'GRAPAS 1 1/2','FLEXO',0,0,3,'CAJAS',76,1),(97,'2023-06-07',2,4,'CHUMASERAS DE PISO VPS-224','BROWNING',0,8,1,'',76,1),(98,'2023-06-09',2,4,'CHUMASERAS DE PISO VPS-224','224	BROWNING',0,0,3,'',76,2),(99,'2023-06-20',33,3,'Gomitas de Diente','ññ',25,3,3,'{{',78,2),(100,'2023-06-20',5,4,'Tazas promocionales','Sin marca',32,3,3,'',79,1),(101,'2023-06-20',2,2,'Azucar','',0,0,3,'',77,1),(102,'2023-06-28',33,2,'33','Patito',0,3,1,'Patito descripcipn',81,2),(103,'2023-06-28',33,5,'3','soldadura',25,3,1,'soldadura',81,2);
/*!40000 ALTER TABLE `requisiciones_productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `idRol` int(11) NOT NULL AUTO_INCREMENT,
  `rol` varchar(30) DEFAULT NULL COMMENT 'nombre del rol',
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idRol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'SuperAdmin','2023-02-16 23:37:28'),(2,'ejemplo','2023-03-22 00:27:45');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_movimiento_inventario`
--

DROP TABLE IF EXISTS `tipo_movimiento_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tipo_movimiento_inventario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_movimiento_inventario`
--

LOCK TABLES `tipo_movimiento_inventario` WRITE;
/*!40000 ALTER TABLE `tipo_movimiento_inventario` DISABLE KEYS */;
INSERT INTO `tipo_movimiento_inventario` VALUES (1,'Entrada'),(2,'Salida');
/*!40000 ALTER TABLE `tipo_movimiento_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `idUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `idRol` int(11) DEFAULT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  `activo` int(1) NOT NULL DEFAULT '1' COMMENT '1 usuario activo, 0 inactivo',
  `foto` varchar(250) DEFAULT NULL,
  `ultimoLogin` datetime DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `id_ubicacion` int(11) DEFAULT NULL,
  PRIMARY KEY (`idUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,1,'Super Administrador','superadmin@framelova.com','superadmin_pass',1,NULL,'2023-06-21 10:43:11','2023-02-16 23:42:10','2023-06-21 16:43:11',1),(7,1,'Carlos Perez','user@gmail.com','123',1,'upload/users/user@gmail.com/959.jpg','2023-02-27 21:22:39','2023-02-28 09:21:01','2023-04-25 16:42:22',2),(9,1,'Jose Eduardo Perez Najera','e.najera@insansebastian.com','123456',1,'upload/users/e.najera@insansebastian.com/873.jpg',NULL,'2023-02-28 17:37:44','2023-06-08 16:23:04',2),(10,1,'Juan','juan@gmail.clm','1234',1,'upload/users/juan@gmail.clm/608.jpg',NULL,'2023-03-03 20:26:47','2023-06-09 19:02:16',2),(11,1,'Kevin','kevi.Rivera@framelova.com','1234',1,'upload/users/kevi.Rivera@framelova.com/852.jpg','2023-06-28 11:15:31','2023-03-03 20:51:41','2023-06-28 17:15:31',2),(12,1,'Hector Alonso','h.alonso@insansebastian.com','1234567',1,'','2023-04-24 10:43:02','2023-03-07 17:26:48','2023-04-25 16:42:23',2),(14,1,'Magnolia López Ramírez','facturas@insansebastian.com','1234567',1,'','2023-06-07 15:38:55','2023-03-07 17:51:06','2023-06-07 21:38:55',1),(15,1,'Karina Farfan Ramirez','k.farfan@insansebastian.com','1234567',1,'','2023-03-17 09:06:24','2023-03-07 18:04:27','2023-04-25 16:42:23',1),(16,1,'Sebastian','sebastianss.lopez@framelova.com','1234',1,'upload/users/sebastianss.lopez@framelova.com/812.png',NULL,'2023-06-15 16:52:23','2023-06-15 16:52:23',NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-06-28 11:40:06


-- -----------------------04-07-23-----------------------------
ALTER TABLE `san_sebastianbd`.`requisiciones_productos` 
CHANGE COLUMN `cantidad` `cantidad` DOUBLE NULL DEFAULT NULL ;


ALTER TABLE `san_sebastianbd`.`compras_productos` 
CHANGE COLUMN `solicitud` `solicitud` DOUBLE NULL DEFAULT NULL ,
CHANGE COLUMN `cantidad` `cantidad` DOUBLE NULL DEFAULT NULL ,
CHANGE COLUMN `faltantes` `faltantes` DOUBLE NULL DEFAULT NULL ,
CHANGE COLUMN `surtido` `surtido` DOUBLE NULL DEFAULT NULL ;

-- -----------------------05-07-23-----------------------------
CREATE TABLE `san_sebastianbd`.`ventas` (
  `id_venta` INT NOT NULL AUTO_INCREMENT,
  `id_embarque` INT NULL,
  `sub_total` DOUBLE NULL,
  `total` DOUBLE NULL,
  `saldo` DOUBLE NULL,
  PRIMARY KEY (`id_venta`));

  ALTER TABLE `san_sebastianbd`.`ventas` 
ADD COLUMN `iva` DOUBLE NULL AFTER `sub_total`;

CREATE TABLE `san_sebastianbd`.`detalle_ventas` (
  `id_detalle_ventas` INT NOT NULL AUTO_INCREMENT,
  `id_venta` INT NULL,
  `id_pedido` INT NULL,
  `peso` DOUBLE NULL,
  `costo_unitario` DOUBLE NULL,
  `total` DOUBLE NULL,
  PRIMARY KEY (`id_detalle_ventas`));


--------------datos de prueba-----------
INSERT INTO `san_sebastianbd`.`ventas` (`id_venta`, `id_embarque`, `sub_total`, `iva`, `total`, `saldo`) VALUES ('1', '23', '10000', '16000', '116000', '50000');
INSERT INTO `san_sebastianbd`.`detalle_ventas` (`id_detalle_ventas`, `id_venta`, `id_pedido`, `peso`, `costo_unitario`, `total`) VALUES ('1', '1', '33', '15', '1500', '22500');


ALTER TABLE `san_sebastianbd`.`ventas` 
ADD COLUMN `ultima_fecha_compra` DATETIME NULL AFTER `id_embarque`,
ADD COLUMN `ultima_fecha_pago` DATETIME NULL AFTER `ultima_fecha_compra`;



  ALTER TABLE `san_sebastianbd`.`ventas` 
DROP COLUMN `sub_total`,
CHANGE COLUMN `iva` `adeudo_restante` DOUBLE NULL DEFAULT NULL AFTER `adeudo_total`,
CHANGE COLUMN `total` `monto_pagado` DOUBLE NULL DEFAULT NULL ,
CHANGE COLUMN `saldo` `adeudo_total` DOUBLE NULL DEFAULT NULL ;


ALTER TABLE `san_sebastianbd`.`detalle_ventas` 
ADD COLUMN `total_pagado` FLOAT NULL AFTER `total`,
ADD COLUMN `restante` DOUBLE NULL AFTER `total_pagado`;


ALTER TABLE `san_sebastianbd`.`detalle_ventas` 
ADD COLUMN `id_estatus_compra` INT NULL AFTER `id_pedido`;



ALTER TABLE `san_sebastianbd`.`detalle_ventas` 
ADD COLUMN `id_usuario` INT(11) NULL AFTER `restante`,
ADD COLUMN `fecha` DATETIME NULL AFTER `id_usuario`,
ADD COLUMN `comentarios` VARCHAR(255) NULL AFTER `fecha`;


ALTER TABLE `san_sebastianbd`.`detalle_ventas` 
DROP COLUMN `id_estatus_compra`;


CREATE TABLE `san_sebastianbd`.`pagos_clientes` (
  `idPago` DOUBLE NOT NULL,
  `ventaId` VARCHAR(45) NULL,
  `metodoId` INT NULL,
  `monto` DOUBLE NULL,
  `fechaPago` DATETIME NULL,
  `provedorId` INT NULL,
  `activo` INT NULL,
  `concepto` VARCHAR(60) NULL,
  PRIMARY KEY (`idPago`));


ALTER TABLE `san_sebastianbd`.`ventas` 
CHANGE COLUMN `adeudo_restante` `adeudo_restante` DECIMAL(10,2) NULL DEFAULT NULL ;


ALTER TABLE `san_sebastianbd`.`ventas` 
ADD COLUMN `isPaid` INT(11) NULL DEFAULT '0' AFTER `adeudo_restante`;


DROP TABLE `san_sebastianbd`.`pagos_clientes`;

CREATE TABLE `san_sebastianbd`.`pagos_clientes` (
  `idPago` INT NOT NULL AUTO_INCREMENT,
  `ventaId` INT NULL,
  `metodoId` INT NULL,
  `monto` DECIMAL(8,2) NULL,
  `fechaPago` DATETIME NULL,
  `provedorId` INT NULL,
  `activo` INT NULL,
  `concepto` VARCHAR(60) NULL,
  PRIMARY KEY (`idPago`));


ALTER TABLE `san_sebastianbd`.`pagos_clientes` 
CHANGE COLUMN `activo` `activo` INT(11) NULL DEFAULT '0' ;



ALTER TABLE `san_sebastianbd`.`pagos_clientes` 
CHANGE COLUMN `monto` `monto` DOUBLE NULL DEFAULT NULL ;


ALTER TABLE `san_sebastianbd`.`detalle_ventas` 
CHANGE COLUMN `id_pedido` `id_embarque` INT(11) NULL DEFAULT NULL ;


ALTER TABLE `san_sebastianbd`.`detalle_ventas` 
CHANGE COLUMN `id_detalle_ventas` `id` INT(11) NOT NULL AUTO_INCREMENT ;



ALTER TABLE `san_sebastianbd`.`pagos_clientes` 
CHANGE COLUMN `provedorId` `clienteId` INT(11) NULL DEFAULT NULL ;


ALTER TABLE `san_sebastianbd`.`ventas` 
CHANGE COLUMN `adeudo_total` `adeudo_total` DOUBLE NULL DEFAULT NULL AFTER `ultima_fecha_pago`;


/* 11 07 -2023 */
ALTER TABLE `san_sebastianbd`.`ventas` 
CHANGE COLUMN `monto_pagado` `monto_pagado` DOUBLE NULL DEFAULT 0 ;


/*12- 07 - 2023*/
ALTER TABLE `san_sebastianbd`.`ventas` 
DROP COLUMN `ultima_fecha_pago`,
CHANGE COLUMN `ultima_fecha_compra` `fecha_compra` DATETIME NULL DEFAULT NULL ;


/* 17 - 07 - 2023 */
ALTER TABLE `san_sebastianbd`.`productos` 
CHANGE COLUMN `cantidad` `cantidad` DECIMAL(10,2) NULL DEFAULT NULL ;

ALTER TABLE `san_sebastianbd`.`productos` 
DROP COLUMN `descrip_pro_interna`;

/* 24 - 07 - 2023 */
ALTER TABLE `san_sebastianbd`.`cat_contactos` 
ADD COLUMN `comentario` VARCHAR(150) NULL AFTER `id_cliente`;


ALTER TABLE `san_sebastianbd`.`movimineto_embarque` 
ADD COLUMN `aGranel` FLOAT NULL AFTER `idEmbarque`;
 
/* 28 - 07 - 2023 */
CREATE TABLE `san_sebastianbd`.`ventas_clientes` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `idCliente` INT NULL,
  `fechaUltimaVenta` DATETIME NULL,
  `embarquesxCobrar` INT NULL,
  PRIMARY KEY (`id`));

ALTER TABLE `san_sebastianbd`.`embarques` 
ADD COLUMN `kgPorCobrar` FLOAT NULL AFTER `lote`;

ALTER TABLE `san_sebastianbd`.`ventas` 
DROP COLUMN `id_embarque`;

ALTER TABLE `san_sebastianbd`.`ventas` 
ADD COLUMN `embarquesPorCobrar` INT NULL AFTER `isPaid`;

ALTER TABLE `san_sebastianbd`.`ventas` 
ADD COLUMN `idCliente` INT NULL AFTER `embarquesPorCobrar`;

/*29-08-2023*/
ALTER TABLE `san_sebastianbd`.`ventas` 
ADD COLUMN `numFactura` INT NULL AFTER `idCliente`,
ADD COLUMN `fechaEstimadaCobro` DATETIME NULL AFTER `numFactura`;

ALTER TABLE `san_sebastianbd`.`embarques` 
CHANGE COLUMN `kgPorCobrar` `kgPorCobrar` VARCHAR(250) NULL DEFAULT NULL ;
