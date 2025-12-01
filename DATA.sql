-- MariaDB dump 10.19  Distrib 10.4.24-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: recette_db
-- ------------------------------------------------------
-- Server version	10.4.24-MariaDB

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
-- Table structure for table `commentaires`
--

DROP TABLE IF EXISTS `commentaires`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `commentaires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `recette_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `recette_id` (`recette_id`),
  CONSTRAINT `commentaires_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `commentaires_ibfk_2` FOREIGN KEY (`recette_id`) REFERENCES `recettes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `commentaires`
--

LOCK TABLES `commentaires` WRITE;
/*!40000 ALTER TABLE `commentaires` DISABLE KEYS */;
INSERT INTO `commentaires` VALUES (2,8,2,'lll','2025-07-19 12:55:39');
/*!40000 ALTER TABLE `commentaires` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `likes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `recette_id` int(11) NOT NULL,
  `is_like` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`recette_id`),
  KEY `recette_id` (`recette_id`),
  CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE,
  CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`recette_id`) REFERENCES `recettes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `likes`
--

LOCK TABLES `likes` WRITE;
/*!40000 ALTER TABLE `likes` DISABLE KEYS */;
INSERT INTO `likes` VALUES (1,2,2,1,'2025-07-15 23:01:11'),(4,3,2,1,'2025-07-15 23:08:48'),(11,3,6,1,'2025-07-16 00:09:12'),(13,8,2,1,'2025-07-19 02:38:54'),(14,3,15,1,'2025-07-19 14:47:26'),(15,2,6,1,'2025-12-01 15:30:25');
/*!40000 ALTER TABLE `likes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recettes`
--

DROP TABLE IF EXISTS `recettes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recettes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('entrée','plat','dessert','autre') DEFAULT 'autre',
  `prep_time` int(11) DEFAULT NULL,
  `difficulty` enum('facile','moyen','difficile') DEFAULT 'facile',
  `ingredients` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`ingredients`)),
  `steps` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`steps`)),
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `recettes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recettes`
--

LOCK TABLES `recettes` WRITE;
/*!40000 ALTER TABLE `recettes` DISABLE KEYS */;
INSERT INTO `recettes` VALUES (2,2,'riz gras kj','kkkkk','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\",\"ajouter le riz\"]','[\"user_6876c9086446f8.55494300.jpeg\"]','[\"vegan l\"]','2025-07-15 21:32:56','2025-07-15 21:32:56'),(6,3,'riz gras','lml','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_6876e2571671e3.50657552.jpeg\"]','[\"vegan\"]','2025-07-15 23:20:55','2025-07-15 23:20:55'),(11,3,'riz gras','smklsjkldslkdls,dlkslkdls:kdlskd\r\n','dessert',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687af957481a90.16513543.jpeg\"]','[\"vegan\"]','2025-07-19 01:48:07','2025-07-19 01:48:07'),(12,3,'salade mange','jkrhfkjalqzl','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687ba9e888bea8.06956489.jpeg\"]','[\"vegan\"]','2025-07-19 14:21:28','2025-07-19 14:21:28'),(13,3,'salade mange','ljkhjgbjhnk;k','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687baa2041a7f3.68631191.jpeg\"]','[\"vegan\"]','2025-07-19 14:22:24','2025-07-19 14:22:24'),(14,3,'salade mange','jkjhfjkk','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687baa4d3ff6d2.36865875.jpeg\"]','[\"vegan\"]','2025-07-19 14:23:09','2025-07-19 14:23:09'),(15,3,'chocolat','fklddldfklk','dessert',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687baa9b64f769.67230944.jpeg\"]','[\"vegan\"]','2025-07-19 14:24:27','2025-07-19 14:24:27'),(16,3,'chocolat','kjljmlmkjkhj','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687baae5501948.58836469.jpeg\"]','[\"vegan\"]','2025-07-19 14:25:41','2025-07-19 14:25:41'),(17,3,'chocolat','jklmkjlhghgjk','dessert',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687bab07d83b73.47469791.jpeg\"]','[\"vegan\"]','2025-07-19 14:26:15','2025-07-19 14:26:15'),(18,3,'riz gras','sjndlk;,ms;ns,dbns;;s','plat',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687bad47ec94b4.52162578.jpeg\"]','[\"vegan\"]','2025-07-19 14:35:51','2025-07-19 14:35:51'),(19,3,'riz gras','fmlfdm,lgmddmlf','plat',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687bad8c730fa5.98881177.jpeg\"]','[\"vegan\"]','2025-07-19 14:37:00','2025-07-19 14:37:00'),(20,3,'riz gras','fklglfkfkl','entrée',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687badb0da1128.40138715.jpeg\"]','[\"vegan\"]','2025-07-19 14:37:36','2025-07-19 14:37:36'),(21,3,'riz gras','kjjljkhgjhjk','plat',50,'facile','[[\"huile\",\"2 litres\"]]','[\"boullir l\'eau\"]','[\"user_687bae9f5f4a27.39734730.jpeg\"]','[\"vegan\"]','2025-07-19 14:41:35','2025-07-19 14:41:35');
/*!40000 ALTER TABLE `recettes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `role` enum('user','moderator','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilisateurs`
--

LOCK TABLES `utilisateurs` WRITE;
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;
INSERT INTO `utilisateurs` VALUES (2,'diallo@gmail.com','$2y$10$dex.Zkd6XGAbmseC4hz0/uQQOFoPkRRAGlx4wuW5OLBjs8JAiL52e','Diallo','user_68769e892ef128.64877592.jpeg','skkssksdhd','user','2025-07-15 18:31:37'),(3,'ismaila@gmail.com','$2y$10$m.n2Oy2A3LetIZugyofX8uQYcThowDNPoI22C9V6.mmSIUlujHXxS','Ismaila','user_6876df3530a790.17332325.jpeg','lkjhhjhgdfghj','user','2025-07-15 23:07:33'),(4,'amina@gmail.com','$2y$10$mrXn1u.RjaehH0981ohA6O.AsjuFmKRlcCk/guvE2oL9NBVTbVSRa','Amina','user_687ab565a34a57.87492493.jpeg','Je suis passionné par la cuisine africaine.','user','2025-07-18 20:58:13'),(5,'rachida@gmail.com','$2y$10$JrhFEky98RFmBouVqs8GJubaUS5w79j.egzujwwx5UzCBljCNoJy.','Rachida','user_687ab58c032326.98727788.jpeg','Je suis passionné par la cuisine africaine.','user','2025-07-18 20:58:52'),(6,'lamine@gmail.com','$2y$10$s8BcLl/Sx4D1EmGvHMRl6Ob7sRgufJNtbCWzpAHhyjjh14O9YbNqi','Lamine','user_687ab68eb157a7.01151848.jpeg','Je suis passionné par la cuisine africaine.','user','2025-07-18 21:03:10'),(7,'diko@gmail.com','$2y$10$4TztbFOxCZ8I6vxYwUelWe6gZJlBQsbYnA6bIFScgUFu4S4FOgM5W','Diko','user_687ab6b86c3841.29060459.jpeg','Je suis passionné par la cuisine africaine.','user','2025-07-18 21:03:52'),(8,'ousmane@gmail.com','$2y$10$g2tzcSy0DtIUhQmJ9ILFFu/MF9j.QdYsCctmhzT5MRw2hwhi/d1em','Ousmane','user_687ab6ddf21f28.75777710.jpeg','Je suis passionné par la cuisine africaine.','user','2025-07-18 21:04:30');
/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-01 16:20:29
