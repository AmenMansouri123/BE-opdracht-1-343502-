-- MySQL dump 10.13  Distrib 9.1.0, for Win64 (x86_64)
--
-- Host: localhost    Database: laravel
-- ------------------------------------------------------
-- Server version	9.1.0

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
-- Table structure for table `allergeen`
--

DROP TABLE IF EXISTS `allergeen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `allergeen` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Naam` varchar(100) NOT NULL,
  `Omschrijving` varchar(250) NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `allergeen`
--

LOCK TABLES `allergeen` WRITE;
/*!40000 ALTER TABLE `allergeen` DISABLE KEYS */;
INSERT INTO `allergeen` VALUES (1,'Gluten','Dit product bevat gluten',_binary '',NULL,'2026-09-12 20:00:19.510812','2026-09-12 20:00:19.510812'),(2,'Gelatine','Dit product bevat gelatine',_binary '',NULL,'2026-09-12 20:00:19.510812','2026-09-12 20:00:19.510812'),(3,'AZO-Kleurstof','Dit product bevat AZO-kleurstoffen',_binary '',NULL,'2026-09-12 20:00:19.510812','2026-09-12 20:00:19.510812'),(4,'Lactose','Dit product bevat lactose',_binary '',NULL,'2026-09-12 20:00:19.510812','2026-09-12 20:00:19.510812'),(5,'Soja','Dit product bevat soja',_binary '',NULL,'2026-09-12 20:00:19.510812','2026-09-12 20:00:19.510812');
/*!40000 ALTER TABLE `allergeen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact`
--

DROP TABLE IF EXISTS `contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Straat` varchar(100) NOT NULL,
  `Huisnummer` int NOT NULL,
  `Postcode` varchar(10) NOT NULL,
  `Stad` varchar(100) NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact`
--

LOCK TABLES `contact` WRITE;
/*!40000 ALTER TABLE `contact` DISABLE KEYS */;
INSERT INTO `contact` VALUES (1,'Van Gilslaan',34,'1045CB','Hilvarenbeek',_binary '',NULL,'2026-11-20 13:22:25.513367','2026-11-20 13:22:25.513367'),(2,'Den Dolderpad',2,'1067RC','Utrecht',_binary '',NULL,'2026-11-20 13:22:25.513367','2026-11-20 13:22:25.513367'),(3,'Fredo Raalteweg',257,'1236OP','Nijmegen',_binary '',NULL,'2026-11-20 13:22:25.513367','2026-11-20 13:22:25.513367'),(4,'Bertrand Russellhof',21,'2034AP','Den Haag',_binary '',NULL,'2026-11-20 13:22:25.513367','2026-11-20 13:22:25.513367'),(5,'Leon van Bonstraat',213,'145XC','Lunteren',_binary '',NULL,'2026-11-20 13:22:25.513367','2026-11-20 13:22:25.513367'),(6,'Bea van Lingenlaan',234,'2197FG','Sint Pancras',_binary '',NULL,'2026-11-20 13:22:25.513367','2026-11-20 13:22:25.513367');
/*!40000 ALTER TABLE `contact` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leverancier`
--

DROP TABLE IF EXISTS `leverancier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leverancier` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Naam` varchar(100) NOT NULL,
  `ContactPersoon` varchar(100) NOT NULL,
  `LeverancierNummer` varchar(20) NOT NULL,
  `Mobiel` varchar(20) NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `ContactId` int DEFAULT NULL,
  PRIMARY KEY (`Id`),
  KEY `fk_leverancier_contact` (`ContactId`),
  CONSTRAINT `fk_leverancier_contact` FOREIGN KEY (`ContactId`) REFERENCES `contact` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leverancier`
--

LOCK TABLES `leverancier` WRITE;
/*!40000 ALTER TABLE `leverancier` DISABLE KEYS */;
INSERT INTO `leverancier` VALUES (1,'Venco','Bert van Linge','L1029384719','06-28493827',_binary '',NULL,'2026-09-12 20:00:32.548826','2026-09-12 20:00:32.548826',1),(2,'Astra Sweets','Jasper del Monte','L1029284315','06-39398734',_binary '',NULL,'2026-09-12 20:00:32.548826','2026-09-12 20:00:32.548826',2),(3,'Haribo','Sven Stalman','L1029324748','06-24383291',_binary '',NULL,'2026-09-12 20:00:32.548826','2026-09-12 20:00:32.548826',3),(4,'Basset','Joyce Stelterberg','L1023845773','06-48293823',_binary '',NULL,'2026-09-12 20:00:32.548826','2026-09-12 20:00:32.548826',4),(5,'De Bron','Remco Veenstra','L1023857736','06-34291234',_binary '',NULL,'2026-09-12 20:00:32.548826','2026-09-12 20:00:32.548826',5),(8,'Quality Street','Johan Nooij','L1029234586','06-23458456',_binary '',NULL,'2026-11-01 14:05:41.476865','2026-11-01 14:05:41.476865',6);
/*!40000 ALTER TABLE `leverancier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `magazijn`
--

DROP TABLE IF EXISTS `magazijn`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `magazijn` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `ProductId` int NOT NULL,
  `VerpakkingsEenheid` decimal(5,2) NOT NULL,
  `AantalAanwezig` int DEFAULT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  KEY `FK_Magazijn_Product` (`ProductId`),
  CONSTRAINT `FK_Magazijn_Product` FOREIGN KEY (`ProductId`) REFERENCES `product` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `magazijn`
--

LOCK TABLES `magazijn` WRITE;
/*!40000 ALTER TABLE `magazijn` DISABLE KEYS */;
INSERT INTO `magazijn` VALUES (1,1,5.00,523,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-11-01 15:13:26.156392'),(2,2,2.50,400,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(3,3,5.00,1,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(4,4,1.00,800,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(5,5,3.00,234,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(6,6,2.00,345,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(7,7,1.00,795,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(8,8,10.00,233,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(9,9,2.50,123,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(10,10,3.00,NULL,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(11,11,2.00,367,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(12,12,1.00,467,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418'),(13,13,5.00,20,_binary '',NULL,'2026-09-12 20:00:46.925418','2026-09-12 20:00:46.925418');
/*!40000 ALTER TABLE `magazijn` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Naam` varchar(100) NOT NULL,
  `Barcode` varchar(20) NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `Verpakkingseenheid` varchar(100) DEFAULT NULL,
  `Artikelomschrijving` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (1,'Mintnopjes','8719587231278',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Snoep'),(2,'Schoolkrijt','8719587326713',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Doos','Schoolkrijt snoep'),(3,'Honingdrop','8719587327836',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Honingdrop'),(4,'Zure Beren','8719587321441',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Zure snoep'),(5,'Cola Flesjes','8719587321237',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Fles','Cola snoep'),(6,'Turtles','8719587322245',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Chocolade snoep'),(7,'Witte Muizen','8719587328256',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Snoepmuizen'),(8,'Reuzen Slangen','8719587325641',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Snoepslangen'),(9,'Zoute Rijen','8719587322739',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Zoute drop'),(10,'Winegums','8719587327527',_binary '\0',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Winegums'),(11,'Drop Munten','8719587322345',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Drop munten'),(12,'Kruis Drop','8719587322265',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Drop'),(13,'Zoute Ruitjes','8719587323256',_binary '',NULL,'2026-09-12 19:59:56.391261','2026-09-12 19:59:56.391261','Zak','Zoute drop');
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productperallergeen`
--

DROP TABLE IF EXISTS `productperallergeen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productperallergeen` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `ProductId` int NOT NULL,
  `AllergeenId` int NOT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  KEY `FK_ProductPerAllergeen_Product` (`ProductId`),
  KEY `FK_ProductPerAllergeen_Allergeen` (`AllergeenId`),
  CONSTRAINT `FK_ProductPerAllergeen_Allergeen` FOREIGN KEY (`AllergeenId`) REFERENCES `allergeen` (`Id`),
  CONSTRAINT `FK_ProductPerAllergeen_Product` FOREIGN KEY (`ProductId`) REFERENCES `product` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productperallergeen`
--

LOCK TABLES `productperallergeen` WRITE;
/*!40000 ALTER TABLE `productperallergeen` DISABLE KEYS */;
INSERT INTO `productperallergeen` VALUES (1,1,2,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(2,1,1,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(3,1,3,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(4,3,4,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(5,6,5,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(6,9,2,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(7,9,5,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(8,10,2,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(9,12,4,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(10,13,1,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(11,13,4,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538'),(12,13,5,_binary '',NULL,'2026-09-12 20:00:59.783538','2026-09-12 20:00:59.783538');
/*!40000 ALTER TABLE `productperallergeen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productperleverancier`
--

DROP TABLE IF EXISTS `productperleverancier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productperleverancier` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `LeverancierId` int NOT NULL,
  `ProductId` int NOT NULL,
  `DatumLevering` date NOT NULL,
  `Aantal` int NOT NULL,
  `DatumEerstVolgendeLevering` date DEFAULT NULL,
  `IsActief` bit(1) NOT NULL DEFAULT b'1',
  `Opmerking` varchar(250) DEFAULT NULL,
  `DatumAangemaakt` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `DatumGewijzigd` datetime(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`Id`),
  KEY `FK_ProductPerLeverancier_Leverancier` (`LeverancierId`),
  KEY `FK_ProductPerLeverancier_Product` (`ProductId`),
  CONSTRAINT `FK_ProductPerLeverancier_Leverancier` FOREIGN KEY (`LeverancierId`) REFERENCES `leverancier` (`Id`),
  CONSTRAINT `FK_ProductPerLeverancier_Product` FOREIGN KEY (`ProductId`) REFERENCES `product` (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productperleverancier`
--

LOCK TABLES `productperleverancier` WRITE;
/*!40000 ALTER TABLE `productperleverancier` DISABLE KEYS */;
INSERT INTO `productperleverancier` VALUES (1,1,1,'2026-10-19',23,'2026-10-29',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-10-19 13:37:42.000000'),(2,1,1,'2026-11-01',21,'2026-11-01',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-11-01 15:13:26.156508'),(3,1,2,'2024-10-09',12,'2024-10-16',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(4,1,3,'2024-10-10',11,'2024-10-17',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(5,2,4,'2024-10-14',16,'2024-10-21',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(6,2,4,'2024-10-21',23,'2024-10-28',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(7,2,5,'2024-10-14',45,'2024-10-21',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(8,2,6,'2024-10-14',30,'2024-10-21',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(9,3,7,'2024-10-12',12,'2024-10-19',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(10,3,7,'2024-10-19',23,'2024-10-26',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(11,3,8,'2024-10-10',12,'2024-10-17',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(12,3,9,'2024-10-11',1,'2024-10-18',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(13,4,10,'2024-10-16',24,'2024-10-30',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(14,5,11,'2024-10-10',47,'2024-10-17',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(15,5,11,'2024-10-19',60,'2024-10-26',_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(16,5,12,'2024-10-11',45,NULL,_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492'),(17,5,13,'2024-10-12',23,NULL,_binary '',NULL,'2026-09-12 20:01:19.190492','2026-09-12 20:01:19.190492');
/*!40000 ALTER TABLE `productperleverancier` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'laravel'
--
/*!50003 DROP PROCEDURE IF EXISTS `GetAvailableTickets` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetAvailableTickets`()
BEGIN
    SELECT
        id,
        name,
        description,
        price,
        quantity
    FROM tickets
    WHERE quantity > 0
    ORDER BY price ASC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `GetGeleverdeProducten` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetGeleverdeProducten`(
    IN p_LeverancierId INT
)
BEGIN
    SELECT
        p.Id,
        p.Naam,
        m.VerpakkingsEenheid,
        m.AantalAanwezig,
        MAX(ppl.DatumLevering) AS LaatsteLevering
    FROM productperleverancier AS ppl
    INNER JOIN product AS p
        ON ppl.ProductId = p.Id
    LEFT JOIN magazijn AS m
        ON p.Id = m.ProductId
    WHERE ppl.LeverancierId = p_LeverancierId
    GROUP BY
        p.Id,
        p.Naam,
        m.VerpakkingsEenheid,
        m.AantalAanwezig
    ORDER BY m.AantalAanwezig DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `GetLeveranciersOverzicht` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetLeveranciersOverzicht`()
BEGIN
    SELECT
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel,
        COUNT(DISTINCT ppl.ProductId) AS AantalProducten
    FROM leverancier AS l
    LEFT JOIN productperleverancier AS ppl
        ON l.Id = ppl.LeverancierId
    GROUP BY
        l.Id,
        l.Naam,
        l.ContactPersoon,
        l.LeverancierNummer,
        l.Mobiel
    ORDER BY AantalProducten DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `VoegNieuweLeveringToe` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = '' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `VoegNieuweLeveringToe`(
    IN p_LeverancierId INT,
    IN p_ProductId INT,
    IN p_Aantal INT,
    IN p_DatumEerstVolgendeLevering DATE
)
BEGIN
    DECLARE v_IsActief BIT(1);
    DECLARE v_LeveringId INT;
    DECLARE v_MagazijnId INT;
    DECLARE v_Gevonden BOOLEAN DEFAULT TRUE;

    DECLARE CONTINUE HANDLER FOR NOT FOUND
        SET v_Gevonden = FALSE;

    START TRANSACTION;

    SELECT IsActief
    INTO v_IsActief
    FROM product
    WHERE Id = p_ProductId
    FOR UPDATE;

    IF NOT v_Gevonden THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Product bestaat niet';
    END IF;

    SET v_Gevonden = TRUE;

    SELECT Id
    INTO v_LeveringId
    FROM productperleverancier
    WHERE LeverancierId = p_LeverancierId
      AND ProductId = p_ProductId
    ORDER BY Id DESC
    LIMIT 1
    FOR UPDATE;

    IF NOT v_Gevonden THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Leverancier levert dit product niet';
    END IF;

    IF v_IsActief = b'0' THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Product is niet actief';
    END IF;

    IF p_Aantal IS NULL OR p_Aantal <= 0
       OR p_DatumEerstVolgendeLevering IS NULL THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Ongeldige leveringsgegevens';
    END IF;

    SET v_Gevonden = TRUE;

    SELECT Id
    INTO v_MagazijnId
    FROM magazijn
    WHERE ProductId = p_ProductId
    LIMIT 1
    FOR UPDATE;

    IF NOT v_Gevonden THEN
        ROLLBACK;
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Geen magazijnrecord gevonden';
    END IF;

    UPDATE magazijn
    SET AantalAanwezig = COALESCE(AantalAanwezig, 0) + p_Aantal,
        DatumGewijzigd = NOW(6)
    WHERE Id = v_MagazijnId;

    UPDATE productperleverancier
    SET DatumLevering = CURDATE(),
        DatumEerstVolgendeLevering = p_DatumEerstVolgendeLevering,
        DatumGewijzigd = NOW(6)
    WHERE Id = v_LeveringId;

    COMMIT;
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

-- Dump completed on 2026-11-28 20:46:25
