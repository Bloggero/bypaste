/*!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.8-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: u749205363_bypaste
-- ------------------------------------------------------
-- Server version	10.11.9-MariaDB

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
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` int(1) NOT NULL COMMENT '0 = inactive 1 = active',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES
(1,55,'Imagen de perfil','<p>Ya es posible cambiar la imagen de tu perfil de ByPaste</p><p>-------------------------------------------------------</p><p>It is now possible to change the image of your ByPaste profile<br></p>',0,'2021-07-21 06:26:35'),
(2,55,'Acortadores','<p>En los próximos días estaremos agregando la opción de acortar los pastes de manera automática. Esto solo es una opción y cada paste podrá ser o no acortado, eso lo eliges tu al crear tus pastes.</p>',0,'2021-08-04 09:24:37'),
(3,55,'Acortadores','<p>Se ha agregado la opción de acortar los pastes. <span style=\"font-size: 1rem;\">Puedes configurar tus acortadores en settings/shorteners: </span><a href=\"https://bypaste.net/member/profile\" style=\"font-family: sans-serif; background-color: rgb(255, 255, 255); font-size: 1rem; font-weight: 400;\">https://bypaste.net/member/profile</a></p><p><a href=\"https://bypaste.net/member/profile\"></a></p><p>Actualmente solo se han ingresado 3 acortadores, si quieres que tu acortador favorito esté disponible <span style=\"font-size: 1rem;\">dinos cual es para agregarlo</span><span style=\"font-size: 1rem;\"> o tienes alguna duda solo </span><a href=\"https://bypaste.net/contact\" style=\"font-family: sans-serif; background-color: rgb(255, 255, 255); font-size: 1rem; font-weight: 400;\">contáctanos</a><span style=\"font-size: 1rem;\"> .</span></p>',0,'2021-08-05 11:08:56'),
(4,55,'Nueva encuesta','<p>Por favor ayúdanos llenando la siguiente encuesta, no tomará mas de 3 minutos y nos ayudarás a mejorar la plataforma.<a href=\"https://forms.gle/utgrrPZAiqYkcyVz5\" target=\"_blank\">https://forms.gle/utgrrPZAiqYkcyVz5</a></p>',0,'2021-08-23 21:59:10'),
(5,55,'Nuevo Acortador','<p>Se ha agregado Zshorte al listado para que pueda ser agregado en tus pastes.</p><p>Puedes agregar tu código api aquí: <a href=\"https://bypaste.net/member/profile\" target=\"_blank\">https://bypaste.net/member/profile</a><a href=\"https://bypaste.net/member/profile\"></a> en Shorteners</p>',0,'2021-10-13 20:11:19'),
(6,55,'Nuevos acortadores disponibles para rotar','<p>Se ha agregado nuevos acortadores (<span style=\"font-size: 1rem;\">mas de 10</span><span style=\"font-size: 1rem;\">) al listado para que pueda ser agregado en tus pastes.</span></p><p>Puedes agregar tu código api aquí: <a href=\"https://bypaste.net/member/profile\" target=\"_blank\">https://bypaste.net/member/profile</a><a href=\"https://bypaste.net/member/profile\"></a> en Shorteners</p>',0,'2022-06-07 17:17:04'),
(7,55,'Shortener','<p>You can use the best shortener <a href=\"https://mitly.us\">MitLy.us</a> and earn money</p><p>Visit: <a href=\"https://mitly.us\">https://mitly.us</a></p>',0,'2022-12-16 16:19:07'),
(8,55,'Encuesta','<p>¡Hola a todos! En ByPaste estamos planeando reconstruir nuestro sitio web desde cero con nuevas tecnologías y funcionalidades. ¡Nos encantaría saber tu opinión al respecto! Por favor, tómate unos minutos para llenar nuestra encuesta y ayudarnos a tomar la mejor decisión para mejorar tu experiencia en nuestro sitio web. ¡Gracias!</p><p><a href=\"https://forms.gle/44yh7jUT6ry1p8JT8\" target=\"_blank\">Encuesta</a></p>',0,'2023-04-21 17:02:32'),
(9,55,'Shortener','<p>You can use the best shortener&nbsp;<a href=\"https://mitly.us/\">MitLy.us</a>&nbsp;and earn money</p><p>Visit:&nbsp;<a href=\"https://mitly.us/\">https://mitly.us</a></p>',1,'2023-11-17 14:58:12');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;

--
-- Table structure for table `options`
--

DROP TABLE IF EXISTS `options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(25) NOT NULL,
  `content` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `options`
--

/*!40000 ALTER TABLE `options` DISABLE KEYS */;
INSERT INTO `options` VALUES
(1,'site_name','ByPaste'),
(2,'site_description','Create and publish text or links. You can use ByPaste to create text online to easily share and store text. online notepad. Take notes online and publish'),
(3,'site_keywords','paste, psates, coorta'),
(4,'email_admin','admin@bypaste.net'),
(5,'activation_by_email','0'),
(6,'captcha_site_key','sssLd3kB0bsR'),
(7,'captcha_secret_key','ssssnD72RYjwm'),
(8,'dominio','https://bypaste.net'),
(9,'active_ssl','1'),
(10,'active_www','0'),
(11,'shorteners','[{\"name\":\"example\",\"status\":\"0\",\"url\":\"https:\\/\\/example.us\\/\"},{\"name\":\"mitly\",\"status\":\"1\",\"url\":\"https:\\/\\/mitly.us\\/\"},{\"name\":\"ouo\",\"status\":\"1\",\"url\":\"http:\\/\\/ouo.io\\/\"},{\"name\":\"adfly\",\"status\":\"1\",\"url\":\"http:\\/\\/adf.ly\\/\"},{\"name\":\"Exe\",\"status\":\"1\",\"url\":\"https:\\/\\/exe.io\\/\"},{\"name\":\"Zshorte\",\"status\":\"1\",\"url\":\"https:\\/\\/zshorte.net\\/\"},{\"name\":\"IcutLink\",\"status\":\"1\",\"url\":\"https:\\/\\/icutlink.com\\/\"},{\"name\":\"CTR\",\"status\":\"1\",\"url\":\"https:\\/\\/ctr.sh\\/\"},{\"name\":\"Cuty\",\"status\":\"0\",\"url\":\"https:\\/\\/cuty.io\\/\"},{\"name\":\"zshort\",\"status\":\"1\",\"url\":\"https:\\/\\/zshort.io\\/\"},{\"name\":\"clk\",\"status\":\"1\",\"url\":\"https:\\/\\/clk.sh\\/\"},{\"name\":\"adshort\",\"status\":\"1\",\"url\":\"https:\\/\\/adshort.link\\/\"},{\"name\":\"tny\",\"status\":\"1\",\"url\":\"https:\\/\\/tny.so\\/\"},{\"name\":\"shrinkme\",\"status\":\"1\",\"url\":\"https:\\/\\/shrinkme.io\\/\"},{\"name\":\"uii\",\"status\":\"1\",\"url\":\"https:\\/\\/uii.io\\/\"},{\"name\":\"fc\",\"status\":\"1\",\"url\":\"https:\\/\\/fc.lc\\/\"},{\"name\":\"linksly\",\"status\":\"1\",\"url\":\"https:\\/\\/linksly.co\\/\"},{\"name\":\"cutwin\",\"status\":\"1\",\"url\":\"https:\\/\\/cutwin.com\\/\"},{\"name\":\"cuturl\",\"status\":\"1\",\"url\":\"https:\\/\\/cuturl.in\\/\"},{\"name\":\"crt\",\"status\":\"1\",\"url\":\"https:\\/\\/crt.im\\/\"},{\"name\":\"shrinkearn\",\"status\":\"1\",\"url\":\"https:\\/\\/shrinkearn.com\\/\"}]');
/*!40000 ALTER TABLE `options` ENABLE KEYS */;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(1) NOT NULL COMMENT '0 = inactive 1 = active',
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES
(1,'Donate','<p>Currently I am only one person who administers and maintains the platform, although it is a complicated job and also involves some expenses, I maintain the platform since I created it myself a few years ago so it remains active for that reason.</p><p>If you like the platform and you would like to contribute you can do it by inviting me for a coffee at any of these cryptocurrency addresses and for me it will be a great pleasure to know that you have liked my work and, although I know that it lacks some features, with your help I will be motivated to improve the platform.</p><p>Nothing more to add.</p><p>Enjoy the platform.</p><p><br></p><p><b>DOGECOIN</b>:&nbsp;DH1Cw4dsipxRNrSuk6bzeWg3X3Kh89RMwJ</p><p><b>BITCOIN</b>:&nbsp;bc1q4tywynjjrezlmcpry8crhn6sh7lx7af6fe9yuj</p><p><b>ETHEREUM</b>:&nbsp;0x496D7089bccb27cd8056B7BafA4FF6329191f2f2</p>','donate',1,'2024-09-10 22:09:38');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;

