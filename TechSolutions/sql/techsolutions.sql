-- NOTE : sauvegarde de la base techsolutions (3 tables : contenu, messages, utilisateurs).
-- Les lignes /*!... */ sont des réglages automatiques de l'export, à ne pas modifier.
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.16-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: techsolutions
-- ------------------------------------------------------
-- Server version	10.11.16-MariaDB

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
-- Current Database: `techsolutions`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `techsolutions` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */; -- Crée la base techsolutions (si absente)

USE `techsolutions`; -- Utilise la base techsolutions

--
-- Table structure for table `contenu`
--

DROP TABLE IF EXISTS `contenu`; -- Supprime la table si elle existe déjà
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contenu` ( -- Table des textes modifiables du site
  `id` int(11) NOT NULL AUTO_INCREMENT, -- Numéro unique, automatique
  `cle` varchar(50) NOT NULL, -- Nom du texte (ex : accueil_entreprise)
  `texte` text NOT NULL, -- Contenu du texte
  PRIMARY KEY (`id`), -- Clé primaire : identifie chaque ligne
  UNIQUE KEY `cle` (`cle`) -- Nom du texte (ex : accueil_entreprise)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci; -- Fin de la table (moteur InnoDB, UTF-8)
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contenu`
--

LOCK TABLES `contenu` WRITE; -- Verrouille la table pendant l'insertion
/*!40000 ALTER TABLE `contenu` DISABLE KEYS */;
INSERT INTO `contenu` VALUES -- Ajoute les données de départ
(1,'accueil_entreprise','TechSolutions est une entreprise de service numérique, qui accompagne les petites entreprises de la région de Brive dans la gestion de leur informatique : installation, maintenance, sauvegarde et assistance.'); -- Texte de la page d'accueil
/*!40000 ALTER TABLE `contenu` ENABLE KEYS */;
UNLOCK TABLES; -- Déverrouille la table

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`; -- Supprime la table si elle existe déjà
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` ( -- Table des messages du formulaire de contact
  `id` int(11) NOT NULL AUTO_INCREMENT, -- Numéro unique, automatique
  `nom` varchar(100) NOT NULL, -- Nom de la personne qui écrit
  `email` varchar(150) NOT NULL, -- Adresse e-mail
  `message` text NOT NULL, -- Texte du message
  `date_envoi` datetime NOT NULL DEFAULT current_timestamp(), -- Date d'envoi, remplie automatiquement
  PRIMARY KEY (`id`) -- Clé primaire : identifie chaque ligne
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci; -- Fin de la table (moteur InnoDB, UTF-8)
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE; -- Verrouille la table pendant l'insertion
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES; -- Déverrouille la table

--
-- Table structure for table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`; -- Supprime la table si elle existe déjà
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilisateurs` ( -- Table des comptes
  `id` int(11) NOT NULL AUTO_INCREMENT, -- Numéro unique, automatique
  `identifiant` varchar(30) NOT NULL, -- Identifiant de connexion
  `mot_de_passe` varchar(255) NOT NULL, -- Empreinte du mot de passe (jamais en clair)
  `prenom` varchar(50) NOT NULL, -- Prénom
  `nom` varchar(50) NOT NULL, -- Nom
  `service` varchar(50) NOT NULL, -- Service de l'entreprise
  `role` varchar(10) NOT NULL, -- Rôle : admin ou salarie
  PRIMARY KEY (`id`), -- Clé primaire : identifie chaque ligne
  UNIQUE KEY `identifiant` (`identifiant`) -- Identifiant de connexion
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci; -- Fin de la table (moteur InnoDB, UTF-8)
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilisateurs`
--

LOCK TABLES `utilisateurs` WRITE; -- Verrouille la table pendant l'insertion
/*!40000 ALTER TABLE `utilisateurs` DISABLE KEYS */;
INSERT INTO `utilisateurs` VALUES -- Ajoute les données de départ
(1,'mdurand','$2y$10$8efjRCz/DQeIi.6TCqPPiO8crX84acHbKe5wGV3T7BUlzpMe9hxWW','Martin','Durand','Informatique','admin'),  -- Martin Durand : ADMIN, service Informatique (login : mdurand)
(2,'jmoreau','$2y$10$1IFUf30NlciWsBb8xFLg9.kTYUnMTqP0FaDi.KjUy7Y25CPXf8TuC','Julie','Moreau','Accueil','salarie'),  -- Julie Moreau : salariée, service Accueil (login : jmoreau)
(3,'kbenali','$2y$10$UO.SaAKfiqvt2W8mp1D/p.27S8WG8z3JwLhxp4nF5GenoAkGJdAgy','Karim','Benali','Comptabilité','salarie'),  -- Karim Benali : salarié, service Comptabilité (login : kbenali)
(4,'lpetit','$2y$10$NJIWyOzQtnhvcv2mGg5QSu8tHELE9eLAu3stQZsDG7snVsZa3H8ta','Lucas','Petit','Technique','salarie'),  -- Lucas Petit : salarié, service Technique (login : lpetit)
(5,'sgarcia','$2y$10$wzb3foPXxWIwXVfeKFfoFe36ZfvudcSMGGCvWeXyNEF/p6zp7CVt2','Sofia','Garcia','Technique','salarie'),  -- Sofia Garcia : salariée, service Technique (login : sgarcia)
(6,'tleroy','$2y$10$DrqrZQW59A.pw1MjyXbUyOKy4Zrlu9ANcn0H8uIB52QHoVlaLxBI6','Thomas','Leroy','Technique','salarie'),  -- Thomas Leroy : salarié, service Technique (login : tleroy)
(7,'cfontaine','$2y$10$70dy1amCh9Jiv9Vn7KkNbeDHqZvojxg.U1OYq2HqUPZUrHfuVcYYW','Camille','Fontaine','Commercial','salarie'),  -- Camille Fontaine : salarié(e), service Commercial (login : cfontaine)
(8,'nrousseau','$2y$10$YhRrClnD4ZYuOtgkEwLCreoE/oGIbe6AFr58Q21flkw7Up8Nm2jBa','Nadia','Rousseau','Commercial','salarie');  -- Nadia Rousseau : salariée, service Commercial (login : nrousseau)
/*!40000 ALTER TABLE `utilisateurs` ENABLE KEYS */;
UNLOCK TABLES; -- Déverrouille la table
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 20:25:04
