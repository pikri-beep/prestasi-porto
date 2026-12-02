-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: prespor
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `portofolio`
--

DROP TABLE IF EXISTS `portofolio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `portofolio` (
  `id_portofolio` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `nisn` varchar(10) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `kelas` varchar(25) DEFAULT NULL,
  `pas_foto` mediumblob DEFAULT NULL,
  `portofolio` text NOT NULL,
  `bukti_portofolio` text NOT NULL,
  `status` enum('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  `deskripsi` text DEFAULT NULL,
  PRIMARY KEY (`id_portofolio`),
  KEY `fk_portofolio_users` (`id_user`),
  CONSTRAINT `fk_portofolio_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `portofolio`
--

LOCK TABLES `portofolio` WRITE;
/*!40000 ALTER TABLE `portofolio` DISABLE KEYS */;
INSERT INTO `portofolio` VALUES (2,3,'102030405','Ahmad Fikry','XI PPLG','uploads/foto_profil/foto_6aeec09a6ef5a.jpg','Sistem','uploads/portofolio/porto_6aef3f24dd2b4.jpg','diterima',''),(3,6,'1234567897','Feyoland','XI TJKT','uploads/foto_profil/foto_6af2b92649aee.jpg','Audioplayer','https://github.com/pikri-beep/audioplayer.git','diterima','Audioplayer'),(4,6,'1234567897','Feyoland','XI TJKT','uploads/foto_profil/foto_6af2b92649aee.jpg','cek','2e123214241','pending','asdfa fxzcasdfasfdas'),(10,5,'0203040506','Rafa Fadhillah','XI PPLG','uploads/foto_profil/foto_6aef0bfb3f980.jpg','cek','https://github.com/pikri-beep/audioplayer.git','diterima','asdfghjk');
/*!40000 ALTER TABLE `portofolio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prestasi`
--

DROP TABLE IF EXISTS `prestasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prestasi` (
  `id_prestasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `nisn` varchar(10) DEFAULT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `kelas` varchar(25) DEFAULT NULL,
  `pas_foto` mediumblob DEFAULT NULL,
  `prestasi` varchar(200) NOT NULL,
  `bukti_prestasi` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id_prestasi`),
  KEY `fk_prestasi_users` (`id_user`),
  CONSTRAINT `fk_prestasi_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prestasi`
--

LOCK TABLES `prestasi` WRITE;
/*!40000 ALTER TABLE `prestasi` DISABLE KEYS */;
INSERT INTO `prestasi` VALUES (1,3,'102030405','Ahmad Fikry','XI PPLG','uploads/foto_profil/foto_6aeec09a6ef5a.jpg','Juara 1','uploads/bukti_prestasi/prestasi_6aeec3946bebd.jpg','2026-11-17','diterima'),(2,6,'1234567897','Feyoland','XI TJKT','uploads/foto_profil/foto_6af2b92649aee.jpg','Juara 2 SIC','uploads/bukti_prestasi/prestasi_6af2fd8fbaac5.png','2026-11-17','diterima'),(3,6,'1234567897','Feyoland','XI TJKT','uploads/foto_profil/foto_6af2b92649aee.jpg','Typo','uploads/bukti_prestasi/prestasi_6af2fe4fc042b.png','2026-11-18','ditolak'),(6,3,'102030405','Ahmad Fikry','XI PPLG','uploads/foto_profil/foto_6aeec09a6ef5a.jpg','Juara 1 mantap2','uploads/bukti_prestasi/prestasi_6af41031656a0.png','2026-11-24','diterima'),(7,3,'102030405','Ahmad Fikry','XI PPLG','uploads/foto_profil/foto_6aeec09a6ef5a.jpg','Juara 2 mantap2','uploads/bukti_prestasi/prestasi_6af5369c53a0d.jpg','2026-11-09','diterima'),(8,5,'0203040506','Rafa Fadhillah','XI PPLG','uploads/foto_profil/foto_6aef0bfb3f980.jpg','Juara 2 SIC','uploads/bukti_prestasi/prestasi_6b0e57e5caec0.png','2026-12-16','ditolak');
/*!40000 ALTER TABLE `prestasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nisn` varchar(10) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `kelas` varchar(25) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `gmail` varchar(100) NOT NULL,
  `pas_foto` mediumblob DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `roles` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `nisn` (`nisn`),
  UNIQUE KEY `gmail` (`gmail`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'1234567890','rafa','admin','jalan admin','admin@gamil.com','','$2y$10$Ua3CeeAKKZUntdmH9bgLEuo3xT7lW8STPHQooT.GMwmNJNrvdqDC.','admin'),(3,'102030405','Ahmad Fikry','XI PPLG','jL RAJAWALI','apalaginamanya123@gmail.com','uploads/foto_profil/foto_6aeec09a6ef5a.jpg','$2y$10$wj4CTAw.fsOoTntl4t2ya.xDymO0w8PSND0nHuOry5NKKc4K8hNvS','user'),(4,'1234567898','Fauzan Zuhri','X PPLG','Jl Jalan dengan sepatu roda ku','npcxyforyou@gmail.com','uploads/foto_profil/foto_6aef072d5080e.jpg','$2y$10$ZfNN51xBzX0d./WJNCzw3eYAZv4ySf2OsSLD3swQp25y7w0rdSHe6','user'),(5,'0203040506','Rafa Fadhillah','XI PPLG','Jl pematang','fastgamingid8@gmail.com','uploads/foto_profil/foto_6aef0bfb3f980.jpg','$2y$10$9OIFzmOdedKY.eAWsVjDIOpSJzBKjuC/EyOtS4NN7akDBeYx4UTKG','user'),(6,'1234567897','Feyoland Obrian','XI TJKT','Jl Betungan','feyoland@gmail.com','uploads/foto_profil/foto_6af2b92649aee.jpg','$2y$10$kf986AD207LZ/GJIVVv.5OOKLmU23ebnncyF/xSY4/5HkO8OZqZoS','user'),(9,'1234567895','Muhammad Rafa Fadhillah','XI PPLG','Pematang Gubernur','rafafadhillah1307@gmail.com','uploads/foto_profil/foto_6af5379a4cbfa.jpg','$2y$10$O2gLroEMIlj0iLRe6.LAgeV1WkOhjo/s//DL4hLOuzd.vez5rvHLu','user');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'prespor'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01 20:31:35