--
-- Table structure for table `pastes`
--

DROP TABLE IF EXISTS `pastes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pastes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `status` int(11) NOT NULL COMMENT '1 = active 2 = expired 3 = removed',
  `title` varchar(255) NOT NULL,
  `slug` char(10) NOT NULL,
  `content` longtext NOT NULL,
  `commentary` text DEFAULT NULL,
  `bannerImg` text DEFAULT NULL,
  `bannerUrl` text DEFAULT NULL,
  `password` char(60) DEFAULT NULL,
  `expiration` text NOT NULL,
  `list` int(1) NOT NULL COMMENT '0 = private 1 = public',
  `captcha` int(1) NOT NULL COMMENT '0 = no 1 = yes',
  `shortener` int(1) NOT NULL COMMENT '0 = no 1 = yes',
  `report` int(1) NOT NULL,
  `views` int(11) NOT NULL,
  `ip` char(39) NOT NULL,
  `date` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2837 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pastes`
--
/*!40000 ALTER TABLE `pastes` ENABLE KEYS */;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` char(10) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `commentary` text DEFAULT NULL,
  `status` int(1) NOT NULL COMMENT '0 = unsolved 1 = solved',
  `ip` char(39) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;


DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `status` int(11) NOT NULL COMMENT '0 = un verified 1 = active 2 = inactive',
  `role` char(6) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` char(60) NOT NULL,
  `image` text NOT NULL,
  `token` text NOT NULL,
  `activation_key` varchar(255) DEFAULT NULL,
  `info_profile` text DEFAULT NULL,
  `settings_paste` text DEFAULT NULL,
  `settings_ads` text DEFAULT NULL,
  `shorteners` text DEFAULT NULL,
  `ip` char(39) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=365 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'Anonymous',1,'member','Anonymous@bypaste.com','$2y$10$ZrNIMVmdSZE/OMqRJa7.V.Ay2MzWsf1tCkWkV6tZJsVsZvFl.JF2q','defaultuser.png','6rgpm0s4lj2h1tf7kvzebcwi935dnqa8uxoy',NULL,'{\"facebook\":\"\",\"twitter\":\"\",\"website\":\"\",\"aboutme\":\"\"}','{\"default-title\":\"\",\"default-password\":\"\",\"default-status\":\"1\",\"default-captcha\":\"0\"}','{\"default-img\":\"\",\"default-url\":\"\",\"global-img\":\"\",\"global-url\":\"\"}',NULL,'255.255.255.255','2021-06-08 11:53:52'),
