-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: baseball_01
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `baseball_01`
--

CREATE DATABASE IF NOT EXISTS `baseball_01`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `baseball_01`;

--
-- Table structure for table `baseball_players`
--

DROP TABLE IF EXISTS `baseball_players`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `baseball_players` (
  `player_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `position` varchar(30) NOT NULL,
  `jersey_number` int NOT NULL,
  `batting_average` decimal(4,3) NOT NULL,
  `home_runs` int NOT NULL,
  PRIMARY KEY (`player_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `baseball_players`
--

LOCK TABLES `baseball_players` WRITE;
/*!40000 ALTER TABLE `baseball_players` DISABLE KEYS */;
INSERT INTO `baseball_players` VALUES (1,'Jack','Wilson','Pitcher',12,0.275,2),(2,'Luke','Anderson','Catcher',7,0.310,5),(3,'Ryan','Johnson','First Base',24,0.350,8),(4,'Tyler','Smith','Second Base',4,0.295,3),(5,'Jake','Brown','Third Base',15,0.320,6),(6,'Cole','Davis','Shortstop',2,0.340,4),(7,'Drew','Miller','Left Field',18,0.285,3),(8,'Ben','Taylor','Center Field',9,0.330,5),(9,'Alex','Moore','Right Field',21,0.305,7),(10,'Max','Clark','Pitcher',11,0.260,1),(11,'Brady','Heinz','Pitcher',12,0.530,10);
/*!40000 ALTER TABLE `baseball_players` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-20  8:51:46