(2,'MitLy',1,'admin','devmitlybypaste@mitly.us','$2y$10$Ca/Ll..Iv6EThflf.m7MnXthq/aoaqoZzswBBZEZYDbceVzK','Bloggero.jpg','1qci5w94azg6yuof83ldsx2tenjbkmh',NULL,'{\"facebook\":\"\",\"twitter\":\"\",\"website\":\"\",\"aboutme\":\"Me gusta el anime\"}','{\"default-title\":\"\",\"default-password\":\"\",\"default-status\":\"1\",\"default-captcha\":\"0\"}','{\"default-img\":\"\",\"default-url\":\"\",\"global-img\":\"\",\"global-url\":\"\"}','[{\"name\":\"mitly\",\"api\":\"059160e8d\"},{\"name\":\"ouo\",\"api\":\"\"},{\"name\":\"adfly\",\"api\":\"\"},{\"name\":\"Exe\",\"api\":\"8d8f5511b11debcec898b\"},{\"name\":\"Zshorte\",\"api\":\"bd0169fd1ee53b09f14\"},{\"name\":\"IcutLink\",\"api\":\"\"},{\"name\":\"CTR\",\"api\":\"\"},{\"name\":\"Cuty\",\"api\":\"600b00c5c\"}]','2800:98:1126:62b:f995:ce0f:87cd:72b','2021-06-08 12:02:48');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

--
-- Dumping routines for database 'u749205363_bypaste'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-10-15  0:17:10
